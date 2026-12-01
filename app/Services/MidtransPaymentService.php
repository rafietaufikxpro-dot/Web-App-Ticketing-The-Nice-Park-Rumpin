<?php

namespace App\Services;

use App\Models\ETicket;
use App\Models\Order;
use App\Models\Payment;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransPaymentService
{
    public function __construct()
    {
        MidtransConfig::$serverKey = (string) config('midtrans.server_key');
        MidtransConfig::$clientKey = (string) config('midtrans.client_key');
        MidtransConfig::$isProduction = (bool) config('midtrans.is_production', false);
        MidtransConfig::$isSanitized = (bool) config('midtrans.is_sanitized', true);
        MidtransConfig::$is3ds = (bool) config('midtrans.is_3ds', true);
    }

    /**
     * Buat atau ambil Snap Token yang masih berlaku untuk sebuah pesanan.
     */
    public function createOrGetSnapToken(Order $order): Payment
    {
        if (! $order->canBePaid()) {
            throw new Exception('Pesanan ini belum dapat dibayar atau sudah selesai.');
        }

        $order->loadMissing(['user', 'product']);

        $existingPending = $order->payments()
            ->where('transaction_status', 'pending')
            ->whereNotNull('snap_token')
            ->latest()
            ->first();

        if ($existingPending) {
            return $existingPending;
        }

        if (empty(config('midtrans.server_key'))) {
            throw new Exception('Kredensial MIDTRANS_SERVER_KEY belum dikonfigurasi pada file .env.');
        }

        $attemptCount = $order->payments()->count();
        $midtransOrderId = $attemptCount === 0
            ? $order->order_code
            : $order->order_code.'-R'.$attemptCount;

        $unitPriceInt = (int) round((float) $order->unit_price);
        $quantityInt = (int) $order->quantity;
        $grossAmount = (int) round((float) $order->total_amount);

        $itemDetails = [
            [
                'id' => 'PROD-'.$order->product->id,
                'price' => $unitPriceInt,
                'quantity' => $quantityInt,
                'name' => Str::limit($order->product->name, 48, ''),
            ],
        ];

        $subtotalInt = $unitPriceInt * $quantityInt;
        $discountInt = $subtotalInt - $grossAmount;

        if ($discountInt > 0) {
            $discountLabel = $order->discount_name
                ? $order->discount_name.' ('.$order->formattedDiscountPercentage().'%)'
                : 'Diskon '.$order->formattedDiscountPercentage().'%';

            $itemDetails[] = [
                'id' => 'DISCOUNT',
                'price' => -$discountInt,
                'quantity' => 1,
                'name' => Str::limit($discountLabel, 48, ''),
            ];
        }

        $params = [
            'transaction_details' => [
                'order_id' => $midtransOrderId,
                'gross_amount' => $grossAmount,
            ],
            'customer_details' => [
                'first_name' => $order->user->name,
                'email' => $order->user->email,
                'phone' => $order->user->phone ?? '081200000000',
            ],
            'item_details' => $itemDetails,
        ];

        $snapToken = Snap::getSnapToken($params);

        return DB::transaction(function () use ($order, $snapToken, $midtransOrderId) {
            if ($order->status === 'approved') {
                $order->update(['status' => 'pending_payment']);
            }

            return Payment::create([
                'order_id' => $order->id,
                'midtrans_transaction_id' => null,
                'snap_token' => $snapToken,
                'payment_type' => null,
                'gross_amount' => $order->total_amount,
                'transaction_status' => 'pending',
                'raw_response' => [
                    'midtrans_order_id' => $midtransOrderId,
                ],
            ]);
        });
    }

    /**
     * Verifikasi payload webhook / notification dari Midtrans (validasi signature_key SHA-512).
     */
    public function verifyFromNotification(array $payload): Order
    {
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');
        $serverKey = (string) config('midtrans.server_key');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            abort(400, 'Payload notifikasi Midtrans tidak lengkap.');
        }

        $expectedSignature = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);

        if (! hash_equals($expectedSignature, $signatureKey)) {
            abort(403, 'Signature key Midtrans tidak valid.');
        }

        $baseOrderCode = preg_replace('/-R\d+$/', '', $orderId);
        $order = Order::where('order_code', $baseOrderCode)->firstOrFail();

        if ((int) round((float) $grossAmount) !== (int) round((float) $order->total_amount)) {
            abort(422, 'Nominal pembayaran tidak sesuai dengan total pesanan.');
        }

        $this->syncPaymentAndOrderStatus($order, $payload);

        return $order->fresh(['eTicket', 'latestPayment']);
    }

    /**
     * Cek status transaksi langsung dari server Laravel ke API Midtrans (\Midtrans\Transaction::status).
     */
    public function checkStatusFromMidtransApi(Order $order): Order
    {
        if (empty(config('midtrans.server_key'))) {
            throw new Exception('Kredensial MIDTRANS_SERVER_KEY belum dikonfigurasi pada file .env.');
        }

        $latestPayment = $order->latestPayment;
        $midtransOrderId = $latestPayment?->raw_response['midtrans_order_id'] ?? $order->order_code;

        $statusResponse = Transaction::status($midtransOrderId);
        $responseArray = json_decode(json_encode($statusResponse), true) ?: [];

        $this->syncPaymentAndOrderStatus($order, $responseArray);

        return $order->fresh(['eTicket', 'latestPayment']);
    }

    /**
     * Sinkronisasi status pembayaran & pesanan di database serta terbitkan E-Ticket secara idempoten.
     */
    public function syncPaymentAndOrderStatus(Order $order, array $responseData): void
    {
        $wasAlreadyPaid = $order->status === 'paid';
        $newlyIssuedTicket = null;

        DB::transaction(function () use ($order, $responseData, $wasAlreadyPaid, &$newlyIssuedTicket) {
            $transactionStatus = (string) ($responseData['transaction_status'] ?? 'pending');
            $fraudStatus = (string) ($responseData['fraud_status'] ?? 'accept');
            $paymentType = $responseData['payment_type'] ?? null;
            $transactionId = $responseData['transaction_id'] ?? null;
            $grossAmount = isset($responseData['gross_amount'])
                ? (float) $responseData['gross_amount']
                : (float) $order->total_amount;

            $isPaid = $transactionStatus === 'settlement'
                || ($transactionStatus === 'capture' && $fraudStatus === 'accept');

            $payment = $order->payments()->latest()->first();

            $mergedRaw = array_merge($payment?->raw_response ?? [], $responseData);

            if ($payment) {
                $payment->update([
                    'midtrans_transaction_id' => $transactionId ?? $payment->midtrans_transaction_id,
                    'payment_type' => $paymentType ?? $payment->payment_type,
                    'gross_amount' => $grossAmount,
                    'transaction_status' => $transactionStatus,
                    'paid_at' => $isPaid ? ($payment->paid_at ?? now()) : $payment->paid_at,
                    'raw_response' => $mergedRaw,
                ]);
            } else {
                Payment::create([
                    'order_id' => $order->id,
                    'midtrans_transaction_id' => $transactionId,
                    'payment_type' => $paymentType,
                    'gross_amount' => $grossAmount,
                    'transaction_status' => $transactionStatus,
                    'paid_at' => $isPaid ? now() : null,
                    'raw_response' => $mergedRaw,
                ]);
            }

            if ($isPaid) {
                $order->update(['status' => 'paid']);
                $ticket = $this->issueETicketIdempotently($order);

                if (! $wasAlreadyPaid) {
                    $newlyIssuedTicket = $ticket;
                }
            } elseif ($transactionStatus === 'expire' && $order->status !== 'paid') {
                $order->update(['status' => 'expired']);
            } elseif (in_array($transactionStatus, ['cancel', 'deny'], true) && $order->status !== 'paid') {
                $order->update(['status' => 'cancelled']);
            } elseif ($transactionStatus === 'pending' && $order->status === 'approved') {
                $order->update(['status' => 'pending_payment']);
            }
        });

        if ($newlyIssuedTicket) {
            $order->loadMissing(['user', 'product', 'schoolSubmission']);
            $phone = $order->schoolSubmission?->pic_phone ?: $order->user?->phone;

            if ($phone) {
                app(FonnteWhatsAppService::class)->send(
                    $phone,
                    "*PEMBAYARAN LUNAS & E-TICKET TERBIT — THE NICE PARK RUMPIN*\n\n"
                    ."Halo *{$order->displayCustomerName()}*,\n"
                    ."Terima kasih! Pembayaran pesanan Anda telah terverifikasi *LUNAS*.\n\n"
                    ."• Kode E-Ticket: *{$newlyIssuedTicket->ticket_code}*\n"
                    ."• Kode Pesanan: {$order->order_code}\n"
                    ."• Produk: {$order->product?->name}\n"
                    ."• Tanggal Kunjungan: *{$order->visit_date->format('d F Y')}*\n"
                    ."• Jumlah: {$order->quantity} tiket/peserta\n"
                    ."• Total Terbayar: {$order->formattedTotalAmount()}\n\n"
                    .'Lihat & unduh QR Code E-Ticket Anda di: '.route('etickets.show', $order)
                );
            }
        }
    }

    /**
     * Terbitkan E-Ticket secara idempoten (firstOrCreate) setelah pembayaran terverifikasi server.
     */
    public function issueETicketIdempotently(Order $order): ETicket
    {
        $ticketCode = 'ETIX-NPR-'.strtoupper(Str::random(4)).'-'.str_pad((string) $order->id, 4, '0', STR_PAD_LEFT);

        return ETicket::firstOrCreate(
            ['order_id' => $order->id],
            [
                'ticket_code' => $ticketCode,
                'qr_payload' => json_encode([
                    'ticket_code' => $ticketCode,
                    'order_code' => $order->order_code,
                    'visit_date' => $order->visit_date->format('Y-m-d'),
                    'quantity' => $order->quantity,
                ]),
                'issued_at' => now(),
                'status' => 'valid',
            ]
        );
    }
}

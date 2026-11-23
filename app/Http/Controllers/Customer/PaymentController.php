<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\MidtransPaymentService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Halaman pembayaran Midtrans Snap untuk pesanan milik pelanggan sendiri.
     */
    public function pay(Order $order, MidtransPaymentService $midtransService): View|RedirectResponse
    {
        Gate::authorize('pay', $order);

        if ($order->isPaid()) {
            return redirect()
                ->route('orders.show', $order)
                ->with('success', 'Pesanan ini sudah lunas.');
        }

        if (! $order->canBePaid()) {
            return redirect()
                ->route('orders.show', $order)
                ->with('error', 'Pesanan ini belum dapat dibayar karena masih berstatus: ' . $order->statusLabel() . '.');
        }

        try {
            $payment = $midtransService->createOrGetSnapToken($order);
        } catch (Exception $e) {
            return redirect()
                ->route('orders.show', $order)
                ->with('error', 'Gagal menginisialisasi pembayaran Midtrans: ' . $e->getMessage());
        }

        $order->load(['product', 'schoolSubmission', 'user']);

        return view('orders.pay', compact('order', 'payment'));
    }

    /**
     * Cek status pembayaran langsung dari server Laravel ke API Midtrans (\Midtrans\Transaction::status).
     */
    public function checkStatus(Order $order, MidtransPaymentService $midtransService): RedirectResponse
    {
        Gate::authorize('view', $order);

        try {
            $updatedOrder = $midtransService->checkStatusFromMidtransApi($order);

            if ($updatedOrder->isPaid()) {
                return redirect()
                    ->route('orders.show', $updatedOrder)
                    ->with('success', 'Pembayaran berhasil diverifikasi oleh server! E-Ticket Anda telah diterbitkan.');
            }

            return redirect()
                ->route('orders.show', $updatedOrder)
                ->with('info', 'Status pembayaran saat ini dari server Midtrans: ' . $updatedOrder->statusLabel() . '.');
        } catch (Exception $e) {
            return redirect()
                ->route('orders.show', $order)
                ->with('error', 'Belum dapat memverifikasi status transaksi dari Midtrans: ' . $e->getMessage());
        }
    }

    /**
     * Endpoint Webhook / Notification dari Midtrans (dikecualikan dari CSRF, wajib validasi signature_key).
     */
    public function notification(Request $request, MidtransPaymentService $midtransService): JsonResponse
    {
        $order = $midtransService->verifyFromNotification($request->all());

        return response()->json([
            'message' => 'Notifikasi pembayaran berhasil diproses.',
            'order_code' => $order->order_code,
            'status' => $order->status,
            'e_ticket_issued' => $order->eTicket !== null,
        ]);
    }
}

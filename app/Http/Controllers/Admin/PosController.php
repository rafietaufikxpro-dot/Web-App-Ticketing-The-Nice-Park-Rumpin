<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Discount;
use App\Models\ETicket;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PosController extends Controller
{
    /**
     * Halaman Kasir Loket (POS Walk-In) untuk Admin & Petugas Loket.
     */
    public function index(): View
    {
        $products = Product::where('is_active', true)
            ->where('type', 'general_ticket')
            ->orderBy('price')
            ->get();

        $activeAutoDiscounts = Discount::currentlyActive()
            ->forProductType('general_ticket')
            ->orderByDesc('percentage')
            ->get();

        $todaySales = Order::with(['product', 'eTicket', 'servedByUser', 'latestPayment'])
            ->where('sales_channel', 'walk_in')
            ->whereDate('created_at', today())
            ->latest()
            ->take(15)
            ->get();

        $todaySummary = [
            'count' => Order::where('sales_channel', 'walk_in')->whereDate('created_at', today())->count(),
            'visitors' => (int) Order::where('sales_channel', 'walk_in')->whereDate('created_at', today())->sum('quantity'),
            'revenue' => (float) Order::where('sales_channel', 'walk_in')->whereDate('created_at', today())->sum('total_amount'),
        ];

        return view('admin.pos.index', compact('products', 'activeAutoDiscounts', 'todaySales', 'todaySummary'));
    }

    /**
     * Proses transaksi penjualan tiket langsung di loket (Walk-In POS).
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'customer_name' => ['nullable', 'string', 'max:150'],
            'payment_method' => ['required', 'in:walk_in_cash,walk_in_qris'],
            'auto_checkin' => ['sometimes', 'boolean'],
        ], [
            'product_id.required' => 'Pilih produk tiket terlebih dahulu.',
            'quantity.required' => 'Jumlah tiket wajib diisi.',
            'quantity.min' => 'Minimal pembelian adalah 1 tiket.',
            'quantity.max' => 'Maksimal 100 tiket per transaksi loket.',
            'payment_method.required' => 'Pilih metode pembayaran di loket (Tunai atau QRIS).',
            'payment_method.in' => 'Metode pembayaran loket tidak valid.',
        ]);

        $product = Product::where('id', $validated['product_id'])
            ->where('is_active', true)
            ->where('type', 'general_ticket')
            ->firstOrFail();

        $quantity = (int) $validated['quantity'];
        $unitPrice = (float) $product->price;
        $subtotalAmount = round($unitPrice * $quantity, 2);

        $bestDiscount = Discount::resolveBestForOrder($product, $quantity);
        $discountPercentage = $bestDiscount['discount_percentage'];
        $discountAmount = round($subtotalAmount * ($discountPercentage / 100), 0);
        $totalAmount = max(0, round($subtotalAmount - $discountAmount, 0));

        $autoCheckin = $request->boolean('auto_checkin', true);
        $customerName = trim((string) ($validated['customer_name'] ?? '')) ?: 'Pengunjung Walk-In';

        $order = DB::transaction(function () use ($request, $product, $validated, $quantity, $unitPrice, $subtotalAmount, $bestDiscount, $discountPercentage, $discountAmount, $totalAmount, $autoCheckin, $customerName) {
            $orderCode = sprintf('NPR-POS-%s-%s', now()->format('Ymd'), strtoupper(Str::random(5)));

            $newOrder = Order::create([
                'order_code' => $orderCode,
                'user_id' => $request->user()->id,
                'customer_name' => $customerName,
                'product_id' => $product->id,
                'discount_id' => $bestDiscount['discount_id'],
                'order_type' => 'general_ticket',
                'sales_channel' => 'walk_in',
                'visit_date' => today()->format('Y-m-d'),
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'subtotal_amount' => $subtotalAmount,
                'discount_percentage' => $discountPercentage,
                'discount_name' => $bestDiscount['discount_name'],
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'status' => 'paid',
                'served_by' => $request->user()->id,
            ]);

            Payment::create([
                'order_id' => $newOrder->id,
                'midtrans_transaction_id' => 'POS-'.$orderCode,
                'payment_type' => $validated['payment_method'],
                'gross_amount' => $totalAmount,
                'transaction_status' => 'settlement',
                'paid_at' => now(),
                'raw_response' => [
                    'channel' => 'walk_in_pos',
                    'served_by' => $request->user()->name,
                ],
            ]);

            $ticketCode = 'ETIX-POS-'.strtoupper(Str::random(4)).'-'.str_pad((string) $newOrder->id, 4, '0', STR_PAD_LEFT);

            ETicket::create([
                'order_id' => $newOrder->id,
                'ticket_code' => $ticketCode,
                'qr_payload' => json_encode([
                    'ticket_code' => $ticketCode,
                    'order_code' => $orderCode,
                    'visit_date' => today()->format('Y-m-d'),
                    'quantity' => $quantity,
                ]),
                'issued_at' => now(),
                'status' => $autoCheckin ? 'used' : 'valid',
                'checked_in_by' => $autoCheckin ? $request->user()->id : null,
                'checked_in_at' => $autoCheckin ? now() : null,
            ]);

            ActivityLog::record(
                'pos.sale',
                "Transaksi Kasir Loket {$orderCode}: {$quantity}x {$product->name} ({$newOrder->formattedTotalAmount()}, ".($validated['payment_method'] === 'walk_in_cash' ? 'Tunai' : 'QRIS Loket').')',
                $newOrder
            );

            return $newOrder;
        });

        return redirect()
            ->route('admin.pos.index')
            ->with('success', "Transaksi loket {$order->order_code} berhasil! Total: {$order->formattedTotalAmount()}. E-Ticket langsung diterbitkan.")
            ->with('last_pos_order_id', $order->id);
    }

    /**
     * Tampilkan struk thermal (58mm/80mm) siap cetak untuk transaksi Walk-In POS.
     */
    public function receipt(Order $order): View
    {
        if (! $order->isWalkIn()) {
            abort(404, 'Struk kasir hanya tersedia untuk transaksi Walk-In Loket.');
        }

        $order->load(['product', 'eTicket', 'servedByUser', 'latestPayment']);

        $qrCodeSvg = $order->eTicket
            ? QrCode::format('svg')->size(130)->margin(1)->generate($order->eTicket->qr_payload)
            : null;

        return view('admin.pos.receipt', compact('order', 'qrCodeSvg'));
    }
}

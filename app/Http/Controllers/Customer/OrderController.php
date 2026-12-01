<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGeneralOrderRequest;
use App\Http\Requests\StoreSchoolOrderRequest;
use App\Models\Discount;
use App\Models\Order;
use App\Models\Product;
use App\Models\SchoolSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Tampilkan riwayat pesanan milik pelanggan yang sedang login (Eager Loading).
     */
    public function index(): View
    {
        $orders = Order::with(['product', 'schoolSubmission', 'eTicket', 'latestPayment'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * Form pemesanan Tiket Umum.
     */
    public function createGeneral(Product $product): View
    {
        if (! $product->is_active || ! $product->isGeneralTicket()) {
            abort(404, 'Produk tiket umum tidak tersedia.');
        }

        $activeDiscounts = Discount::activeForProduct($product);

        return view('orders.create-general', compact('product', 'activeDiscounts'));
    }

    /**
     * Simpan pesanan Tiket Umum (Perhitungan biaya & diskon murni di server).
     */
    public function storeGeneral(StoreGeneralOrderRequest $request, Product $product): RedirectResponse
    {
        if (! $product->is_active || ! $product->isGeneralTicket()) {
            abort(404, 'Produk tiket umum tidak tersedia.');
        }

        $validated = $request->validated();
        $quantity = (int) $validated['quantity'];
        $unitPrice = (float) $product->price;
        $subtotalAmount = round($unitPrice * $quantity, 2);

        $bestDiscount = Discount::resolveBestForOrder($product, $quantity);
        $discountPercentage = $bestDiscount['discount_percentage'];
        $discountAmount = round($subtotalAmount * ($discountPercentage / 100), 0);
        $totalAmount = max(0, round($subtotalAmount - $discountAmount, 0));

        $order = Order::create([
            'order_code' => $this->generateOrderCode('GEN'),
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
            'discount_id' => $bestDiscount['discount_id'],
            'order_type' => 'general_ticket',
            'sales_channel' => 'online',
            'visit_date' => $validated['visit_date'],
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'subtotal_amount' => $subtotalAmount,
            'discount_percentage' => $discountPercentage,
            'discount_name' => $bestDiscount['discount_name'],
            'discount_amount' => $discountAmount,
            'total_amount' => $totalAmount,
            'status' => 'pending_payment',
        ]);

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pesanan tiket umum berhasil dibuat. Silakan lanjutkan pembayaran online.');
    }

    /**
     * Form pengajuan Paket Kunjungan Sekolah.
     */
    public function createSchool(Product $product): View
    {
        if (! $product->is_active || ! $product->isSchoolPackage()) {
            abort(404, 'Produk paket sekolah tidak tersedia.');
        }

        $activeDiscounts = Discount::activeForProduct($product);

        return view('orders.create-school', compact('product', 'activeDiscounts'));
    }

    /**
     * Simpan pengajuan Paket Kunjungan Sekolah (Perhitungan biaya & diskon murni di server, status: pending_approval).
     */
    public function storeSchool(StoreSchoolOrderRequest $request, Product $product): RedirectResponse
    {
        if (! $product->is_active || ! $product->isSchoolPackage()) {
            abort(404, 'Produk paket sekolah tidak tersedia.');
        }

        $validated = $request->validated();
        $quantity = (int) $validated['quantity'];
        $unitPrice = (float) $product->price;
        $subtotalAmount = round($unitPrice * $quantity, 2);

        $bestDiscount = Discount::resolveBestForOrder($product, $quantity);
        $discountPercentage = $bestDiscount['discount_percentage'];
        $discountAmount = round($subtotalAmount * ($discountPercentage / 100), 0);
        $totalAmount = max(0, round($subtotalAmount - $discountAmount, 0));

        $order = DB::transaction(function () use ($request, $product, $validated, $quantity, $unitPrice, $subtotalAmount, $bestDiscount, $discountPercentage, $discountAmount, $totalAmount) {
            $newOrder = Order::create([
                'order_code' => $this->generateOrderCode('SCH'),
                'user_id' => $request->user()->id,
                'product_id' => $product->id,
                'discount_id' => $bestDiscount['discount_id'],
                'order_type' => 'school_package',
                'sales_channel' => 'online',
                'visit_date' => $validated['visit_date'],
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'subtotal_amount' => $subtotalAmount,
                'discount_percentage' => $discountPercentage,
                'discount_name' => $bestDiscount['discount_name'],
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'status' => 'pending_approval',
            ]);

            SchoolSubmission::create([
                'order_id' => $newOrder->id,
                'school_name' => $validated['school_name'],
                'pic_name' => $validated['pic_name'],
                'pic_phone' => $validated['pic_phone'],
                'notes' => $validated['notes'] ?? null,
            ]);

            return $newOrder;
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pengajuan paket kunjungan sekolah berhasil dikirim dan sedang menunggu persetujuan Admin.');
    }

    /**
     * Tampilkan detail pesanan (dilindungi OrderPolicy).
     */
    public function show(Order $order): View
    {
        Gate::authorize('view', $order);

        $order->load(['user', 'product', 'schoolSubmission.reviewer', 'payments', 'latestPayment', 'eTicket']);

        return view('orders.show', compact('order'));
    }

    /**
     * Batalkan pesanan milik pelanggan sendiri selama belum dibayar lunas.
     */
    public function cancel(Order $order): RedirectResponse
    {
        Gate::authorize('cancel', $order);

        if (! $order->canBeCancelled()) {
            return redirect()
                ->route('orders.show', $order)
                ->with('error', 'Pesanan dengan status "'.$order->statusLabel().'" tidak dapat dibatalkan.');
        }

        DB::transaction(function () use ($order) {
            $order->update(['status' => 'cancelled']);

            $order->payments()
                ->where('transaction_status', 'pending')
                ->update(['transaction_status' => 'cancel']);
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pesanan '.$order->order_code.' berhasil dibatalkan.');
    }

    private function generateOrderCode(string $prefix): string
    {
        return sprintf(
            'NPR-%s-%s-%s',
            $prefix,
            now()->format('Ymd'),
            strtoupper(Str::random(5))
        );
    }
}

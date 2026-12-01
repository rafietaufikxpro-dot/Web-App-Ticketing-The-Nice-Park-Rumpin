<?php

namespace App\Http\Controllers;

use App\Models\Discount;
use App\Models\Product;
use Illuminate\View\View;

class CatalogController extends Controller
{
    /**
     * Tampilkan halaman utama katalog wisata (Tiket Umum & Paket Kunjungan Sekolah).
     */
    public function index(): View
    {
        $products = Product::where('is_active', true)
            ->orderBy('type')
            ->orderBy('price')
            ->get();

        $activeDiscounts = Discount::currentlyActive()
            ->orderByDesc('percentage')
            ->get();

        $generalTickets = $products->where('type', 'general_ticket');
        $schoolPackages = $products->where('type', 'school_package');

        return view('catalog.index', compact('generalTickets', 'schoolPackages', 'activeDiscounts'));
    }

    /**
     * Tampilkan halaman detail produk wisata beserta ketentuan kunjungan.
     */
    public function show(Product $product): View
    {
        if (! $product->is_active && ! auth()->user()?->isAdmin()) {
            abort(404, 'Produk wisata tidak ditemukan atau sedang tidak aktif.');
        }

        $activeDiscounts = Discount::activeForProduct($product);

        return view('catalog.show', compact('product', 'activeDiscounts'));
    }
}

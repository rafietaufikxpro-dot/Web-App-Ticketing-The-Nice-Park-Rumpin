<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDiscountRequest;
use App\Models\ActivityLog;
use App\Models\Discount;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DiscountController extends Controller
{
    public function index(): View
    {
        $discounts = Discount::withCount('orders')
            ->latest()
            ->paginate(10);

        return view('admin.discounts.index', compact('discounts'));
    }

    public function create(): View
    {
        return view('admin.discounts.create');
    }

    public function store(StoreDiscountRequest $request): RedirectResponse
    {
        $discount = Discount::create($request->validated());

        ActivityLog::record(
            'discount.created',
            "Menambahkan promo diskon: {$discount->name} ({$discount->formattedPercentage()})",
            $discount
        );

        return redirect()
            ->route('admin.discounts.index')
            ->with('success', "Promo diskon \"{$discount->name}\" berhasil ditambahkan.");
    }

    public function edit(Discount $discount): View
    {
        return view('admin.discounts.edit', compact('discount'));
    }

    public function update(StoreDiscountRequest $request, Discount $discount): RedirectResponse
    {
        $discount->update($request->validated());

        ActivityLog::record(
            'discount.updated',
            "Memperbarui promo diskon: {$discount->name} ({$discount->formattedPercentage()})",
            $discount
        );

        return redirect()
            ->route('admin.discounts.index')
            ->with('success', "Promo diskon \"{$discount->name}\" berhasil diperbarui.");
    }

    public function destroy(Discount $discount): RedirectResponse
    {
        $name = $discount->name;
        $discount->delete();

        ActivityLog::record(
            'discount.deleted',
            "Menghapus promo diskon: {$name}"
        );

        return redirect()
            ->route('admin.discounts.index')
            ->with('success', "Promo diskon \"{$name}\" berhasil dihapus.");
    }
}

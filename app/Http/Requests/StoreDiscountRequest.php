<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDiscountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'percentage' => ['required', 'numeric', 'min:1', 'max:90'],
            'applicable_type' => ['required', 'in:all,general_ticket,school_package'],
            'min_quantity' => ['required', 'integer', 'min:1', 'max:1000'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama promo / diskon wajib diisi.',
            'name.max' => 'Nama promo maksimal 150 karakter.',
            'percentage.required' => 'Persentase diskon wajib diisi.',
            'percentage.numeric' => 'Persentase diskon harus berupa angka.',
            'percentage.min' => 'Persentase diskon minimal 1%.',
            'percentage.max' => 'Persentase diskon maksimal 90%.',
            'applicable_type.required' => 'Kategori produk target wajib dipilih.',
            'applicable_type.in' => 'Kategori produk target tidak valid.',
            'min_quantity.required' => 'Minimal pembelian tiket/peserta wajib diisi.',
            'min_quantity.integer' => 'Minimal pembelian harus berupa bilangan bulat.',
            'min_quantity.min' => 'Minimal pembelian adalah 1 tiket/peserta.',
            'starts_at.required' => 'Waktu mulai diskon wajib diisi.',
            'starts_at.date' => 'Format waktu mulai tidak valid.',
            'ends_at.required' => 'Waktu berakhir diskon wajib diisi.',
            'ends_at.date' => 'Format waktu berakhir tidak valid.',
            'ends_at.after' => 'Waktu berakhir harus lebih lambat dari waktu mulai.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'discount_percentage' => $this->input('discount_percentage') === null || $this->input('discount_percentage') === ''
                ? 0
                : $this->input('discount_percentage'),
            'max_participants' => $this->input('max_participants') === ''
                ? null
                : $this->input('max_participants'),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:general_ticket,school_package'],
            'price' => ['required', 'numeric', 'min:1000', 'max:100000000'],
            'discount_percentage' => ['required', 'numeric', 'min:0', 'max:90'],
            'min_participants' => ['required', 'integer', 'min:1', 'max:1000'],
            'max_participants' => ['nullable', 'integer', 'gte:min_participants', 'max:1000'],
            'description' => ['required', 'string'],
            'terms' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama produk wisata wajib diisi.',
            'name.max' => 'Nama produk maksimal 255 karakter.',
            'type.required' => 'Kategori produk wajib dipilih.',
            'type.in' => 'Kategori produk harus berupa Tiket Umum atau Paket Kunjungan Sekolah.',
            'price.required' => 'Harga satuan wajib diisi.',
            'price.numeric' => 'Harga satuan harus berupa angka.',
            'price.min' => 'Harga satuan minimal Rp 1.000.',
            'discount_percentage.numeric' => 'Persentase diskon harus berupa angka.',
            'discount_percentage.min' => 'Diskon tidak boleh kurang dari 0%.',
            'discount_percentage.max' => 'Diskon maksimal adalah 90%.',
            'min_participants.required' => 'Minimal jumlah peserta/tiket wajib diisi.',
            'min_participants.integer' => 'Minimal peserta harus berupa angka bulat.',
            'min_participants.min' => 'Minimal peserta paling sedikit adalah 1.',
            'max_participants.integer' => 'Maksimal peserta harus berupa angka bulat.',
            'max_participants.gte' => 'Maksimal peserta tidak boleh kurang dari minimal peserta.',
            'description.required' => 'Deskripsi produk wajib diisi.',
            'terms.required' => 'Syarat dan ketentuan kunjungan wajib diisi.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}

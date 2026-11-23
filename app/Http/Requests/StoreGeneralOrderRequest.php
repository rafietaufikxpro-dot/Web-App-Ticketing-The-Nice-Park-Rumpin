<?php

namespace App\Http\Requests;

use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreGeneralOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isCustomer();
    }

    public function rules(): array
    {
        /** @var Product|null $product */
        $product = $this->route('product');
        $minParticipants = $product ? max(1, (int) $product->min_participants) : 1;

        return [
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
            'quantity' => ['required', 'integer', 'min:' . $minParticipants, 'max:500'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->has('visit_date')) {
                return;
            }

            /** @var Product|null $product */
            $product = $this->route('product');
            $visitDateInput = $this->input('visit_date');

            if (! $product || ! $visitDateInput) {
                return;
            }

            $date = Carbon::parse($visitDateInput);
            $productName = strtolower($product->name);

            if (str_contains($productName, 'weekday') && $date->isWeekend()) {
                $validator->errors()->add(
                    'visit_date',
                    'Tiket Weekday hanya berlaku untuk kunjungan hari Senin–Jumat. Untuk hari Sabtu/Minggu, silakan pilih Tiket Weekend.'
                );
            } elseif (str_contains($productName, 'weekend') && $date->isWeekday()) {
                $validator->errors()->add(
                    'visit_date',
                    'Tiket Weekend hanya berlaku untuk kunjungan hari Sabtu dan Minggu. Untuk hari Senin–Jumat, silakan pilih Tiket Weekday.'
                );
            }
        });
    }

    public function messages(): array
    {
        /** @var Product|null $product */
        $product = $this->route('product');
        $minParticipants = $product ? max(1, (int) $product->min_participants) : 1;

        return [
            'visit_date.required' => 'Tanggal kunjungan wajib diisi.',
            'visit_date.date' => 'Format tanggal kunjungan tidak valid.',
            'visit_date.after_or_equal' => 'Tanggal kunjungan tidak boleh kurang dari hari ini.',
            'quantity.required' => 'Jumlah tiket wajib diisi.',
            'quantity.integer' => 'Jumlah tiket harus berupa angka bulat.',
            'quantity.min' => "Minimal pemesanan untuk tiket ini adalah {$minParticipants} tiket.",
            'quantity.max' => 'Maksimal pemesanan dalam satu transaksi adalah 500 tiket.',
        ];
    }
}

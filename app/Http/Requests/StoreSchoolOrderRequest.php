<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;

class StoreSchoolOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isCustomer();
    }

    public function rules(): array
    {
        /** @var Product|null $product */
        $product = $this->route('product');
        $minParticipants = $product ? max(1, (int) $product->min_participants) : 20;
        $minVisitDate = now()->addDays(3)->format('Y-m-d');

        return [
            'school_name' => ['required', 'string', 'max:255'],
            'pic_name' => ['required', 'string', 'max:255'],
            'pic_phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{8,20}$/'],
            'visit_date' => ['required', 'date', 'after_or_equal:' . $minVisitDate],
            'quantity' => ['required', 'integer', 'min:' . $minParticipants, 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        /** @var Product|null $product */
        $product = $this->route('product');
        $minParticipants = $product ? max(1, (int) $product->min_participants) : 20;

        return [
            'school_name.required' => 'Nama sekolah atau instansi wajib diisi.',
            'school_name.max' => 'Nama sekolah maksimal 255 karakter.',
            'pic_name.required' => 'Nama penanggung jawab (PIC) rombongan wajib diisi.',
            'pic_name.max' => 'Nama penanggung jawab maksimal 255 karakter.',
            'pic_phone.required' => 'Nomor telepon/WhatsApp penanggung jawab wajib diisi.',
            'pic_phone.max' => 'Nomor telepon maksimal 20 karakter.',
            'pic_phone.regex' => 'Format nomor telepon penanggung jawab tidak valid (8-20 digit angka).',
            'visit_date.required' => 'Tanggal rencana kunjungan wajib diisi.',
            'visit_date.date' => 'Format tanggal kunjungan tidak valid.',
            'visit_date.after_or_equal' => 'Pengajuan paket kunjungan sekolah wajib dilakukan minimal H-3 (3 hari sebelum tanggal kunjungan).',
            'quantity.required' => 'Jumlah peserta wajib diisi.',
            'quantity.integer' => 'Jumlah peserta harus berupa angka bulat.',
            'quantity.min' => "Minimal jumlah peserta untuk paket sekolah ini adalah {$minParticipants} peserta.",
            'quantity.max' => 'Maksimal jumlah peserta dalam satu pengajuan adalah 1.000 peserta.',
            'notes.max' => 'Catatan tambahan maksimal 1.000 karakter.',
        ];
    }
}

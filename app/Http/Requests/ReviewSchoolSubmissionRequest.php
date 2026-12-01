<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReviewSchoolSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->hasRole('admin', 'staf_marketing');
    }

    public function rules(): array
    {
        $isRejection = $this->routeIs('admin.school-submissions.reject');

        return [
            'admin_notes' => [
                $isRejection ? 'required' : 'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'admin_notes.required' => 'Catatan atau alasan penolakan wajib diisi saat menolak pengajuan sekolah.',
            'admin_notes.max' => 'Catatan admin maksimal 1.000 karakter.',
        ];
    }
}

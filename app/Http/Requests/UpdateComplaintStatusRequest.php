<?php

namespace App\Http\Requests;

use App\Enums\ComplaintStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateComplaintStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPengurus() ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([
                ComplaintStatus::Diproses->value,
                ComplaintStatus::Selesai->value,
                ComplaintStatus::Ditolak->value,
            ])],
            'note' => ['nullable', 'string', 'max:1000', 'required_if:status,'.ComplaintStatus::Ditolak->value],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
            'note.required_if' => 'Catatan wajib diisi saat menolak pengaduan.',
        ];
    }
}

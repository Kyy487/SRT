<?php

namespace App\Http\Requests;

use App\Enums\GuestReportStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateGuestReportStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPengurus() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => [
                'required',
                Rule::in([GuestReportStatus::Selesai->value, GuestReportStatus::Dibatalkan->value]),
            ],
            'note' => ['nullable', 'string', 'max:1000', 'required_if:status,dibatalkan'],
        ];
    }
}

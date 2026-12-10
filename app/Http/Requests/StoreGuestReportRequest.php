<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGuestReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'guest_name' => ['required', 'string', 'max:150'],
            'guest_phone' => ['required', 'string', 'regex:/^628[0-9]{8,13}$/'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:20'],
            'guest_address' => ['required', 'string', 'max:255'],
            'purpose' => ['required', 'string', 'max:150'],
            'visit_at' => ['required', 'date', 'after_or_equal:today'],
            'leave_at' => ['nullable', 'date', 'after:visit_at'],
            'vehicle_plate' => ['nullable', 'string', 'max:15'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'guest_phone.regex' => 'Nomor telepon tamu harus diawali 628 (contoh: 6281234567890).',
            'visit_at.after_or_equal' => 'Waktu kunjungan tidak boleh di masa lalu.',
            'leave_at.after' => 'Rencana pulang harus setelah waktu kunjungan.',
        ];
    }
}

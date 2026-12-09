<?php

namespace App\Http\Requests\Auth;

use App\Enums\OccupancyStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'no_kk' => ['required', 'digits:16', 'unique:families,no_kk'],
            'head_of_family_name' => ['required', 'string', 'max:150'],
            'address_block' => ['required', 'string', 'max:100'],
            'occupancy_status' => ['required', Rule::enum(OccupancyStatus::class)],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:150', 'unique:users,email'],
            'phone_whatsapp' => ['required', 'regex:/^628[0-9]{8,13}$/', 'unique:users,phone_whatsapp'],
            'password' => ['required', 'confirmed', 'min:8'],
        ];
    }

    public function messages(): array
    {
        return [
            'no_kk.unique' => 'KK sudah memiliki akun.',
            'no_kk.digits' => 'Nomor KK harus 16 digit.',
            'phone_whatsapp.regex' => 'Nomor WhatsApp harus diawali 628 (contoh 6281234567890).',
        ];
    }
}

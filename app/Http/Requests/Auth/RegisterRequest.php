<?php

namespace App\Http\Requests\Auth;

use App\Enums\OccupancyStatus;
use App\Models\Family;
use App\Support\IdentityNumber;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $noKk = IdentityNumber::normalize($this->input('no_kk'));
        if ($noKk !== null) {
            $this->merge(['no_kk' => $noKk]);
        }
    }

    public function rules(): array
    {
        $noKk = is_string($this->input('no_kk')) ? $this->input('no_kk') : null;
        $noKkHash = IdentityNumber::hash($noKk);
        $familyExists = $noKkHash !== null
            ? Family::query()
                ->where('no_kk_hash', $noKkHash)
                ->orWhere('no_kk', $noKk)
                ->exists()
            : false;

        return [
            'no_kk' => ['required', 'digits:16'],
            'head_of_family_name' => [
                'nullable',
                Rule::requiredIf(! $familyExists),
                'string',
                'max:150',
            ],
            'address_block' => [
                'nullable',
                Rule::requiredIf(! $familyExists),
                'string',
                'max:100',
            ],
            'occupancy_status' => [
                'nullable',
                Rule::requiredIf(! $familyExists),
                Rule::enum(OccupancyStatus::class),
            ],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:150', 'unique:users,email'],
            'phone_whatsapp' => ['required', 'regex:/^628[0-9]{8,13}$/', 'unique:users,phone_whatsapp'],
            'password' => ['required', 'confirmed', 'min:8'],
        ];
    }

    public function messages(): array
    {
        return [
            'no_kk.digits' => 'Nomor KK harus 16 digit.',
            'head_of_family_name.required' => 'Nama kepala keluarga wajib diisi untuk KK baru.',
            'address_block.required' => 'Blok / alamat wajib diisi untuk KK baru.',
            'occupancy_status.required' => 'Status hunian wajib dipilih untuk KK baru.',
            'phone_whatsapp.regex' => 'Nomor WhatsApp harus diawali 628 (contoh 6281234567890).',
        ];
    }
}

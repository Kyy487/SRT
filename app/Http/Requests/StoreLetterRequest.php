<?php

namespace App\Http\Requests;

use App\Enums\LetterType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLetterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'letter_type' => ['required', Rule::enum(LetterType::class)],
            'family_member_id' => [
                'nullable', 'integer',
                Rule::exists('family_members', 'id')->where('family_id', $this->user()->family_id),
            ],
            'purpose_description' => ['required', 'string', 'max:1000'],
            'attachment' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,heic,heif,pdf', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'family_member_id.exists' => 'Anggota keluarga tidak ditemukan pada KK Anda.',
            'attachment.mimes' => 'Lampiran harus berformat jpg, jpeg, png, webp, heic/heif, atau pdf.',
        ];
    }
}

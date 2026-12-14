<?php

namespace App\Http\Requests;

use App\Enums\Gender;
use App\Enums\Relationship;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubmitVerificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ktp_nik' => ['required', 'digits:16'],
            'ktp_gender' => ['required', Rule::enum(Gender::class)],
            'ktp_birth_date' => ['required', 'date', 'before:today'],
            'ktp_relationship' => ['required', Rule::enum(Relationship::class)],
            'kk_photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,heic,heif', 'max:5120'],
            'ktp_photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,heic,heif', 'max:5120'],
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDuesPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'paid_amount' => ['required', 'integer', 'min:1'],
            'paid_at' => ['required', 'date', 'before_or_equal:today'],
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,heic,heif,pdf', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'paid_amount.required' => 'Nominal pembayaran wajib diisi.',
            'paid_amount.min' => 'Nominal pembayaran harus lebih dari 0.',
            'paid_at.required' => 'Tanggal pembayaran wajib diisi.',
            'paid_at.before_or_equal' => 'Tanggal pembayaran tidak boleh melebihi hari ini.',
            'proof.required' => 'Bukti pembayaran wajib diunggah.',
            'proof.mimes' => 'Bukti harus berformat jpg, jpeg, png, webp, heic/heif, atau pdf.',
            'proof.max' => 'Ukuran bukti maksimal 5 MB.',
        ];
    }
}

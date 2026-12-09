<?php

namespace App\Http\Requests;

use App\Enums\DuesFrequency;
use App\Enums\DuesType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GenerateDuesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPengurus() ?? false;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(DuesType::class)],
            'frequency' => ['required', Rule::enum(DuesFrequency::class)],
            'period_start' => ['required', 'date'],
            'amount' => ['nullable', 'integer', 'min:1', 'max:100000000'],
            'due_date' => ['nullable', 'date', 'after_or_equal:period_start'],
        ];
    }

    public function messages(): array
    {
        return [
            'type.required' => 'Jenis iuran wajib dipilih.',
            'frequency.required' => 'Frekuensi wajib dipilih.',
            'period_start.required' => 'Tanggal mulai periode wajib diisi.',
            'amount.min' => 'Nominal harus lebih dari 0.',
            'due_date.after_or_equal' => 'Jatuh tempo tidak boleh sebelum periode mulai.',
        ];
    }
}

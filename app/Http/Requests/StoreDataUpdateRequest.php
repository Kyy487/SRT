<?php

namespace App\Http\Requests;

use App\Enums\ChangeType;
use App\Enums\Gender;
use App\Enums\Relationship;
use App\Models\FamilyMember;
use App\Support\IdentityNumber;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDataUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $familyId = $this->user()->family_id;
        $isBirth = $this->input('change_type') === ChangeType::Kelahiran->value;

        return [
            'change_type' => ['required', Rule::in(array_keys(ChangeType::memberChangeOptions()))],
            'description' => ['required', 'string', 'max:2000'],
            'supporting_doc' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],

            'member.nik' => [
                $isBirth ? 'required' : 'nullable',
                'digits:16',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $nik = IdentityNumber::normalize(is_string($value) ? $value : null);
                    $hash = IdentityNumber::hash($nik);
                    if (! $hash) {
                        return;
                    }

                    $exists = FamilyMember::query()
                        ->where('nik_hash', $hash)
                        ->orWhere('nik', $nik)
                        ->exists();

                    if ($exists) {
                        $fail('NIK anggota sudah terdaftar.');
                    }
                },
            ],
            'member.full_name' => [$isBirth ? 'required' : 'nullable', 'string', 'max:150'],
            'member.gender' => [$isBirth ? 'required' : 'nullable', Rule::enum(Gender::class)],
            'member.birth_date' => [$isBirth ? 'required' : 'nullable', 'date', 'before:today'],
            'member.relationship' => [$isBirth ? 'required' : 'nullable', Rule::enum(Relationship::class)],
            'member.occupation' => ['nullable', 'string', 'max:100'],

            'member_id' => [$isBirth ? 'nullable' : 'required', 'integer', Rule::exists('family_members', 'id')->where('family_id', $familyId)],
            'changes.occupation' => ['nullable', 'string', 'max:100'],
            'changes.full_name' => ['nullable', 'string', 'max:150'],
        ];
    }

    public function messages(): array
    {
        return [
            'member_id.exists' => 'Anggota keluarga tidak ditemukan pada KK Anda.',
            'change_type.in' => 'Jenis perubahan tidak valid.',
        ];
    }
}

<?php

namespace App\Models;

use App\Enums\Gender;
use App\Enums\Relationship;
use App\Support\IdentityNumber;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FamilyMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'family_id',
        'nik',
        'full_name',
        'gender',
        'birth_date',
        'relationship',
        'occupation',
        'is_alive',
    ];

    protected $hidden = [
        'nik',
        'nik_hash',
        'nik_encrypted',
    ];

    protected function casts(): array
    {
        return [
            'gender' => Gender::class,
            'relationship' => Relationship::class,
            'birth_date' => 'date',
            'is_alive' => 'boolean',
        ];
    }

    public function plainNik(): ?string
    {
        return $this->nik ?? IdentityNumber::decrypt($this->nik_encrypted);
    }

    public function maskedNik(): string
    {
        return IdentityNumber::mask($this->plainNik()) ?? '************'.($this->nik_last4 ?? '????');
    }

    protected static function booted(): void
    {
        static::saving(function (self $member): void {
            if (! $member->isDirty('nik') && ! ($member->nik !== null && blank($member->nik_hash))) {
                return;
            }

            $normalized = IdentityNumber::normalize($member->nik);

            if ($normalized === null) {
                return;
            }

            $member->nik = $normalized;
            $member->nik_hash = IdentityNumber::hash($normalized);
            $member->nik_encrypted = IdentityNumber::encrypt($normalized);
            $member->nik_last4 = IdentityNumber::last4($normalized);
        });
    }

    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class);
    }

    public function letterRequests(): HasMany
    {
        return $this->hasMany(LetterRequest::class);
    }

    public function age(): int
    {
        return $this->birth_date->age;
    }
}

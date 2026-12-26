<?php

namespace App\Models;

use App\Enums\OccupancyStatus;
use App\Support\IdentityNumber;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Family extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_kk',
        'head_of_family_name',
        'address_block',
        'occupancy_status',
        'is_bansos_recipient',
    ];

    protected $hidden = [
        'no_kk',
        'no_kk_hash',
        'no_kk_encrypted',
    ];

    protected function casts(): array
    {
        return [
            'occupancy_status' => OccupancyStatus::class,
            'is_bansos_recipient' => 'boolean',
        ];
    }

    public function plainNoKk(): ?string
    {
        return $this->no_kk ?? IdentityNumber::decrypt($this->no_kk_encrypted);
    }

    public function maskedNoKk(): string
    {
        return IdentityNumber::mask($this->plainNoKk()) ?? '************'.($this->no_kk_last4 ?? '????');
    }

    protected static function booted(): void
    {
        static::saving(function (self $family): void {
            if (! $family->isDirty('no_kk') && ! ($family->no_kk !== null && blank($family->no_kk_hash))) {
                return;
            }

            $normalized = IdentityNumber::normalize($family->no_kk);

            if ($normalized === null) {
                return;
            }

            $family->no_kk = $normalized;
            $family->no_kk_hash = IdentityNumber::hash($normalized);
            $family->no_kk_encrypted = IdentityNumber::encrypt($normalized);
            $family->no_kk_last4 = IdentityNumber::last4($normalized);
        });
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function members(): HasMany
    {
        return $this->hasMany(FamilyMember::class);
    }

    public function dataUpdateRequests(): HasMany
    {
        return $this->hasMany(DataUpdateRequest::class);
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }

    public function duesBills(): HasMany
    {
        return $this->hasMany(DuesBill::class);
    }

    public function guestReports(): HasMany
    {
        return $this->hasMany(GuestReport::class);
    }
}

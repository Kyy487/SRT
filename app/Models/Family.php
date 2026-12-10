<?php

namespace App\Models;

use App\Enums\OccupancyStatus;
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

    protected function casts(): array
    {
        return [
            'occupancy_status' => OccupancyStatus::class,
            'is_bansos_recipient' => 'boolean',
        ];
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

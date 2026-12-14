<?php

namespace App\Models;

use App\Enums\Jabatan;
use App\Enums\Role;
use App\Enums\VerificationStatus;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'family_id',
        'member_id',
        'name',
        'email',
        'phone_whatsapp',
        'password',
        'role',
        'jabatan',
        'verification_status',
        'verified_by',
        'verified_at',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'role' => Role::class,
            'jabatan' => Jabatan::class,
            'verification_status' => VerificationStatus::class,
            'verified_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(FamilyMember::class, 'member_id');
    }

    public function letterRequests(): HasMany
    {
        return $this->hasMany(LetterRequest::class);
    }

    public function dataUpdateRequests(): HasMany
    {
        return $this->hasMany(DataUpdateRequest::class, 'requested_by');
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class, 'reported_by');
    }

    public function verifiedDuesPayments(): HasMany
    {
        return $this->hasMany(DuesPayment::class, 'verified_by');
    }

    public function guestReports(): HasMany
    {
        return $this->hasMany(GuestReport::class, 'reported_by');
    }

    public function isPengurus(): bool
    {
        return $this->role === Role::Pengurus;
    }

    public function isApproved(): bool
    {
        return $this->verification_status === VerificationStatus::Approved;
    }
}

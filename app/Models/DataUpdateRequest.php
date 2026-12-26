<?php

namespace App\Models;

use App\Enums\ChangeType;
use App\Enums\RequestStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class DataUpdateRequest extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::deleted(function (self $request): void {
            $payload = is_array($request->payload) ? $request->payload : [];
            $paths = array_values(array_unique(array_filter([
                $request->supporting_doc_path,
                $payload['kk_photo_path'] ?? null,
                $payload['ktp_photo_path'] ?? null,
            ])));

            if ($paths !== []) {
                Storage::disk('local')->delete($paths);
            }
        });
    }

    protected $fillable = [
        'family_id',
        'requested_by',
        'change_type',
        'payload',
        'supporting_doc_path',
        'status',
        'verified_by',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'change_type' => ChangeType::class,
            'status' => RequestStatus::class,
            'payload' => 'array',
        ];
    }

    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function isVerification(): bool
    {
        return $this->change_type === ChangeType::Verifikasi;
    }
}

<?php

namespace App\Models;

use App\Enums\ComplaintCategory;
use App\Enums\ComplaintStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Complaint extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::deleted(function (self $complaint): void {
            if (! blank($complaint->photo_path)) {
                Storage::disk('local')->delete($complaint->photo_path);
            }
        });
    }

    protected $fillable = [
        'family_id',
        'reported_by',
        'category',
        'title',
        'description',
        'photo_path',
        'latitude',
        'longitude',
        'location_text',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'category' => ComplaintCategory::class,
            'status' => ComplaintStatus::class,
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function updates(): HasMany
    {
        return $this->hasMany(ComplaintUpdate::class)->latest('id');
    }

    public function hasCoordinates(): bool
    {
        return $this->latitude !== null && $this->longitude !== null;
    }
}

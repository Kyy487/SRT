<?php

namespace App\Models;

use App\Enums\GuestReportStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuestReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'family_id',
        'reported_by',
        'guest_name',
        'guest_phone',
        'guest_count',
        'guest_address',
        'purpose',
        'visit_at',
        'leave_at',
        'vehicle_plate',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'guest_count' => 'integer',
            'visit_at' => 'datetime',
            'leave_at' => 'datetime',
            'status' => GuestReportStatus::class,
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
}

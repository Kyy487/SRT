<?php

namespace App\Models;

use App\Enums\DuesBillStatus;
use App\Enums\DuesFrequency;
use App\Enums\DuesPaymentStatus;
use App\Enums\DuesType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DuesBill extends Model
{
    use HasFactory;

    protected $fillable = [
        'family_id',
        'type',
        'frequency',
        'period_start',
        'period_end',
        'amount',
        'paid_amount',
        'due_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'type' => DuesType::class,
            'frequency' => DuesFrequency::class,
            'period_start' => 'date',
            'period_end' => 'date',
            'amount' => 'integer',
            'paid_amount' => 'integer',
            'due_date' => 'date',
            'status' => DuesBillStatus::class,
        ];
    }

    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(DuesPayment::class);
    }

    public function pendingPayment(): HasOne
    {
        return $this->hasOne(DuesPayment::class)->where('status', DuesPaymentStatus::Pending)->latestOfMany();
    }

    public function outstanding(): int
    {
        return max(0, $this->amount - $this->paid_amount);
    }

    public function periodLabel(): string
    {
        return $this->frequency->periodLabel($this->period_start, $this->period_end);
    }

    public function recalculate(): void
    {
        $paid = (int) $this->payments()
            ->where('status', DuesPaymentStatus::Verified)
            ->sum('paid_amount');

        $status = match (true) {
            $paid >= $this->amount => DuesBillStatus::Lunas,
            $paid > 0 => DuesBillStatus::Sebagian,
            default => DuesBillStatus::BelumBayar,
        };

        $this->update([
            'paid_amount' => $paid,
            'status' => $status,
        ]);
    }
}

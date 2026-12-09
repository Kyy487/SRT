<?php

namespace App\Models;

use App\Enums\DuesPaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DuesPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'dues_bill_id',
        'paid_amount',
        'paid_at',
        'proof_path',
        'status',
        'verified_by',
        'verified_at',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'paid_amount' => 'integer',
            'paid_at' => 'date',
            'status' => DuesPaymentStatus::class,
            'verified_at' => 'datetime',
        ];
    }

    public function bill(): BelongsTo
    {
        return $this->belongsTo(DuesBill::class, 'dues_bill_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}

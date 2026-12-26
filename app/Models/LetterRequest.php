<?php

namespace App\Models;

use App\Enums\LetterStatus;
use App\Enums\LetterType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class LetterRequest extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::deleted(function (self $letter): void {
            $paths = array_values(array_unique(array_filter([
                $letter->attachment_path,
                $letter->generated_pdf_path,
            ])));

            if ($paths !== []) {
                Storage::disk('local')->delete($paths);
            }
        });
    }

    protected $fillable = [
        'user_id',
        'family_member_id',
        'letter_type',
        'purpose_description',
        'attachment_path',
        'status',
        'letter_number',
        'qr_token',
        'generated_pdf_path',
        'approved_by',
        'rejection_reason',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'letter_type' => LetterType::class,
            'status' => LetterStatus::class,
            'approved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(FamilyMember::class, 'family_member_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}

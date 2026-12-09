<?php

namespace App\Models;

use App\Enums\Gender;
use App\Enums\Relationship;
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

    protected function casts(): array
    {
        return [
            'gender' => Gender::class,
            'relationship' => Relationship::class,
            'birth_date' => 'date',
            'is_alive' => 'boolean',
        ];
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

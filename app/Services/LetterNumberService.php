<?php

namespace App\Services;

use App\Enums\LetterType;
use App\Models\LetterSequence;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

class LetterNumberService
{
    private const ROMAN = [1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];

    public function next(LetterType $type, ?CarbonInterface $at = null): string
    {
        $at = $at ? CarbonImmutable::instance($at) : CarbonImmutable::now();
        $year = $at->year;

        return DB::transaction(function () use ($at, $year) {
            LetterSequence::firstOrCreate(['year' => $year], ['last_number' => 0]);

            $seq = LetterSequence::where('year', $year)->lockForUpdate()->first();
            $seq->last_number++;
            $seq->save();

            $roman = self::ROMAN[$at->month];

            return sprintf(
                '%03d/RT%s-RW%s/%s/%d',
                $seq->last_number,
                config('srt.rt'),
                config('srt.rw'),
                $roman,
                $year,
            );
        });
    }
}

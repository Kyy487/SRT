<?php

namespace App\Enums;

enum DuesType: string
{
    case Sampah = 'sampah';
    case Kas = 'kas';

    public function label(): string
    {
        return match ($this) {
            self::Sampah => 'Iuran Sampah',
            self::Kas => 'Kas RT',
        };
    }

    public function defaultAmount(DuesFrequency $frequency): int
    {
        return (int) config("srt.dues.amounts.{$this->value}.{$frequency->value}", 0);
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case) => [$case->value => $case->label()])
            ->all();
    }
}

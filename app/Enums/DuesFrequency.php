<?php

namespace App\Enums;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

enum DuesFrequency: string
{
    case Mingguan = 'mingguan';
    case Bulanan = 'bulanan';

    public function label(): string
    {
        return match ($this) {
            self::Mingguan => 'Mingguan',
            self::Bulanan => 'Bulanan',
        };
    }

    public function normalizeStart(CarbonInterface $date): CarbonImmutable
    {
        $value = CarbonImmutable::instance($date);

        return match ($this) {
            self::Mingguan => $value->startOfWeek(CarbonInterface::MONDAY),
            self::Bulanan => $value->startOfMonth(),
        };
    }

    public function periodEnd(CarbonInterface $start): CarbonImmutable
    {
        return match ($this) {
            self::Mingguan => $this->normalizeStart($start)->addDays(6),
            self::Bulanan => $this->normalizeStart($start)->endOfMonth(),
        };
    }

    public function periodLabel(CarbonInterface $start, CarbonInterface $end): string
    {
        return match ($this) {
            self::Mingguan => 'Minggu '.$start->translatedFormat('d M').' - '.$end->translatedFormat('d M Y'),
            self::Bulanan => $start->translatedFormat('F Y'),
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case) => [$case->value => $case->label()])
            ->all();
    }
}

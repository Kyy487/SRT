<?php

namespace App\Enums;

enum DuesBillStatus: string
{
    case BelumBayar = 'belum_bayar';
    case Sebagian = 'sebagian';
    case Lunas = 'lunas';

    public function label(): string
    {
        return match ($this) {
            self::BelumBayar => 'Belum Bayar',
            self::Sebagian => 'Dibayar Sebagian',
            self::Lunas => 'Lunas',
        };
    }

    public function isPaid(): bool
    {
        return $this === self::Lunas;
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case) => [$case->value => $case->label()])
            ->all();
    }
}

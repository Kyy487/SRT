<?php

namespace App\Enums;

enum OccupancyStatus: string
{
    case Tetap = 'tetap';
    case Kontrak = 'kontrak';
    case Kos = 'kos';

    public function label(): string
    {
        return match ($this) {
            self::Tetap => 'Warga Tetap',
            self::Kontrak => 'Kontrak',
            self::Kos => 'Kos',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
    }
}

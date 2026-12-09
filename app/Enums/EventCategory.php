<?php

namespace App\Enums;

enum EventCategory: string
{
    case KerjaBakti = 'kerja_bakti';
    case Rapat = 'rapat';
    case Sampah = 'sampah';
    case Posyandu = 'posyandu';
    case Bansos = 'bansos';

    public function label(): string
    {
        return match ($this) {
            self::KerjaBakti => 'Kerja Bakti',
            self::Rapat => 'Rapat Warga',
            self::Sampah => 'Armada Sampah',
            self::Posyandu => 'Posyandu',
            self::Bansos => 'Bantuan Sosial',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
    }
}

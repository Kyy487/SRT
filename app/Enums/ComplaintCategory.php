<?php

namespace App\Enums;

enum ComplaintCategory: string
{
    case Kebersihan = 'kebersihan';
    case Keamanan = 'keamanan';
    case Infrastruktur = 'infrastruktur';
    case Sosial = 'sosial';
    case Lain = 'lain';

    public function label(): string
    {
        return match ($this) {
            self::Kebersihan => 'Kebersihan',
            self::Keamanan => 'Keamanan',
            self::Infrastruktur => 'Infrastruktur',
            self::Sosial => 'Sosial',
            self::Lain => 'Lainnya',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case) => [$case->value => $case->label()])
            ->all();
    }
}

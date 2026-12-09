<?php

namespace App\Enums;

enum Role: string
{
    case Warga = 'warga';
    case Pengurus = 'pengurus';

    public function label(): string
    {
        return match ($this) {
            self::Warga => 'Warga',
            self::Pengurus => 'Pengurus RT',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
    }
}

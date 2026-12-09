<?php

namespace App\Enums;

enum Relationship: string
{
    case KepalaKeluarga = 'kepala_keluarga';
    case Istri = 'istri';
    case Anak = 'anak';
    case FamiliLain = 'famili_lain';

    public function label(): string
    {
        return match ($this) {
            self::KepalaKeluarga => 'Kepala Keluarga',
            self::Istri => 'Istri',
            self::Anak => 'Anak',
            self::FamiliLain => 'Famili Lain',
        };
    }

    public function countsAsMarried(): bool
    {
        return $this === self::KepalaKeluarga || $this === self::Istri;
    }

    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
    }
}

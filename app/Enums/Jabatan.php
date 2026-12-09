<?php

namespace App\Enums;

enum Jabatan: string
{
    case KetuaRt = 'ketua_rt';
    case Sekretaris = 'sekretaris';

    public function label(): string
    {
        return match ($this) {
            self::KetuaRt => 'Ketua RT',
            self::Sekretaris => 'Sekretaris',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
    }
}

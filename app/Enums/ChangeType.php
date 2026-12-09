<?php

namespace App\Enums;

enum ChangeType: string
{
    case Verifikasi = 'verifikasi';
    case Kelahiran = 'kelahiran';
    case Kematian = 'kematian';
    case Pindah = 'pindah';
    case UbahData = 'ubah_data';

    public function label(): string
    {
        return match ($this) {
            self::Verifikasi => 'Verifikasi Akun',
            self::Kelahiran => 'Kelahiran',
            self::Kematian => 'Kematian',
            self::Pindah => 'Pindah',
            self::UbahData => 'Ubah Data',
        };
    }

    public static function memberChangeOptions(): array
    {
        return collect([self::Kelahiran, self::Kematian, self::Pindah, self::UbahData])
            ->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
    }
}

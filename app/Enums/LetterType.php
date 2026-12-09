<?php

namespace App\Enums;

enum LetterType: string
{
    case Domisili = 'domisili';
    case KtpKk = 'ktp_kk';
    case Skck = 'skck';
    case Usaha = 'usaha';
    case Kematian = 'kematian';

    public function label(): string
    {
        return match ($this) {
            self::Domisili => 'Surat Keterangan Domisili',
            self::KtpKk => 'Pengantar KTP/KK Baru',
            self::Skck => 'Pengantar SKCK',
            self::Usaha => 'Surat Keterangan Usaha',
            self::Kematian => 'Surat Keterangan Kematian',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
    }
}

<?php

namespace App\Enums;

enum AnnouncementPriority: string
{
    case Normal = 'normal';
    case Penting = 'penting';
    case Darurat = 'darurat';

    public function label(): string
    {
        return match ($this) {
            self::Normal => 'Normal',
            self::Penting => 'Penting',
            self::Darurat => 'Darurat',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
    }
}

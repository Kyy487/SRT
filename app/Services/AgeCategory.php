<?php

namespace App\Services;

use Carbon\CarbonInterface;

class AgeCategory
{
    public function of(CarbonInterface $birth): string
    {
        $age = $birth->age;

        return match (true) {
            $age < 5 => 'balita',
            $age < 17 => 'anak',
            $age < 60 => 'produktif',
            default => 'lansia',
        };
    }

    public function label(string $category): string
    {
        return match ($category) {
            'balita' => 'Balita',
            'anak' => 'Anak',
            'produktif' => 'Usia Produktif',
            'lansia' => 'Lansia',
            default => ucfirst($category),
        };
    }
}

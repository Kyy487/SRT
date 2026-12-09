<?php

namespace Database\Factories;

use App\Enums\DuesBillStatus;
use App\Enums\DuesFrequency;
use App\Enums\DuesType;
use App\Models\DuesBill;
use App\Models\Family;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DuesBill>
 */
class DuesBillFactory extends Factory
{
    public function definition(): array
    {
        $frequency = fake()->randomElement(DuesFrequency::cases());
        $start = $frequency === DuesFrequency::Mingguan
            ? now()->startOfWeek()
            : now()->startOfMonth();
        $end = $frequency === DuesFrequency::Mingguan
            ? $start->copy()->addDays(6)
            : $start->copy()->endOfMonth();

        return [
            'family_id' => Family::factory(),
            'type' => fake()->randomElement(DuesType::cases()),
            'frequency' => $frequency,
            'period_start' => $start->toDateString(),
            'period_end' => $end->toDateString(),
            'amount' => 50000,
            'paid_amount' => 0,
            'due_date' => $end->toDateString(),
            'status' => DuesBillStatus::BelumBayar,
        ];
    }
}

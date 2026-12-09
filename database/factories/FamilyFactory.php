<?php

namespace Database\Factories;

use App\Enums\OccupancyStatus;
use App\Models\Family;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Family>
 */
class FamilyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'no_kk' => fake()->numerify('################'),
            'head_of_family_name' => fake()->name(),
            'address_block' => 'Blok '.strtoupper(fake()->bothify('?#')).' No. '.fake()->numberBetween(1, 50),
            'occupancy_status' => OccupancyStatus::Tetap,
            'is_bansos_recipient' => false,
        ];
    }
}

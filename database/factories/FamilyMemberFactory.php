<?php

namespace Database\Factories;

use App\Enums\Gender;
use App\Enums\Relationship;
use App\Models\Family;
use App\Models\FamilyMember;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FamilyMember>
 */
class FamilyMemberFactory extends Factory
{
    public function definition(): array
    {
        return [
            'family_id' => Family::factory(),
            'nik' => fake()->unique()->numerify('################'),
            'full_name' => fake()->name(),
            'gender' => fake()->randomElement([Gender::L, Gender::P]),
            'birth_date' => fake()->dateTimeBetween('-70 years', '-1 years')->format('Y-m-d'),
            'relationship' => Relationship::Anak,
            'occupation' => null,
            'is_alive' => true,
        ];
    }
}

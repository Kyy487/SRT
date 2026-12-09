<?php

namespace Database\Factories;

use App\Enums\ComplaintCategory;
use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use App\Models\Family;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Complaint>
 */
class ComplaintFactory extends Factory
{
    public function definition(): array
    {
        return [
            'family_id' => Family::factory(),
            'reported_by' => User::factory(),
            'category' => fake()->randomElement(ComplaintCategory::cases()),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'photo_path' => null,
            'latitude' => null,
            'longitude' => null,
            'location_text' => null,
            'status' => ComplaintStatus::Baru,
        ];
    }
}

<?php

namespace Database\Factories;

use App\Enums\GuestReportStatus;
use App\Models\Family;
use App\Models\GuestReport;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GuestReport>
 */
class GuestReportFactory extends Factory
{
    public function definition(): array
    {
        $visitAt = now()->addDay()->setMinute(0)->setSecond(0);

        return [
            'family_id' => Family::factory(),
            'reported_by' => User::factory(),
            'guest_name' => fake()->name(),
            'guest_phone' => '628'.fake()->numerify('##########'),
            'guest_count' => fake()->numberBetween(1, 5),
            'guest_address' => fake()->address(),
            'purpose' => fake()->sentence(3),
            'visit_at' => $visitAt,
            'leave_at' => $visitAt->copy()->addHours(2),
            'vehicle_plate' => strtoupper(fake()->bothify('? #### ??')),
            'notes' => null,
            'status' => GuestReportStatus::Dilaporkan,
        ];
    }
}

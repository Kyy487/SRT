<?php

namespace Database\Factories;

use App\Enums\Jabatan;
use App\Enums\Role;
use App\Enums\VerificationStatus;
use App\Models\Family;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'family_id' => Family::factory(),
            'member_id' => null,
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone_whatsapp' => '62'.fake()->unique()->numerify('##########'),
            'password' => static::$password ??= Hash::make('password'),
            'role' => Role::Warga,
            'jabatan' => null,
            'verification_status' => VerificationStatus::Approved,
            'verified_at' => now(),
            'is_active' => true,
            'remember_token' => Str::random(10),
        ];
    }

    public function pengurus(): static
    {
        return $this->state(fn () => [
            'role' => Role::Pengurus,
            'jabatan' => Jabatan::KetuaRt,
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn () => [
            'verification_status' => VerificationStatus::Unverified,
            'verified_at' => null,
        ]);
    }
}

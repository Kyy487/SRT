<?php

namespace Database\Factories;

use App\Enums\LetterStatus;
use App\Enums\LetterType;
use App\Models\FamilyMember;
use App\Models\LetterRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LetterRequest>
 */
class LetterRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'family_member_id' => FamilyMember::factory(),
            'letter_type' => LetterType::Domisili,
            'purpose_description' => fake()->sentence(),
            'attachment_path' => 'letters/attachments/test.pdf',
            'status' => LetterStatus::MenungguVerifikasi,
        ];
    }
}

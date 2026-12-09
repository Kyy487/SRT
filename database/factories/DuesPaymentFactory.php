<?php

namespace Database\Factories;

use App\Enums\DuesPaymentStatus;
use App\Models\DuesBill;
use App\Models\DuesPayment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DuesPayment>
 */
class DuesPaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'dues_bill_id' => DuesBill::factory(),
            'paid_amount' => 20000,
            'paid_at' => now()->toDateString(),
            'proof_path' => 'dues/test.pdf',
            'status' => DuesPaymentStatus::Pending,
            'verified_by' => null,
            'verified_at' => null,
            'admin_notes' => null,
        ];
    }
}

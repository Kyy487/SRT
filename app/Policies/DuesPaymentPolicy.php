<?php

namespace App\Policies;

use App\Models\DuesPayment;
use App\Models\User;

class DuesPaymentPolicy
{
    public function view(User $user, DuesPayment $payment): bool
    {
        return $user->isPengurus() || $payment->bill->family_id === $user->family_id;
    }

    public function verify(User $user): bool
    {
        return $user->isPengurus();
    }
}

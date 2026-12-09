<?php

namespace App\Policies;

use App\Enums\DuesBillStatus;
use App\Models\DuesBill;
use App\Models\User;

class DuesBillPolicy
{
    public function view(User $user, DuesBill $bill): bool
    {
        return $user->isPengurus() || $bill->family_id === $user->family_id;
    }

    public function pay(User $user, DuesBill $bill): bool
    {
        return ! $user->isPengurus()
            && $bill->family_id === $user->family_id
            && $bill->status !== DuesBillStatus::Lunas;
    }

    public function manage(User $user): bool
    {
        return $user->isPengurus();
    }
}

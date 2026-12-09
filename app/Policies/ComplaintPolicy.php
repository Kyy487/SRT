<?php

namespace App\Policies;

use App\Models\Complaint;
use App\Models\User;

class ComplaintPolicy
{
    public function view(User $user, Complaint $complaint): bool
    {
        return $user->isPengurus() || $complaint->family_id === $user->family_id;
    }

    public function manage(User $user): bool
    {
        return $user->isPengurus();
    }
}

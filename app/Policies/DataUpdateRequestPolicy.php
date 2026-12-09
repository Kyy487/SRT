<?php

namespace App\Policies;

use App\Models\DataUpdateRequest;
use App\Models\User;

class DataUpdateRequestPolicy
{
    public function view(User $user, DataUpdateRequest $request): bool
    {
        return $user->isPengurus() || $request->requested_by === $user->id;
    }

    public function manage(User $user): bool
    {
        return $user->isPengurus();
    }
}

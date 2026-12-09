<?php

namespace App\Policies;

use App\Models\LetterRequest;
use App\Models\User;

class LetterRequestPolicy
{
    public function view(User $user, LetterRequest $letter): bool
    {
        return $user->isPengurus() || $letter->user_id === $user->id;
    }

    public function manage(User $user): bool
    {
        return $user->isPengurus();
    }
}

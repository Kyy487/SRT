<?php

namespace App\Services;

use App\Enums\Relationship;
use Carbon\CarbonInterface;

class EligibilityService
{
    public function isEligible(?CarbonInterface $birth, Relationship $relationship): bool
    {
        if ($relationship->countsAsMarried()) {
            return true;
        }

        return $birth !== null && $birth->age >= 17;
    }
}

<?php

namespace App\Policies;

use App\Enums\GuestReportStatus;
use App\Models\GuestReport;
use App\Models\User;

class GuestReportPolicy
{
    public function view(User $user, GuestReport $report): bool
    {
        return $user->isPengurus() || $report->family_id === $user->family_id;
    }

    public function manage(User $user): bool
    {
        return $user->isPengurus();
    }

    public function cancel(User $user, GuestReport $report): bool
    {
        return $report->family_id === $user->family_id
            && $report->status === GuestReportStatus::Dilaporkan;
    }
}

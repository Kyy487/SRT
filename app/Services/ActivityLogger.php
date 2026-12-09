<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ActivityLogger
{
    public function log(
        ?User $actor,
        string $action,
        ?Model $subject,
        string $description,
        array $properties = [],
    ): void {
        $ip = null;

        try {
            $ip = request()->ip();
        } catch (\Throwable) {
            $ip = null;
        }

        ActivityLog::create([
            'actor_id' => $actor?->id,
            'action' => $action,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'description' => $description,
            'properties' => $properties ?: null,
            'ip_address' => $ip,
        ]);
    }
}

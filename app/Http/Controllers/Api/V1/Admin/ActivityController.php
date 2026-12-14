<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Models\ActivityLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ActivityController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $logs = ActivityLog::with('actor')->latest()->paginate($this->pagination($request));

        return $this->paginated($logs, fn (ActivityLog $log) => [
            'id' => $log->id,
            'action' => $log->action,
            'description' => $log->description,
            'actor' => $log->actor?->name,
            'created_at' => optional($log->created_at)->toIso8601String(),
        ]);
    }
}

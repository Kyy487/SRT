<?php

namespace App\Http\Controllers\Api\V1\Warga;

use App\Http\Controllers\Api\V1\ApiController;
use App\Models\Event;
use Illuminate\Http\JsonResponse;

class EventController extends ApiController
{
    public function index(): JsonResponse
    {
        $events = Event::orderByDesc('start_time')->get();

        return $this->ok(['data' => $events->map(fn (Event $event) => $this->eventPayload($event))->values()]);
    }
}

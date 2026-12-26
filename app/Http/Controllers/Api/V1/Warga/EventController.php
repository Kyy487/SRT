<?php

namespace App\Http\Controllers\Api\V1\Warga;

use App\Http\Controllers\Api\V1\ApiController;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EventController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = Event::orderByDesc('start_time');

        return $this->paginated($query->paginate($this->pagination($request)), fn (Event $event) => $this->eventPayload($event));
    }
}

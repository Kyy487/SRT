<?php

namespace App\Http\Controllers\Api\V1\Warga;

use App\Http\Controllers\Api\V1\ApiController;
use App\Models\Announcement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnnouncementController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = Announcement::published()->with('author')->latest('published_at')->latest('id');

        return $this->paginated($query->paginate($this->pagination($request)), fn (Announcement $announcement) => $this->announcementPayload($announcement));
    }
}

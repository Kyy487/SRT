<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\AnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnnouncementController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = Announcement::with('author')->latest('published_at')->latest('id');

        return $this->paginated($query->paginate($this->pagination($request)), fn (Announcement $announcement) => $this->announcementPayload($announcement));
    }

    public function store(AnnouncementRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['author_id'] = $request->user()->id;
        $data['published_at'] = $data['published_at'] ?? now();

        $announcement = Announcement::create($data);

        return $this->ok(['announcement' => $this->announcementPayload($announcement)], 201);
    }
}

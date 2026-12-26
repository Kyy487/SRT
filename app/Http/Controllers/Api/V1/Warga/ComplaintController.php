<?php

namespace App\Http\Controllers\Api\V1\Warga;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\StoreComplaintRequest;
use App\Models\Complaint;
use App\Services\ComplaintService;
use App\Services\ImageUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ComplaintController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = Complaint::where('family_id', $request->user()->family_id)
            ->with(['updates.actor', 'reporter.family', 'family'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        return $this->paginated($query->paginate($this->pagination($request)), fn (Complaint $complaint) => $this->complaintPayload($complaint));
    }

    public function store(StoreComplaintRequest $request, ComplaintService $service, ImageUploadService $images): JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();
        $data['photo_path'] = $request->hasFile('photo')
            ? $images->storeImage($request->file('photo'), "complaints/{$user->family_id}", 'local', 1600, 82, 'photo')
            : null;

        try {
            $complaint = $service->create($user, $data);
        } catch (\Throwable $e) {
            if ($data['photo_path']) {
                Storage::disk('local')->delete($data['photo_path']);
            }

            throw $e;
        }

        return $this->ok(['complaint' => $this->complaintPayload($complaint)], 201);
    }

    public function show(Request $request, Complaint $pengaduan): JsonResponse
    {
        $this->authorize('view', $pengaduan);

        return $this->ok(['complaint' => $this->complaintPayload($pengaduan)]);
    }

    public function photo(Request $request, Complaint $pengaduan)
    {
        $this->authorize('view', $pengaduan);
        abort_unless($pengaduan->photo_path, 404);

        return $this->fileResponse($pengaduan->photo_path);
    }
}

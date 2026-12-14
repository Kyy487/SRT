<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Enums\ComplaintStatus;
use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\UpdateComplaintStatusRequest;
use App\Models\Complaint;
use App\Services\ComplaintService;
use Illuminate\Http\JsonResponse;

class ComplaintController extends ApiController
{
    public function show(Complaint $pengaduan): JsonResponse
    {
        $this->authorize('manage', $pengaduan);

        return $this->ok(['complaint' => $this->complaintPayload($pengaduan, true)]);
    }

    public function updateStatus(UpdateComplaintStatusRequest $request, Complaint $pengaduan, ComplaintService $service): JsonResponse
    {
        $this->authorize('manage', $pengaduan);

        $complaint = $service->transition(
            $pengaduan,
            $request->user(),
            ComplaintStatus::from($request->status),
            $request->input('note')
        );

        return $this->ok(['complaint' => $this->complaintPayload($complaint, true)]);
    }

    public function photo(Complaint $pengaduan)
    {
        $this->authorize('manage', $pengaduan);
        abort_unless($pengaduan->photo_path, 404);

        return $this->fileResponse($pengaduan->photo_path);
    }
}

<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Models\LetterRequest;
use App\Services\LetterWorkflowService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class LetterController extends ApiController
{
    public function show(LetterRequest $surat): JsonResponse
    {
        Gate::authorize('manage', LetterRequest::class);

        return $this->ok(['letter' => $this->letterPayload($surat)]);
    }

    public function process(Request $request, LetterRequest $surat, LetterWorkflowService $service): JsonResponse
    {
        Gate::authorize('manage', LetterRequest::class);
        $service->process($surat, $request->user());

        return $this->ok(['letter' => $this->letterPayload($surat->fresh())]);
    }

    public function approve(Request $request, LetterRequest $surat, LetterWorkflowService $service): JsonResponse
    {
        Gate::authorize('manage', LetterRequest::class);
        $letter = $service->approve($surat, $request->user());

        return $this->ok(['letter' => $this->letterPayload($letter)]);
    }

    public function reject(Request $request, LetterRequest $surat, LetterWorkflowService $service): JsonResponse
    {
        Gate::authorize('manage', LetterRequest::class);
        $data = $request->validate(['rejection_reason' => ['required', 'string', 'max:1000']]);
        $service->reject($surat, $request->user(), $data['rejection_reason']);

        return $this->ok(['letter' => $this->letterPayload($surat->fresh())]);
    }

    public function download(LetterRequest $surat)
    {
        Gate::authorize('manage', LetterRequest::class);
        abort_unless($surat->generated_pdf_path, 404);

        return $this->fileResponse($surat->generated_pdf_path, str_replace('/', '-', $surat->letter_number).'.pdf');
    }

    public function attachment(LetterRequest $surat)
    {
        Gate::authorize('manage', LetterRequest::class);
        abort_unless($surat->attachment_path, 404);

        return $this->fileResponse($surat->attachment_path);
    }
}

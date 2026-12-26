<?php

namespace App\Http\Controllers\Api\V1\Warga;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\StoreLetterRequest;
use App\Models\LetterRequest;
use App\Services\ImageUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LetterController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = $request->user()->letterRequests()->with(['member', 'user.family'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        return $this->paginated($query->paginate($this->pagination($request)), fn (LetterRequest $letter) => $this->letterPayload($letter));
    }

    public function store(StoreLetterRequest $request, ImageUploadService $images): JsonResponse
    {
        $user = $request->user();
        $path = $images->storeImageOrFile($request->file('attachment'), "letters/{$user->id}", 'local', 'attachment');

        $letter = $user->letterRequests()->create([
            'family_member_id' => $request->integer('family_member_id') ?: null,
            'letter_type' => $request->letter_type,
            'purpose_description' => $request->purpose_description,
            'attachment_path' => $path,
            'status' => 'menunggu_verifikasi',
        ]);

        return $this->ok(['letter' => $this->letterPayload($letter)], 201);
    }

    public function show(Request $request, LetterRequest $surat): JsonResponse
    {
        $this->authorize('view', $surat);

        return $this->ok(['letter' => $this->letterPayload($surat)]);
    }

    public function download(Request $request, LetterRequest $surat)
    {
        $this->authorize('view', $surat);
        abort_unless($surat->generated_pdf_path, 404);

        return $this->fileResponse($surat->generated_pdf_path, str_replace('/', '-', $surat->letter_number).'.pdf');
    }

    public function attachment(Request $request, LetterRequest $surat)
    {
        $this->authorize('view', $surat);
        abort_unless($surat->attachment_path, 404);

        return $this->fileResponse($surat->attachment_path);
    }
}

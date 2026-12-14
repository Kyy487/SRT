<?php

namespace App\Http\Controllers\Api\V1\Warga;

use App\Http\Controllers\Api\V1\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FamilyController extends ApiController
{
    public function show(Request $request): JsonResponse
    {
        $family = $request->user()->family()->firstOrFail();

        $this->authorize('view', $family);

        return $this->ok(['family' => $this->familyPayload($family)]);
    }
}

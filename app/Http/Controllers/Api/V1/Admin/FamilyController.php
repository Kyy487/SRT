<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Models\Family;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FamilyController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = Family::query()->withCount(['members', 'users'])->latest();

        if ($search = $request->string('q')->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('head_of_family_name', 'like', "%{$search}%")
                    ->orWhere('address_block', 'like', "%{$search}%");
            });
        }

        $category = $request->string('category')->toString();
        if (in_array($category, ['tetap', 'kontrak', 'kos'], true)) {
            $query->where('occupancy_status', $category);
        } elseif ($category === 'bansos') {
            $query->where('is_bansos_recipient', true);
        }

        return $this->paginated($query->paginate($this->pagination($request)), fn (Family $family) => $this->familyPayload($family, false));
    }

    public function show(Family $family): JsonResponse
    {
        return $this->ok(['family' => $this->familyPayload($family, true)]);
    }
}

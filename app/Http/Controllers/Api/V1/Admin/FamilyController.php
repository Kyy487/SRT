<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Models\Family;
use App\Support\IdentityNumber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FamilyController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = Family::query()
            ->withCount([
                'members' => fn ($memberQuery) => $memberQuery->where('is_alive', true),
                'users',
            ])
            ->latest();

        if ($search = $request->string('q')->toString()) {
            $normalized = IdentityNumber::normalize($search);
            $noKkHash = strlen((string) $normalized) === 16 ? IdentityNumber::hash($normalized) : null;

            $query->where(function ($q) use ($search, $noKkHash) {
                $q->where('head_of_family_name', 'like', "%{$search}%")
                    ->orWhere('address_block', 'like', "%{$search}%")
                    ->when($noKkHash, fn ($inner) => $inner->orWhere('no_kk_hash', $noKkHash));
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

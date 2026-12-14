<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\OccupancyStatus;
use App\Enums\Role;
use App\Enums\VerificationStatus;
use App\Models\Family;
use App\Models\User;
use App\Support\IdentityNumber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AuthController extends ApiController
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $user = User::where('email', $data['email'])->where('is_active', true)->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => [trans('auth.failed')],
            ]);
        }

        $token = $user->createToken($data['device_name'] ?? 'srt-mobile')->plainTextToken;

        return $this->ok([
            'token' => $token,
            'user' => $this->userPayload($user),
        ]);
    }

    public function register(Request $request): JsonResponse
    {
        $noKk = IdentityNumber::normalize($request->input('no_kk'));
        if ($noKk !== null) {
            $request->merge(['no_kk' => $noKk]);
        }

        $noKkHash = IdentityNumber::hash($request->input('no_kk'));
        $familyExists = $noKkHash !== null
            ? Family::query()->where('no_kk_hash', $noKkHash)->orWhere('no_kk', $request->input('no_kk'))->exists()
            : false;

        $data = $request->validate([
            'no_kk' => ['required', 'digits:16'],
            'head_of_family_name' => ['nullable', Rule::requiredIf(! $familyExists), 'string', 'max:150'],
            'address_block' => ['nullable', Rule::requiredIf(! $familyExists), 'string', 'max:100'],
            'occupancy_status' => ['nullable', Rule::requiredIf(! $familyExists), Rule::enum(OccupancyStatus::class)],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:150', 'unique:users,email'],
            'phone_whatsapp' => ['required', 'regex:/^628[0-9]{8,13}$/', 'unique:users,phone_whatsapp'],
            'password' => ['required', 'confirmed', 'min:8'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $family = $this->resolveFamily($data, $familyExists);

        $user = User::create([
            'family_id' => $family->id,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone_whatsapp' => $data['phone_whatsapp'],
            'password' => $data['password'],
            'role' => Role::Warga,
            'verification_status' => VerificationStatus::Unverified,
        ]);

        $token = $user->createToken($data['device_name'] ?? 'srt-mobile')->plainTextToken;

        return $this->ok([
            'token' => $token,
            'user' => $this->userPayload($user),
        ], 201);
    }

    public function me(Request $request): JsonResponse
    {
        return $this->ok(['user' => $this->userPayload($request->user())]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return $this->ok(['message' => 'Logged out.']);
    }

    private function resolveFamily(array $data, bool $familyExists): Family
    {
        $noKk = $data['no_kk'];
        $noKkHash = IdentityNumber::hash($noKk);

        $existing = $noKkHash !== null
            ? Family::query()->where('no_kk_hash', $noKkHash)->orWhere('no_kk', $noKk)->first()
            : null;

        if ($existing) {
            return $existing;
        }

        if ($familyExists) {
            return Family::where('no_kk_hash', $noKkHash)->firstOrFail();
        }

        return Family::create([
            'no_kk' => $noKk,
            'head_of_family_name' => $data['head_of_family_name'],
            'address_block' => $data['address_block'],
            'occupancy_status' => $data['occupancy_status'],
        ]);
    }
}

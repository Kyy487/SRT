<?php

namespace App\Http\Controllers\Auth;

use App\Enums\OccupancyStatus;
use App\Enums\Role;
use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Family;
use App\Models\User;
use App\Support\IdentityNumber;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register', [
            'occupancyOptions' => OccupancyStatus::options(),
        ]);
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = DB::transaction(function () use ($request) {
            $noKk = IdentityNumber::normalize($request->input('no_kk'));
            $noKkHash = IdentityNumber::hash($noKk);

            $family = Family::query()
                ->when($noKkHash, fn ($q) => $q->where('no_kk_hash', $noKkHash)->orWhere('no_kk', $noKk))
                ->lockForUpdate()
                ->first();

            if (! $family) {
                $family = Family::create([
                    'no_kk' => $noKk,
                    'head_of_family_name' => $request->string('head_of_family_name')->toString(),
                    'address_block' => $request->string('address_block')->toString(),
                    'occupancy_status' => $request->enum('occupancy_status', OccupancyStatus::class),
                ]);
            }

            return User::create([
                'family_id' => $family->id,
                'name' => $request->string('name'),
                'email' => $request->string('email'),
                'phone_whatsapp' => $request->string('phone_whatsapp'),
                'password' => $request->string('password'),
                'role' => Role::Warga,
                'verification_status' => VerificationStatus::Unverified,
            ]);
        });

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('verifikasi.show');
    }
}

<?php

namespace App\Http\Requests\Auth;

use App\Models\Family;
use App\Models\FamilyMember;
use App\Models\User;
use App\Support\IdentityNumber;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mode' => ['required', 'in:email,kk'],
            'email' => ['required_if:mode,email', 'nullable', 'string', 'email'],
            'no_kk' => ['required_if:mode,kk', 'nullable', 'digits:16'],
            'nik' => ['required_if:mode,kk', 'nullable', 'digits:16'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $credentials = ['password' => $this->string('password')->toString()];
        $remember = $this->boolean('remember');

        if ($this->input('mode') === 'email') {
            $credentials['email'] = $this->string('email')->toString();
            $credentials['is_active'] = true;
        } else {
            $user = $this->resolveUserByNik();

            if (! $user) {
                RateLimiter::hit($this->throttleKey());

                throw ValidationException::withMessages([
                    'no_kk' => 'Nomor KK / NIK tidak cocok atau akun belum terverifikasi.',
                ]);
            }

            $credentials['email'] = $user->email;
            $credentials['is_active'] = true;
        }

        if (! Auth::attempt($credentials, $remember)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'password' => trans('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    private function resolveUserByNik(): ?User
    {
        $noKk = IdentityNumber::normalize($this->input('no_kk'));
        $nik = IdentityNumber::normalize($this->input('nik'));
        $noKkHash = IdentityNumber::hash($noKk);
        $nikHash = IdentityNumber::hash($nik);

        $family = Family::query()
            ->when($noKkHash, fn ($q) => $q->where('no_kk_hash', $noKkHash)->orWhere('no_kk', $noKk))
            ->first();

        if (! $family) {
            return null;
        }

        $member = FamilyMember::query()
            ->where('family_id', $family->id)
            ->when($nikHash, fn ($q) => $q->where('nik_hash', $nikHash)->orWhere('nik', $nik))
            ->first();

        if (! $member) {
            return null;
        }

        return User::where('member_id', $member->id)->where('is_active', true)->first();
    }

    /**
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'password' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    public function throttleKey(): string
    {
        $identity = $this->input('mode') === 'kk'
            ? (IdentityNumber::hash($this->input('no_kk')) ?? $this->string('no_kk')).'|'.(IdentityNumber::hash($this->input('nik')) ?? $this->string('nik'))
            : $this->string('email');

        return Str::transliterate(Str::lower((string) $identity).'|'.$this->ip());
    }
}

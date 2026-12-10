<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-lg font-semibold text-slate-900">Masuk ke {{ config('app.name') }}</h2>
        <p class="mt-1 text-sm text-slate-500">RT {{ config('srt.rt') }} / RW {{ config('srt.rw') }}</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" x-data="{ mode: '{{ old('mode', 'email') }}' }" class="space-y-4">
        @csrf
        <input type="hidden" name="mode" :value="mode">

        <div class="grid grid-cols-2 gap-2 rounded-lg bg-slate-100 p-1 text-sm">
            <button type="button" @click="mode = 'email'"
                    :class="mode === 'email' ? 'bg-white shadow text-slate-900' : 'text-slate-500'"
                    class="rounded-md py-1.5 font-medium">Email</button>
            <button type="button" @click="mode = 'kk'"
                    :class="mode === 'kk' ? 'bg-white shadow text-slate-900' : 'text-slate-500'"
                    class="rounded-md py-1.5 font-medium">No. KK + NIK</button>
        </div>

        <div x-show="mode === 'email'" x-cloak>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email')" autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div x-show="mode === 'kk'" x-cloak class="space-y-4">
            <div>
                <x-input-label for="no_kk" value="Nomor KK" />
                <x-text-input id="no_kk" name="no_kk" type="text" inputmode="numeric" maxlength="16"
                              class="mt-1 block w-full" :value="old('no_kk')" placeholder="16 digit" />
                <x-input-error :messages="$errors->get('no_kk')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="nik" value="NIK Anda" />
                <x-text-input id="nik" name="nik" type="text" inputmode="numeric" maxlength="16"
                              class="mt-1 block w-full" :value="old('nik')" placeholder="16 digit" />
                <x-input-error :messages="$errors->get('nik')" class="mt-1" />
            </div>
        </div>

        <div>
            <x-input-label for="password" value="Kata Sandi" />
            <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember" class="inline-flex items-center gap-2 text-sm text-slate-600">
                <input id="remember" type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                Ingat saya
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-emerald-700 hover:underline">Lupa sandi?</a>
            @endif
        </div>

        <x-primary-button class="w-full justify-center">Masuk</x-primary-button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-medium text-emerald-700 hover:underline">Daftar / Gabung KK</a>
    </p>
</x-guest-layout>

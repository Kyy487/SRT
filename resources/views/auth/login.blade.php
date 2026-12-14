<x-guest-layout>
    <div class="mb-4 border-b border-[#9f1239]/15 pb-3">
        <span class="inline-block rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
            OTENTIKASI AKUN
        </span>
        <h1 class="mt-1.5 text-lg font-bold tracking-tight text-[#4c0519]">Masuk ke Akun</h1>
        <p class="mt-0.5 text-xs leading-relaxed text-[#4c0519]/75">
            Gunakan Email pengurus/warga atau kombinasi Nomor KK &amp; NIK terverifikasi.
        </p>
    </div>

    <x-auth-session-status class="mb-3" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" x-data="{ mode: '{{ old('mode', 'email') }}' }" class="space-y-3">
        @csrf
        <input type="hidden" name="mode" :value="mode">

        <!-- Segmented Control Tab (Email vs No. KK + NIK) -->
        <div>
            <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#831843]">Metode Masuk</span>
            <div class="mt-1.5 grid grid-cols-2 gap-1.5 rounded-lg border border-[#9f1239]/25 bg-[#fff1f2] p-1 text-xs">
                <button type="button" @click="mode = 'email'"
                        :class="mode === 'email' ? 'bg-[#e11d48] text-white font-semibold shadow-2xs' : 'text-[#4c0519]/75 hover:text-[#4c0519]'"
                        class="min-h-[38px] rounded-md px-3 transition duration-150">
                    Email
                </button>
                <button type="button" @click="mode = 'kk'"
                        :class="mode === 'kk' ? 'bg-[#e11d48] text-white font-semibold shadow-2xs' : 'text-[#4c0519]/75 hover:text-[#4c0519]'"
                        class="min-h-[38px] rounded-md px-3 transition duration-150">
                    No. KK + NIK
                </button>
            </div>
        </div>

        <!-- Mode Email -->
        <div x-show="mode === 'email'" x-cloak>
            <label for="email" class="block text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                Alamat Email
            </label>
            <input id="email" name="email" type="email" value="{{ old('email') }}"
                   placeholder="nama@email.com" autocomplete="username"
                   class="mt-1.5 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-medium text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Mode No. KK + NIK -->
        <div x-show="mode === 'kk'" x-cloak class="space-y-3 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2]/50 p-3">
            <div>
                <label for="no_kk" class="block text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                    Nomor KK (16 Digit)
                </label>
                <input id="no_kk" name="no_kk" type="text" inputmode="numeric" maxlength="16"
                       value="{{ old('no_kk') }}" placeholder="3201xxxxxxxxxxxx"
                       class="mt-1.5 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-medium text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
                <x-input-error :messages="$errors->get('no_kk')" class="mt-1" />
            </div>
            <div>
                <label for="nik" class="block text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                    NIK Anggota (16 Digit)
                </label>
                <input id="nik" name="nik" type="text" inputmode="numeric" maxlength="16"
                       value="{{ old('nik') }}" placeholder="3201xxxxxxxxxxxx"
                       class="mt-1.5 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-medium text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
                <x-input-error :messages="$errors->get('nik')" class="mt-1" />
            </div>
            <p class="text-[11px] leading-4 text-[#831843]/80">
                Pastikan Nomor KK dan NIK sudah terdaftar &amp; diverifikasi pengurus RT.
            </p>
        </div>

        <!-- Kata Sandi -->
        <div>
            <label for="password" class="block text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                Kata Sandi
            </label>
            <input id="password" name="password" type="password"
                   placeholder="••••••••" autocomplete="current-password"
                   class="mt-1.5 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-medium text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Ingat Saya & Lupa Sandi -->
        <div class="flex flex-wrap items-center justify-between gap-2">
            <label for="remember" class="inline-flex min-h-[36px] cursor-pointer items-center gap-2 text-xs text-[#4c0519]">
                <input id="remember" type="checkbox" name="remember" class="rounded border-[#9f1239]/40 text-[#e11d48] focus:ring-[#e11d48]">
                Ingat saya
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="inline-flex min-h-[36px] items-center text-xs font-semibold text-[#e11d48] hover:text-[#be123c] hover:underline">
                    Lupa kata sandi?
                </a>
            @endif
        </div>

        <button type="submit"
                class="inline-flex min-h-[40px] w-full items-center justify-center rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c]">
            Masuk Sekarang →
        </button>
    </form>

    <!-- Blok Daftar Akun Warga -->
    <div class="mt-4 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2]/70 p-3 text-center">
        <p class="text-xs text-[#4c0519]/80">Warga baru atau belum memiliki akun?</p>
        <a href="{{ route('register') }}" class="mt-1.5 inline-flex min-h-[38px] w-full items-center justify-center rounded-lg border border-[#e11d48]/40 bg-white px-4 text-xs font-semibold uppercase tracking-wider text-[#e11d48] transition hover:bg-[#fecdd3]/40">
            Daftar / Gabung KK
        </a>
    </div>
</x-guest-layout>
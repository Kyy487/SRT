<x-guest-layout>
    <div class="mb-4 border-b border-[#9f1239]/15 pb-3">
        <span class="inline-block rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
            PENDAFTARAN WARGA
        </span>
        <h1 class="mt-1.5 text-lg font-bold tracking-tight text-[#4c0519]">Daftar Akun Warga</h1>
        <p class="mt-0.5 text-xs leading-relaxed text-[#4c0519]/75">
            Satu akun untuk satu anggota keluarga. Data akan dicek oleh pengurus RT.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-3">
        @csrf

        <div>
            <label for="no_kk" class="block text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                Nomor KK (16 Digit)
            </label>
            <input id="no_kk" name="no_kk" type="text" inputmode="numeric" maxlength="16"
                   value="{{ old('no_kk') }}" placeholder="3201xxxxxxxxxxxx"
                   aria-describedby="no_kk_hint" required
                   class="mt-1.5 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-medium text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
            <p id="no_kk_hint" class="mt-1 text-[11px] leading-4 text-[#831843]/80">
                Jika Nomor KK sudah terdaftar, akun Anda akan bergabung ke KK tersebut.
            </p>
            <x-input-error :messages="$errors->get('no_kk')" class="mt-1" />
        </div>

        <!-- Blok Data KK -->
        <div class="space-y-3 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2]/50 p-3">
            <div>
                <h2 class="text-[11px] font-bold uppercase tracking-wider text-[#831843]">Data Kartu Keluarga (KK)</h2>
                <p class="mt-0.5 text-[11px] leading-4 text-[#4c0519]/75">
                    Isi bagian ini hanya jika Nomor KK belum pernah terdaftar. Data KK yang sudah ada tidak akan diubah.
                </p>
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label for="head_of_family_name" class="block text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                        Nama Kepala Keluarga
                    </label>
                    <input id="head_of_family_name" name="head_of_family_name" type="text"
                           value="{{ old('head_of_family_name') }}" placeholder="Nama sesuai KK"
                           class="mt-1.5 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-medium text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
                    <x-input-error :messages="$errors->get('head_of_family_name')" class="mt-1" />
                </div>
                <div>
                    <label for="address_block" class="block text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                        Blok / Alamat
                    </label>
                    <input id="address_block" name="address_block" type="text"
                           value="{{ old('address_block') }}" placeholder="Contoh: Blok A No. 12"
                           class="mt-1.5 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-medium text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
                    <x-input-error :messages="$errors->get('address_block')" class="mt-1" />
                </div>
            </div>

            <div>
                <label for="occupancy_status" class="block text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                    Status Hunian
                </label>
                <select id="occupancy_status" name="occupancy_status"
                        class="mt-1.5 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-medium text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                    @foreach ($occupancyOptions as $value => $label)
                        <option value="{{ $value }}" @selected(old('occupancy_status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('occupancy_status')" class="mt-1" />
            </div>
        </div>

        <hr class="border-[#9f1239]/15">

        <!-- Data Akun Pribadi -->
        <div>
            <label for="name" class="block text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                Nama Lengkap Anda
            </label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required
                   placeholder="Nama lengkap sesuai KTP"
                   class="mt-1.5 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-medium text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <div class="grid gap-3 sm:grid-cols-2">
            <div>
                <label for="email" class="block text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                    Alamat Email
                </label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required
                       placeholder="nama@email.com"
                       class="mt-1.5 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-medium text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>
            <div>
                <label for="phone_whatsapp" class="block text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                    Nomor WhatsApp
                </label>
                <input id="phone_whatsapp" name="phone_whatsapp" type="text" value="{{ old('phone_whatsapp') }}"
                       placeholder="628xxxxxxxxxx" required
                       class="mt-1.5 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-medium text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
                <x-input-error :messages="$errors->get('phone_whatsapp')" class="mt-1" />
            </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-2">
            <div>
                <label for="password" class="block text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                    Kata Sandi
                </label>
                <input id="password" name="password" type="password" required autocomplete="new-password"
                       placeholder="Minimal 8 karakter"
                       class="mt-1.5 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-medium text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>
            <div>
                <label for="password_confirmation" class="block text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                    Ulangi Kata Sandi
                </label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                       placeholder="Ketik ulang kata sandi"
                       class="mt-1.5 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-medium text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
            </div>
        </div>

        <div class="pt-1">
            <button type="submit"
                    class="inline-flex min-h-[40px] w-full items-center justify-center rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c]">
                Daftar &amp; Lanjut Verifikasi →
            </button>
        </div>
    </form>

    <div class="mt-4 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2]/70 p-3 text-center">
        <p class="text-xs text-[#4c0519]/80">Sudah memiliki akun warga SRT?</p>
        <a href="{{ route('login') }}" class="mt-1.5 inline-flex min-h-[38px] w-full items-center justify-center rounded-lg border border-[#e11d48]/40 bg-white px-4 text-xs font-semibold uppercase tracking-wider text-[#e11d48] transition hover:bg-[#fecdd3]/40">
            Masuk ke Akun
        </a>
    </div>
</x-guest-layout>
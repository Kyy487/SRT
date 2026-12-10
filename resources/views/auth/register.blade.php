<x-guest-layout>
    <div class="mb-6">
        <p class="text-sm font-semibold text-emerald-800">SRT Digital</p>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Daftar Akun Warga</h1>
        <p class="mt-2 text-sm leading-6 text-slate-600">Satu akun untuk satu anggota keluarga. Data akan dicek oleh pengurus RT.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="no_kk" value="Nomor KK" />
            <x-text-input id="no_kk" name="no_kk" type="text" inputmode="numeric" maxlength="16"
                          class="mt-1 block w-full" :value="old('no_kk')"
                          aria-describedby="no_kk_hint" required />
            <p id="no_kk_hint" class="mt-1 text-xs leading-5 text-slate-500">
                Jika Nomor KK sudah terdaftar, akun Anda akan bergabung ke KK tersebut.
            </p>
            <x-input-error :messages="$errors->get('no_kk')" class="mt-1" />
        </div>

        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
            <h2 class="text-sm font-semibold text-slate-800">Data KK</h2>
            <p class="mt-1 text-xs leading-5 text-slate-500">
                Isi bagian ini hanya jika Nomor KK belum pernah terdaftar. Data KK yang sudah ada tidak akan diubah.
            </p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="head_of_family_name" value="Nama Kepala Keluarga" />
                <x-text-input id="head_of_family_name" name="head_of_family_name" type="text"
                              class="mt-1 block w-full" :value="old('head_of_family_name')" />
                <x-input-error :messages="$errors->get('head_of_family_name')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="address_block" value="Blok / Alamat" />
                <x-text-input id="address_block" name="address_block" type="text"
                              class="mt-1 block w-full" :value="old('address_block')" placeholder="Contoh: Blok A No. 12" />
                <x-input-error :messages="$errors->get('address_block')" class="mt-1" />
            </div>
        </div>

        <div>
            <x-input-label for="occupancy_status" value="Status Hunian" />
            <select id="occupancy_status" name="occupancy_status"
                    class="mt-1 block min-h-[44px] w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                @foreach ($occupancyOptions as $value => $label)
                    <option value="{{ $value }}" @selected(old('occupancy_status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('occupancy_status')" class="mt-1" />
        </div>

        <hr class="border-slate-200">

        <div>
            <x-input-label for="name" value="Nama Lengkap Anda" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" required />
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="email" value="Email" />
                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email')" required />
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="phone_whatsapp" value="Nomor WhatsApp" />
                <x-text-input id="phone_whatsapp" name="phone_whatsapp" type="text" class="mt-1 block w-full"
                              :value="old('phone_whatsapp')" placeholder="628xxxxxxxxxx" required />
                <x-input-error :messages="$errors->get('phone_whatsapp')" class="mt-1" />
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="password" value="Kata Sandi" />
                <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="password_confirmation" value="Ulangi Kata Sandi" />
                <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" required autocomplete="new-password" />
            </div>
        </div>

        <x-primary-button class="w-full">Daftar & Lanjut Verifikasi</x-primary-button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-emerald-800 hover:underline">Masuk</a>
    </p>
</x-guest-layout>

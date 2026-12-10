<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-lg font-semibold text-slate-900">Daftar Akun Warga</h2>
        <p class="mt-1 text-sm text-slate-500">Satu akun per anggota keluarga. Data diverifikasi pengurus.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="no_kk" value="Nomor KK" />
            <x-text-input id="no_kk" name="no_kk" type="text" inputmode="numeric" maxlength="16"
                          class="mt-1 block w-full" :value="old('no_kk')"
                          aria-describedby="no_kk_hint" required />
            <p id="no_kk_hint" class="mt-1 text-xs text-slate-500">
                Jika KK sudah pernah terdaftar, akun Anda akan bergabung ke KK tersebut.
            </p>
            <x-input-error :messages="$errors->get('no_kk')" class="mt-1" />
        </div>

        <div>
            <h3 class="text-sm font-semibold text-slate-800">Data KK</h3>
            <p class="mt-0.5 text-xs text-slate-500">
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
                              class="mt-1 block w-full" :value="old('address_block')" placeholder="Blok A No. 12" />
                <x-input-error :messages="$errors->get('address_block')" class="mt-1" />
            </div>
        </div>

        <div>
            <x-input-label for="occupancy_status" value="Status Huni" />
            <select id="occupancy_status" name="occupancy_status"
                    class="mt-1 block w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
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
                <x-input-label for="phone_whatsapp" value="WhatsApp" />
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

        <x-primary-button class="w-full justify-center">Daftar &amp; Lanjut Verifikasi</x-primary-button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-medium text-emerald-700 hover:underline">Masuk</a>
    </p>
</x-guest-layout>

<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-lg font-semibold text-slate-900">Verifikasi Akun</h2>
        <p class="mt-1 text-sm text-slate-500">
            Halo {{ $user->name }}, lengkapi data berikut agar akun Anda dapat diverifikasi pengurus RT.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    @if ($pending)
        <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-4 text-sm text-amber-800">
            <p class="font-medium">Berkas sedang ditinjau pengurus.</p>
            <p class="mt-1">Anda akan dapat mengakses layanan setelah verifikasi disetujui.</p>
        </div>
    @else
        @if ($rejected)
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <p class="font-medium">Verifikasi sebelumnya ditolak.</p>
                @if ($latest?->admin_notes)
                    <p class="mt-1">Catatan pengurus: {{ $latest->admin_notes }}</p>
                @endif
                <p class="mt-1">Silakan perbaiki dan kirim ulang berkas.</p>
            </div>
        @endif

        <form method="POST" action="{{ route('verifikasi.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <x-input-label for="ktp_nik" value="NIK (sesuai KTP)" />
                <x-text-input id="ktp_nik" name="ktp_nik" type="text" inputmode="numeric" maxlength="16"
                              class="mt-1 block w-full" :value="old('ktp_nik')" required />
                <x-input-error :messages="$errors->get('ktp_nik')" class="mt-1" />
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="ktp_gender" value="Jenis Kelamin" />
                    <select id="ktp_gender" name="ktp_gender"
                            class="mt-1 block min-h-[44px] w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                        @foreach (\App\Enums\Gender::options() as $value => $label)
                            <option value="{{ $value }}" @selected(old('ktp_gender') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('ktp_gender')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="ktp_birth_date" value="Tanggal Lahir" />
                    <x-text-input id="ktp_birth_date" name="ktp_birth_date" type="date"
                                  class="mt-1 block w-full" :value="old('ktp_birth_date')" required />
                    <x-input-error :messages="$errors->get('ktp_birth_date')" class="mt-1" />
                </div>
            </div>

            <div>
                <x-input-label for="ktp_relationship" value="Hubungan dalam Keluarga" />
                <select id="ktp_relationship" name="ktp_relationship"
                        class="mt-1 block min-h-[44px] w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                    @foreach (\App\Enums\Relationship::options() as $value => $label)
                        <option value="{{ $value }}" @selected(old('ktp_relationship') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('ktp_relationship')" class="mt-1" />
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="kk_photo" value="Foto Kartu Keluarga" />
                    <input id="kk_photo" name="kk_photo" type="file" accept="image/*"
                           data-compress-image data-max-dimension="1600" data-target-bytes="1536000" data-quality="0.82" data-compress-status="kk_photo_status"
                           class="mt-1 block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-4 file:py-2.5 file:text-sm file:font-medium file:text-emerald-800">
                    <p id="kk_photo_status" class="mt-1 text-xs text-slate-500" aria-live="polite"></p>
                    <x-input-error :messages="$errors->get('kk_photo')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="ktp_photo" value="Foto KTP" />
                    <input id="ktp_photo" name="ktp_photo" type="file" accept="image/*"
                           data-compress-image data-max-dimension="1600" data-target-bytes="1536000" data-quality="0.82" data-compress-status="ktp_photo_status"
                           class="mt-1 block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-4 file:py-2.5 file:text-sm file:font-medium file:text-emerald-800">
                    <p id="ktp_photo_status" class="mt-1 text-xs text-slate-500" aria-live="polite"></p>
                    <x-input-error :messages="$errors->get('ktp_photo')" class="mt-1" />
                </div>
            </div>

            <p class="text-xs leading-5 text-slate-500">Syarat: usia minimal 17 tahun, atau berstatus Kepala Keluarga / Istri. Berkas disimpan aman.</p>

            <x-primary-button class="w-full justify-center">Kirim Berkas Verifikasi</x-primary-button>
        </form>
    @endif

    <form method="POST" action="{{ route('logout') }}" class="mt-6 text-center">
        @csrf
        <button class="text-sm text-slate-500 hover:underline">Keluar</button>
    </form>
</x-guest-layout>


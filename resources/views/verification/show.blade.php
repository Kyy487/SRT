<x-guest-layout>
    <div class="mb-5 border-b border-[#9f1239]/15 pb-4">
        <span class="inline-block rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
            VERIFIKASI KEPENDUDUKAN
        </span>
        <h2 class="mt-1.5 text-base font-bold text-[#4c0519]">Verifikasi Akun Warga</h2>
        <p class="mt-1 text-xs leading-relaxed text-[#4c0519]/75">
            Halo <span class="font-bold text-[#831843]">{{ $user->name }}</span>, lengkapi data berikut agar akun Anda dapat diverifikasi pengurus RT.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    @if ($pending)
        <div class="rounded-lg border border-[#D97706]/40 bg-[#D97706]/5 p-4 text-xs">
            <div class="flex items-start gap-3">
                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[#D97706]/15 font-bold text-[#D97706]">!</span>
                <div>
                    <p class="text-sm font-bold text-[#92400e]">Berkas Sedang Ditinjau Pengurus</p>
                    <p class="mt-1 leading-5 text-[#92400e]/90">
                        Anda akan dapat mengakses seluruh layanan warga secara otomatis setelah proses verifikasi disetujui.
                    </p>
                </div>
            </div>
        </div>
    @else
        @if ($rejected)
            <div class="mb-4 rounded-lg border border-[#e11d48]/40 bg-[#fecdd3]/40 p-3.5 text-xs">
                <p class="font-bold text-[#831843]">Verifikasi Sebelumnya Ditolak</p>
                @if ($latest?->admin_notes)
                    <p class="mt-1.5 rounded bg-white/80 px-2.5 py-1.5 text-[#4c0519]">
                        <span class="font-semibold text-[#831843]">Catatan Pengurus:</span> {{ $latest->admin_notes }}
                    </p>
                @endif
                <p class="mt-1.5 text-[#831843]/90">Silakan perbaiki data sesuai catatan di atas dan kirim ulang berkas.</p>
            </div>
        @endif

        <form method="POST" action="{{ route('verifikasi.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <x-input-label for="ktp_nik" value="NIK (Sesuai KTP)" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
                <x-text-input id="ktp_nik" name="ktp_nik" type="text" inputmode="numeric" maxlength="16"
                              placeholder="16 digit Nomor Induk Kependudukan"
                              class="mt-1.5 block min-h-[42px] w-full text-xs" :value="old('ktp_nik')" required />
                <x-input-error :messages="$errors->get('ktp_nik')" class="mt-1" />
            </div>

            <div class="grid gap-3.5 sm:grid-cols-2">
                <div>
                    <x-input-label for="ktp_gender" value="Jenis Kelamin" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
                    <select id="ktp_gender" name="ktp_gender"
                            class="mt-1.5 block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                        @foreach (\App\Enums\Gender::options() as $value => $label)
                            <option value="{{ $value }}" @selected(old('ktp_gender') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('ktp_gender')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="ktp_birth_date" value="Tanggal Lahir" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
                    <x-text-input id="ktp_birth_date" name="ktp_birth_date" type="date"
                                  class="mt-1.5 block min-h-[42px] w-full text-xs" :value="old('ktp_birth_date')" required />
                    <x-input-error :messages="$errors->get('ktp_birth_date')" class="mt-1" />
                </div>
            </div>

            <div>
                <x-input-label for="ktp_relationship" value="Hubungan dalam Keluarga" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
                <select id="ktp_relationship" name="ktp_relationship"
                        class="mt-1.5 block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                    @foreach (\App\Enums\Relationship::options() as $value => $label)
                        <option value="{{ $value }}" @selected(old('ktp_relationship') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('ktp_relationship')" class="mt-1" />
            </div>

            <div class="space-y-3 rounded-lg border border-dashed border-[#9f1239]/30 bg-[#fff1f2]/50 p-3.5">
                <div>
                    <x-input-label for="kk_photo" value="Foto Kartu Keluarga (KK)" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
                    <input id="kk_photo" name="kk_photo" type="file" accept="image/*"
                           data-compress-image data-max-dimension="1600" data-target-bytes="1536000" data-quality="0.82" data-compress-status="kk_photo_status"
                           class="mt-1.5 block w-full text-xs text-[#4c0519] file:mr-3 file:min-h-[36px] file:cursor-pointer file:rounded-lg file:border-0 file:bg-[#e11d48] file:px-3.5 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-[#be123c]">
                    <p id="kk_photo_status" class="mt-1 text-[11px] font-semibold text-[#e11d48]" aria-live="polite"></p>
                    <x-input-error :messages="$errors->get('kk_photo')" class="mt-1" />
                </div>

                <div class="border-t border-[#9f1239]/15 pt-3">
                    <x-input-label for="ktp_photo" value="Foto KTP" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
                    <input id="ktp_photo" name="ktp_photo" type="file" accept="image/*"
                           data-compress-image data-max-dimension="1600" data-target-bytes="1536000" data-quality="0.82" data-compress-status="ktp_photo_status"
                           class="mt-1.5 block w-full text-xs text-[#4c0519] file:mr-3 file:min-h-[36px] file:cursor-pointer file:rounded-lg file:border-0 file:bg-[#e11d48] file:px-3.5 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-[#be123c]">
                    <p id="ktp_photo_status" class="mt-1 text-[11px] font-semibold text-[#e11d48]" aria-live="polite"></p>
                    <x-input-error :messages="$errors->get('ktp_photo')" class="mt-1" />
                </div>
            </div>

            <p class="rounded bg-[#fff1f2] px-3 py-2 text-[11px] leading-5 text-[#831843]">
                Syarat verifikasi: usia minimal 17 tahun atau berstatus Kepala Keluarga / Istri. Seluruh dokumen disimpan secara aman.
            </p>

            <x-primary-button class="w-full justify-center">
                Kirim Berkas Verifikasi →
            </x-primary-button>
        </form>
    @endif

    <form method="POST" action="{{ route('logout') }}" class="mt-5 border-t border-[#9f1239]/15 pt-4 text-center">
        @csrf
        <button type="submit" class="text-xs font-semibold text-[#831843]/80 transition hover:text-[#e11d48] hover:underline">
            Keluar dari Akun
        </button>
    </form>
</x-guest-layout>
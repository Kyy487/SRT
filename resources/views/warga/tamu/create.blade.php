@extends('layouts.srt')

@section('title', 'Lapor Tamu')

@section('actions')
    <a href="{{ route('tamu.index') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-3.5 py-2 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/40">
        ← Kembali
    </a>
@endsection

@section('content')
<form method="POST" action="{{ route('tamu.store') }}" class="mx-auto max-w-3xl space-y-4">
    @csrf

    <div class="overflow-hidden rounded-lg border border-[#9f1239]/30 bg-white shadow-2xs">
        <!-- Header Form -->
        <div class="border-b border-[#9f1239]/15 bg-[#831843] px-4 py-3.5 text-white sm:px-5">
            <span class="block text-[10px] font-semibold uppercase tracking-wider text-[#fecdd3]">KEAMANAN &amp; KETERTIBAN LINGKUNGAN</span>
            <h2 class="mt-0.5 text-sm font-bold">Formulir Lapor Tamu RT {{ config('srt.rt') }} / RW {{ config('srt.rw') }}</h2>
        </div>

        <div class="space-y-4 p-4 sm:p-5">
            <!-- Identitas & Kontak Tamu -->
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="guest_name" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Nama Lengkap Tamu</label>
                    <input id="guest_name" name="guest_name" value="{{ old('guest_name') }}" maxlength="150"
                           placeholder="Sesuai identitas tamu"
                           class="mt-1.5 block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
                    <x-input-error :messages="$errors->get('guest_name')" class="mt-1" />
                </div>

                <div>
                    <label for="guest_phone" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Nomor WhatsApp</label>
                    <input id="guest_phone" name="guest_phone" value="{{ old('guest_phone') }}" maxlength="20"
                           placeholder="6281234567890"
                           class="mt-1.5 block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
                    <p class="mt-1 text-[11px] text-[#831843]/80">Diawali kode negara 628.</p>
                    <x-input-error :messages="$errors->get('guest_phone')" class="mt-1" />
                </div>
            </div>

            <!-- Jumlah Rombongan & Plat Kendaraan -->
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="guest_count" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Jumlah Tamu (Orang)</label>
                    <input id="guest_count" name="guest_count" type="number" min="1" max="20" value="{{ old('guest_count', 1) }}"
                           class="mt-1.5 block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-bold text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                    <x-input-error :messages="$errors->get('guest_count')" class="mt-1" />
                </div>

                <div>
                    <label for="vehicle_plate" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Plat Kendaraan (Opsional)</label>
                    <input id="vehicle_plate" name="vehicle_plate" value="{{ old('vehicle_plate') }}" maxlength="15"
                           placeholder="Contoh: D 1234 ABC"
                           class="mt-1.5 block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs uppercase text-[#4c0519] placeholder:normal-case placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
                    <x-input-error :messages="$errors->get('vehicle_plate')" class="mt-1" />
                </div>
            </div>

            <!-- Alamat / Asal Tamu -->
            <div>
                <label for="guest_address" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Alamat / Kota Asal Tamu</label>
                <input id="guest_address" name="guest_address" value="{{ old('guest_address') }}" maxlength="255"
                       placeholder="Alamat domisili asal tamu"
                       class="mt-1.5 block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
                <x-input-error :messages="$errors->get('guest_address')" class="mt-1" />
            </div>

            <!-- Tujuan Kunjungan -->
            <div>
                <label for="purpose" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Tujuan / Keperluan Kunjungan</label>
                <input id="purpose" name="purpose" value="{{ old('purpose') }}" maxlength="150"
                       placeholder="Contoh: Silaturahmi keluarga / menginap akhir pekan"
                       class="mt-1.5 block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
                <x-input-error :messages="$errors->get('purpose')" class="mt-1" />
            </div>

            <!-- Waktu Kunjungan & Rencana Pulang -->
            <div class="rounded-lg border border-[#9f1239]/20 bg-[#fff1f2]/40 p-3.5">
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#831843]">Jadwal Kunjungan</p>
                <div class="mt-2.5 grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="visit_at" class="block text-[11px] font-semibold text-[#831843]">Waktu Datang / Kunjungan</label>
                        <input id="visit_at" name="visit_at" type="datetime-local"
                               value="{{ old('visit_at', now()->addHour()->format('Y-m-d\TH:i')) }}"
                               class="mt-1 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                        <x-input-error :messages="$errors->get('visit_at')" class="mt-1" />
                    </div>
                    <div>
                        <label for="leave_at" class="block text-[11px] font-semibold text-[#831843]">Rencana Pulang (Opsional)</label>
                        <input id="leave_at" name="leave_at" type="datetime-local" value="{{ old('leave_at') }}"
                               class="mt-1 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                        <x-input-error :messages="$errors->get('leave_at')" class="mt-1" />
                    </div>
                </div>
            </div>

            <!-- Catatan Tambahan -->
            <div>
                <label for="notes" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Catatan Tambahan (Opsional)</label>
                <textarea id="notes" name="notes" rows="3" maxlength="1000"
                          placeholder="Informasi tambahan untuk petugas keamanan / pengurus RT..."
                          class="mt-1.5 block w-full rounded-lg border-[#9f1239]/30 bg-white text-xs leading-relaxed text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">{{ old('notes') }}</textarea>
                <x-input-error :messages="$errors->get('notes')" class="mt-1" />
            </div>
        </div>
    </div>

    <!-- Baris Tombol Aksi -->
    <div class="flex flex-col-reverse gap-2.5 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('tamu.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-[#831843] transition hover:bg-[#fecdd3]/40">
            Batal
        </a>
        <button type="submit" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-[#e11d48] px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c] sm:w-auto">
            Kirim Laporan Tamu →
        </button>
    </div>
</form>
@endsection
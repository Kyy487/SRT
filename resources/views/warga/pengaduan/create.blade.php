@extends('layouts.srt')

@section('title', 'Buat Pengaduan')

@section('actions')
    <a href="{{ route('pengaduan.index') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-3.5 py-2 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/40">
        ← Kembali
    </a>
@endsection

@section('content')
<form method="POST" action="{{ route('pengaduan.store') }}" enctype="multipart/form-data" class="mx-auto max-w-3xl space-y-4">
    @csrf

    <div class="overflow-hidden rounded-lg border border-[#9f1239]/30 bg-white shadow-2xs">
        <!-- Header Form -->
        <div class="border-b border-[#9f1239]/15 bg-[#831843] px-4 py-3.5 text-white sm:px-5">
            <span class="block text-[10px] font-semibold uppercase tracking-wider text-[#fecdd3]">LAYANAN PENGADUAN & ASPIRASI</span>
            <h2 class="mt-0.5 text-sm font-bold">Sampaikan Laporan Lingkungan RT {{ config('srt.rt') }} / RW {{ config('srt.rw') }}</h2>
        </div>

        <div class="space-y-4 p-4 sm:p-5">
            <!-- Kategori & Judul -->
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="category" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Kategori Laporan</label>
                    <select id="category" name="category"
                            class="mt-1.5 block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                        @foreach ($categories as $value => $label)
                            <option value="{{ $value }}" @selected(old('category') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('category')" class="mt-1" />
                </div>

                <div>
                    <label for="location_text" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Lokasi Kejadian</label>
                    <input id="location_text" name="location_text" value="{{ old('location_text') }}" maxlength="150"
                           placeholder="Contoh: Depan Blok C No. 5"
                           class="mt-1.5 block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
                    <x-input-error :messages="$errors->get('location_text')" class="mt-1" />
                </div>
            </div>

            <!-- Judul Laporan -->
            <div>
                <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Judul Pengaduan</label>
                <input id="title" name="title" value="{{ old('title') }}" maxlength="150"
                       placeholder="Ringkasan singkat keluhan atau saran Anda..."
                       class="mt-1.5 block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
                <x-input-error :messages="$errors->get('title')" class="mt-1" />
            </div>

            <!-- Deskripsi Lengkap -->
            <div>
                <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Deskripsi Lengkap</label>
                <textarea id="description" name="description" rows="4" maxlength="2000"
                          placeholder="Jelaskan kronologi, kondisi di lapangan, atau harapan tindak lanjut dari pengurus..."
                          class="mt-1.5 block w-full rounded-lg border-[#9f1239]/30 bg-white text-xs leading-relaxed text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">{{ old('description') }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-1" />
            </div>

            <!-- Koordinat GPS (Opsional) -->
            <div class="rounded-lg border border-[#9f1239]/20 bg-[#fff1f2]/40 p-3.5">
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#831843]">Koordinat Lokasi (Opsional)</p>
                <div class="mt-2.5 grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="latitude" class="block text-[11px] font-semibold text-[#831843]">Lintang (Latitude)</label>
                        <input id="latitude" name="latitude" type="number" step="any" min="-90" max="90" value="{{ old('latitude') }}"
                               placeholder="-6.8421"
                               class="mt-1 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
                        <x-input-error :messages="$errors->get('latitude')" class="mt-1" />
                    </div>
                    <div>
                        <label for="longitude" class="block text-[11px] font-semibold text-[#831843]">Bujur (Longitude)</label>
                        <input id="longitude" name="longitude" type="number" step="any" min="-180" max="180" value="{{ old('longitude') }}"
                               placeholder="107.4932"
                               class="mt-1 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
                        <x-input-error :messages="$errors->get('longitude')" class="mt-1" />
                    </div>
                </div>
                <p class="mt-2 text-[11px] text-[#831843]/80">Isi lintang dan bujur secara berpasangan, atau kosongkan keduanya.</p>
            </div>

            <!-- Foto Bukti Lapangan -->
            <div class="rounded-lg border border-dashed border-[#9f1239]/30 bg-[#fff1f2]/50 p-3.5">
                <label for="photo" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Foto Kondisi Lapangan (Opsional)</label>
                <input id="photo" name="photo" type="file" accept="image/jpeg,image/png"
                       data-compress-image data-max-dimension="1600" data-target-bytes="1536000" data-quality="0.82"
                       class="mt-2 block w-full text-xs text-[#4c0519] file:mr-3 file:min-h-[36px] file:cursor-pointer file:rounded-lg file:border-0 file:bg-[#e11d48] file:px-3.5 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-[#be123c]">
                <p class="mt-2 text-[11px] text-[#831843]/80">Format JPG/JPEG/PNG, maks 5 MB. Foto besar dikompresi otomatis sebelum dikirim.</p>
                <p data-upload-status class="mt-1 text-[11px] font-semibold text-[#e11d48]" aria-live="polite"></p>
                <x-input-error :messages="$errors->get('photo')" class="mt-1" />
            </div>
        </div>
    </div>

    <!-- Baris Tombol Aksi -->
    <div class="flex flex-col-reverse gap-2.5 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('pengaduan.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-[#831843] transition hover:bg-[#fecdd3]/40">
            Batal
        </a>
        <button type="submit" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-[#e11d48] px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c] sm:w-auto">
            Kirim Pengaduan →
        </button>
    </div>
</form>
@endsection
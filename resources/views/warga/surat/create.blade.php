@extends('layouts.srt')

@section('title', 'Ajukan Permohonan Surat')

@section('actions')
    <a href="{{ route('surat.index') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-3.5 py-2 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/40">
        ← Kembali
    </a>
@endsection

@section('content')
<form method="POST" action="{{ route('surat.store') }}" enctype="multipart/form-data" class="mx-auto max-w-3xl space-y-4">
    @csrf

    <div class="overflow-hidden rounded-lg border border-[#9f1239]/30 bg-white shadow-2xs">
        <!-- Header Form -->
        <div class="border-b border-[#9f1239]/15 bg-[#831843] px-4 py-3.5 text-white sm:px-5">
            <span class="block text-[10px] font-semibold uppercase tracking-wider text-[#fecdd3]">FORMULIR LAYANAN SURAT</span>
            <h2 class="mt-0.5 text-sm font-bold">Pengajuan Surat Pengantar RT {{ config('srt.rt') }} / RW {{ config('srt.rw') }}</h2>
        </div>

        <div class="space-y-4 p-4 sm:p-5">
            <!-- Jenis Surat & Anggota Keluarga -->
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="letter_type" value="Jenis Surat" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
                    <select id="letter_type" name="letter_type"
                            class="mt-1.5 block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                        @foreach ($letterTypes as $value => $label)
                            <option value="{{ $value }}" @selected(old('letter_type') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('letter_type')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="family_member_id" value="Untuk Anggota (Opsional)" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
                    <select id="family_member_id" name="family_member_id"
                            class="mt-1.5 block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                        <option value="">— Atas nama saya sendiri —</option>
                        @foreach ($members as $member)
                            <option value="{{ $member->id }}" @selected((string) old('family_member_id') === (string) $member->id)>
                                {{ $member->full_name }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('family_member_id')" class="mt-1" />
                </div>
            </div>

            <!-- Keperluan / Tujuan -->
            <div>
                <x-input-label for="purpose_description" value="Keperluan / Tujuan Pengajuan" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
                <textarea id="purpose_description" name="purpose_description" rows="3"
                          placeholder="Contoh: Pengantar pembuatan KTP baru / pengurusan administrasi bank..."
                          class="mt-1.5 block w-full rounded-lg border-[#9f1239]/30 bg-white text-xs leading-relaxed text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">{{ old('purpose_description') }}</textarea>
                <x-input-error :messages="$errors->get('purpose_description')" class="mt-1" />
            </div>

            <!-- Dokumen Pendukung -->
            <div class="rounded-lg border border-dashed border-[#9f1239]/30 bg-[#fff1f2]/50 p-3.5">
                <x-input-label for="attachment" value="Dokumen Pendukung (Foto KTP/KK/Lampiran)" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
                <input id="attachment" name="attachment" type="file" accept="image/*,.pdf"
                       data-compress-image data-max-dimension="1600" data-target-bytes="1536000" data-quality="0.82"
                       class="mt-2 block w-full text-xs text-[#4c0519] file:mr-3 file:min-h-[36px] file:cursor-pointer file:rounded-lg file:border-0 file:bg-[#e11d48] file:px-3.5 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-[#be123c]">
                <p class="mt-2 text-[11px] text-[#831843]/80">Foto akan dikompresi otomatis sebelum dikirim; file PDF tidak diubah.</p>
                <p data-upload-status class="mt-1 text-[11px] font-semibold text-[#e11d48]" aria-live="polite"></p>
                <x-input-error :messages="$errors->get('attachment')" class="mt-1" />
            </div>
        </div>
    </div>

    <!-- Baris Tombol Aksi -->
    <div class="flex flex-col-reverse gap-2.5 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('surat.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-[#831843] transition hover:bg-[#fecdd3]/40">
            Batal
        </a>
        <x-primary-button class="w-full justify-center sm:w-auto">
            Kirim Permohonan →
        </x-primary-button>
    </div>
</form>
@endsection
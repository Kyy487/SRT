@extends('layouts.srt')

@section('title', 'Ajukan Perubahan Data')

@section('actions')
    <a href="{{ route('perubahan.index') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-3.5 py-2 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/40">
        ← Kembali
    </a>
@endsection

@section('content')
<form method="POST" action="{{ route('perubahan.store') }}" enctype="multipart/form-data"
      x-data="{ type: '{{ old('change_type', 'kelahiran') }}' }" class="mx-auto max-w-3xl space-y-4">
    @csrf

    <!-- 1. JENIS PERUBAHAN & DOKUMEN PENDUKUNG -->
    <section class="overflow-hidden rounded-lg border border-[#9f1239]/30 bg-white shadow-2xs">
        <div class="border-b border-[#9f1239]/15 bg-[#831843] px-4 py-3.5 text-white sm:px-5">
            <span class="block text-[10px] font-semibold uppercase tracking-wider text-[#fecdd3]">PEMBARUAN DATA KEPENDUDUKAN</span>
            <h2 class="mt-0.5 text-sm font-bold">Pengajuan Perubahan Data Kartu Keluarga</h2>
        </div>

        <div class="space-y-4 p-4 sm:p-5">
            <div>
                <x-input-label for="change_type" value="Jenis Perubahan Data" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
                <select id="change_type" name="change_type" x-model="type"
                        class="mt-1.5 block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                    @foreach ($changeTypes as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('change_type')" class="mt-1" />
            </div>

            <div>
                <x-input-label for="description" value="Keterangan / Alasan Perubahan" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
                <textarea id="description" name="description" rows="3"
                          placeholder="Jelaskan detail perubahan data keluarga yang diajukan..."
                          class="mt-1.5 block w-full rounded-lg border-[#9f1239]/30 bg-white text-xs leading-relaxed text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">{{ old('description') }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-1" />
            </div>

            <div class="rounded-lg border border-dashed border-[#9f1239]/30 bg-[#fff1f2]/50 p-3.5">
                <x-input-label for="supporting_doc" value="Dokumen Pendukung (Akta / Surat Keterangan / KK)" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
                <input id="supporting_doc" name="supporting_doc" type="file" accept="image/*,.pdf"
                       data-compress-image data-max-dimension="1600" data-target-bytes="1536000" data-quality="0.82"
                       class="mt-2 block w-full text-xs text-[#4c0519] file:mr-3 file:min-h-[36px] file:cursor-pointer file:rounded-lg file:border-0 file:bg-[#e11d48] file:px-3.5 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-[#be123c]">
                <p class="mt-2 text-[11px] text-[#831843]/80">Foto dikompresi otomatis sebelum dikirim; file PDF tidak diubah.</p>
                <p data-upload-status class="mt-1 text-[11px] font-semibold text-[#e11d48]" aria-live="polite"></p>
                <x-input-error :messages="$errors->get('supporting_doc')" class="mt-1" />
            </div>
        </div>
    </section>

    <!-- 2A. DATA ANGGOTA BARU (KHUSUS KELAHIRAN) -->
    <section x-show="type === 'kelahiran'" x-cloak class="overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs">
        <div class="border-b border-[#9f1239]/15 bg-[#fff1f2] px-4 py-3 sm:px-5">
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#831843]">Data Anggota Baru (Kelahiran)</h3>
            <p class="mt-0.5 text-[11px] text-[#4c0519]/75">Lengkapi identitas anggota keluarga yang baru lahir untuk didaftarkan ke KK.</p>
        </div>

        <div class="grid gap-4 p-4 sm:grid-cols-2 sm:p-5">
            <div>
                <x-input-label for="member_nik" value="NIK" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
                <x-text-input id="member_nik" name="member[nik]" type="text" maxlength="16" placeholder="16 digit NIK" class="mt-1.5 block min-h-[42px] w-full text-xs" :value="old('member.nik')" />
                <x-input-error :messages="$errors->get('member.nik')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="member_full_name" value="Nama Lengkap" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
                <x-text-input id="member_full_name" name="member[full_name]" type="text" placeholder="Sesuai akta kelahiran" class="mt-1.5 block min-h-[42px] w-full text-xs" :value="old('member.full_name')" />
                <x-input-error :messages="$errors->get('member.full_name')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="member_gender" value="Jenis Kelamin" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
                <select id="member_gender" name="member[gender]"
                        class="mt-1.5 block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                    @foreach (\App\Enums\Gender::options() as $value => $label)
                        <option value="{{ $value }}" @selected(old('member.gender') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-input-label for="member_birth_date" value="Tanggal Lahir" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
                <x-text-input id="member_birth_date" name="member[birth_date]" type="date" class="mt-1.5 block min-h-[42px] w-full text-xs" :value="old('member.birth_date')" />
                <x-input-error :messages="$errors->get('member.birth_date')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="member_relationship" value="Hubungan Keluarga" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
                <select id="member_relationship" name="member[relationship]"
                        class="mt-1.5 block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                    @foreach (\App\Enums\Relationship::options() as $value => $label)
                        <option value="{{ $value }}" @selected(old('member.relationship') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-input-label for="member_occupation" value="Pekerjaan (Opsional)" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
                <x-text-input id="member_occupation" name="member[occupation]" type="text" placeholder="Contoh: Belum / Tidak Bekerja" class="mt-1.5 block min-h-[42px] w-full text-xs" :value="old('member.occupation')" />
            </div>
        </div>
    </section>

    <!-- 2B. ANGGOTA KELUARGA TERKAIT (SELAIN KELAHIRAN) -->
    <section x-show="type !== 'kelahiran'" x-cloak class="overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs">
        <div class="border-b border-[#9f1239]/15 bg-[#fff1f2] px-4 py-3 sm:px-5">
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#831843]">Anggota Keluarga Terkait</h3>
            <p class="mt-0.5 text-[11px] text-[#4c0519]/75">Pilih anggota keluarga yang mengalami perubahan status atau biodata.</p>
        </div>

        <div class="space-y-4 p-4 sm:p-5">
            <div>
                <x-input-label for="member_id" value="Pilih Anggota Keluarga" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
                <select id="member_id" name="member_id"
                        class="mt-1.5 block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                    <option value="">— Pilih anggota keluarga —</option>
                    @foreach ($members as $member)
                        <option value="{{ $member->id }}" @selected((string) old('member_id') === (string) $member->id)>
                            {{ $member->full_name }} ({{ $member->maskedNik() }})
                        </option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('member_id')" class="mt-1" />
            </div>

            <div x-show="type === 'ubah_data'" class="grid gap-4 border-t border-[#9f1239]/15 pt-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="changes_full_name" value="Nama Baru (Opsional)" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
                    <x-text-input id="changes_full_name" name="changes[full_name]" type="text" placeholder="Isi jika nama berubah" class="mt-1.5 block min-h-[42px] w-full text-xs" :value="old('changes.full_name')" />
                </div>
                <div>
                    <x-input-label for="changes_occupation" value="Pekerjaan Baru (Opsional)" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
                    <x-text-input id="changes_occupation" name="changes[occupation]" type="text" placeholder="Isi jika pekerjaan berubah" class="mt-1.5 block min-h-[42px] w-full text-xs" :value="old('changes.occupation')" />
                </div>
            </div>
        </div>
    </section>

    <!-- Baris Tombol Aksi -->
    <div class="flex flex-col-reverse gap-2.5 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('perubahan.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-[#831843] transition hover:bg-[#fecdd3]/40">
            Batal
        </a>
        <x-primary-button class="w-full justify-center sm:w-auto">
            Kirim Pengajuan →
        </x-primary-button>
    </div>
</form>
@endsection
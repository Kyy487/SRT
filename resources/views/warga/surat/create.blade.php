@extends('layouts.srt')

@section('title', 'Ajukan Permohonan Surat')

@section('content')
    <form method="POST" action="{{ route('surat.store') }}" enctype="multipart/form-data" class="max-w-3xl space-y-5">
        @csrf

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="letter_type" value="Jenis Surat" />
                    <select id="letter_type" name="letter_type"
                            class="mt-1 block w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                        @foreach ($letterTypes as $value => $label)
                            <option value="{{ $value }}" @selected(old('letter_type') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('letter_type')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="family_member_id" value="Untuk Anggota (opsional)" />
                    <select id="family_member_id" name="family_member_id"
                            class="mt-1 block w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">â€” Atas nama saya â€”</option>
                        @foreach ($members as $member)
                            <option value="{{ $member->id }}" @selected((string) old('family_member_id') === (string) $member->id)>
                                {{ $member->full_name }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('family_member_id')" class="mt-1" />
                </div>
            </div>

            <div class="mt-4">
                <x-input-label for="purpose_description" value="Keperluan / Tujuan" />
                <textarea id="purpose_description" name="purpose_description" rows="3"
                          class="mt-1 block w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">{{ old('purpose_description') }}</textarea>
                <x-input-error :messages="$errors->get('purpose_description')" class="mt-1" />
            </div>

            <div class="mt-4">
                <x-input-label for="attachment" value="Dokumen Pendukung" />
                <input id="attachment" name="attachment" type="file" accept="image/*,.pdf"
                       data-compress-image data-max-dimension="1600" data-target-bytes="1536000" data-quality="0.82"
                       class="mt-1 block w-full text-sm text-slate-600 file:mr-3 file:rounded file:border-0 file:bg-emerald-50 file:px-3 file:py-2 file:text-emerald-700">
                <p class="mt-1 text-xs text-slate-500">Foto akan disiapkan otomatis sebelum dikirim; PDF tidak diubah.</p>
                <p data-upload-status class="mt-1 text-xs text-slate-500" aria-live="polite"></p>
                <x-input-error :messages="$errors->get('attachment')" class="mt-1" />
            </div>
        </div>

        <div class="flex gap-3">
            <x-primary-button>Kirim Permohonan</x-primary-button>
            <a href="{{ route('surat.index') }}" class="rounded-md px-4 py-2 text-sm text-slate-600 hover:underline">Batal</a>
        </div>
    </form>
@endsection

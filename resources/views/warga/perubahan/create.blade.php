@extends('layouts.srt')

@section('title', 'Ajukan Perubahan Data')

@section('content')
    <form method="POST" action="{{ route('perubahan.store') }}" enctype="multipart/form-data"
          x-data="{ type: '{{ old('change_type', 'kelahiran') }}' }" class="max-w-3xl space-y-5">
        @csrf

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="change_type" value="Jenis Perubahan" />
                    <select id="change_type" name="change_type" x-model="type"
                            class="mt-1 block w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                        @foreach ($changeTypes as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="supporting_doc" value="Dokumen Pendukung" />
                    <input id="supporting_doc" name="supporting_doc" type="file" accept="image/*,.pdf"
                           data-compress-image data-max-dimension="1600" data-target-bytes="1536000" data-quality="0.82"
                           class="mt-1 block w-full text-sm text-slate-600 file:mr-3 file:rounded file:border-0 file:bg-emerald-50 file:px-3 file:py-2 file:text-emerald-700">
                    <p class="mt-1 text-xs text-slate-500">Foto akan disiapkan otomatis sebelum dikirim; PDF tidak diubah.</p>
                    <p data-upload-status class="mt-1 text-xs text-slate-500" aria-live="polite"></p>
                    <x-input-error :messages="$errors->get('supporting_doc')" class="mt-1" />
                </div>
            </div>

            <div class="mt-4">
                <x-input-label for="description" value="Keterangan" />
                <textarea id="description" name="description" rows="3"
                          class="mt-1 block w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">{{ old('description') }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-1" />
            </div>
        </div>

        <div x-show="type === 'kelahiran'" x-cloak class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <h3 class="mb-3 font-semibold text-slate-900">Data Anggota Baru (Kelahiran)</h3>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="member_nik" value="NIK" />
                    <x-text-input id="member_nik" name="member[nik]" type="text" maxlength="16" class="mt-1 block w-full" :value="old('member.nik')" />
                    <x-input-error :messages="$errors->get('member.nik')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="member_full_name" value="Nama Lengkap" />
                    <x-text-input id="member_full_name" name="member[full_name]" type="text" class="mt-1 block w-full" :value="old('member.full_name')" />
                    <x-input-error :messages="$errors->get('member.full_name')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="member_gender" value="Jenis Kelamin" />
                    <select id="member_gender" name="member[gender]"
                            class="mt-1 block w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                        @foreach (\App\Enums\Gender::options() as $value => $label)
                            <option value="{{ $value }}" @selected(old('member.gender') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="member_birth_date" value="Tanggal Lahir" />
                    <x-text-input id="member_birth_date" name="member[birth_date]" type="date" class="mt-1 block w-full" :value="old('member.birth_date')" />
                    <x-input-error :messages="$errors->get('member.birth_date')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="member_relationship" value="Hubungan" />
                    <select id="member_relationship" name="member[relationship]"
                            class="mt-1 block w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                        @foreach (\App\Enums\Relationship::options() as $value => $label)
                            <option value="{{ $value }}" @selected(old('member.relationship') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="member_occupation" value="Pekerjaan (opsional)" />
                    <x-text-input id="member_occupation" name="member[occupation]" type="text" class="mt-1 block w-full" :value="old('member.occupation')" />
                </div>
            </div>
        </div>

        <div x-show="type !== 'kelahiran'" x-cloak class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <h3 class="mb-3 font-semibold text-slate-900">Anggota Keluarga Terkait</h3>
            <div>
                <x-input-label for="member_id" value="Pilih Anggota" />
                <select id="member_id" name="member_id"
                        class="mt-1 block w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">Ã¢â‚¬â€ Pilih anggota Ã¢â‚¬â€</option>
                    @foreach ($members as $member)
                        <option value="{{ $member->id }}" @selected((string) old('member_id') === (string) $member->id)>
                            {{ $member->full_name }} ({{ $member->maskedNik() }})
                        </option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('member_id')" class="mt-1" />
            </div>

            <div x-show="type === 'ubah_data'" class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="changes_full_name" value="Nama Baru (opsional)" />
                    <x-text-input id="changes_full_name" name="changes[full_name]" type="text" class="mt-1 block w-full" :value="old('changes.full_name')" />
                </div>
                <div>
                    <x-input-label for="changes_occupation" value="Pekerjaan Baru (opsional)" />
                    <x-text-input id="changes_occupation" name="changes[occupation]" type="text" class="mt-1 block w-full" :value="old('changes.occupation')" />
                </div>
            </div>
        </div>

        <div class="flex gap-3">
            <x-primary-button>Kirim Pengajuan</x-primary-button>
            <a href="{{ route('perubahan.index') }}" class="rounded-md px-4 py-2 text-sm text-slate-600 hover:underline">Batal</a>
        </div>
    </form>
@endsection


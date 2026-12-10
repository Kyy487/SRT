@extends('layouts.srt')

@section('title', 'Buat Pengaduan')

@section('content')
    <form method="POST" action="{{ route('pengaduan.store') }}" enctype="multipart/form-data" class="max-w-2xl space-y-4 rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
        @csrf

        <div>
            <label for="category" class="block text-sm font-medium text-slate-700">Kategori</label>
            <select id="category" name="category" class="mt-1 w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                @foreach ($categories as $value => $label)
                    <option value="{{ $value }}" @selected(old('category') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="title" class="block text-sm font-medium text-slate-700">Judul</label>
            <input id="title" name="title" value="{{ old('title') }}" maxlength="150"
                   class="mt-1 w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-slate-700">Deskripsi</label>
            <textarea id="description" name="description" rows="4" maxlength="2000"
                      class="mt-1 w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">{{ old('description') }}</textarea>
        </div>

        <div>
            <label for="location_text" class="block text-sm font-medium text-slate-700">Lokasi (teks)</label>
            <input id="location_text" name="location_text" value="{{ old('location_text') }}" maxlength="150"
                   placeholder="Contoh: depan Blok C No. 5"
                   class="mt-1 w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="latitude" class="block text-sm font-medium text-slate-700">Lintang (opsional)</label>
                <input id="latitude" name="latitude" type="number" step="any" min="-90" max="90" value="{{ old('latitude') }}"
                       class="mt-1 w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
            </div>
            <div>
                <label for="longitude" class="block text-sm font-medium text-slate-700">Bujur (opsional)</label>
                <input id="longitude" name="longitude" type="number" step="any" min="-180" max="180" value="{{ old('longitude') }}"
                       class="mt-1 w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
            </div>
        </div>
        <p class="text-xs text-slate-500">Isi lintang dan bujur berpasangan, atau kosongkan keduanya.</p>

        <div>
            <label for="photo" class="block text-sm font-medium text-slate-700">Foto (opsional)</label>
            <input id="photo" name="photo" type="file" accept="image/jpeg,image/png"
                   data-compress-image data-max-dimension="1600" data-target-bytes="1536000" data-quality="0.82"
                   class="mt-1 w-full text-sm text-slate-600">
            <p class="mt-1 text-xs text-slate-500">jpg/jpeg/png, maks 5 MB. Foto besar akan disiapkan otomatis sebelum dikirim.</p>
            <p data-upload-status class="mt-1 text-xs text-slate-500" aria-live="polite"></p>
        </div>

        <div class="flex items-center gap-3">
            <button class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">Kirim Pengaduan</button>
            <a href="{{ route('pengaduan.index') }}" class="text-sm text-slate-600 hover:underline">Batal</a>
        </div>
    </form>
@endsection

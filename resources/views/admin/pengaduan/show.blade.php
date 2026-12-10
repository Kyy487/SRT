@extends('layouts.srt')

@section('title', 'Tinjau Pengaduan')

@section('content')
    <div class="max-w-3xl space-y-5">
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">{{ $pengaduan->title }}</h2>
                    <p class="text-sm text-slate-500">{{ $pengaduan->category->label() }} Â· {{ $pengaduan->created_at->translatedFormat('d F Y, H:i') }}</p>
                </div>
                <x-status :status="$pengaduan->status" />
            </div>

            <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-slate-500">Pelapor</dt>
                    <dd class="text-slate-800">{{ $pengaduan->reporter?->name ?? 'â€”' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">KK</dt>
                    <dd class="text-slate-800">{{ $pengaduan->family?->maskedNoKk() ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Lokasi</dt>
                    <dd class="text-slate-800">{{ $pengaduan->location_text ?: 'â€”' }}</dd>
                </div>
                @if ($pengaduan->hasCoordinates())
                    <div>
                        <dt class="text-slate-500">Koordinat</dt>
                        <dd class="font-mono text-slate-800">{{ $pengaduan->latitude }}, {{ $pengaduan->longitude }}</dd>
                    </div>
                @endif
                <div class="sm:col-span-2">
                    <dt class="text-slate-500">Deskripsi</dt>
                    <dd class="whitespace-pre-line text-slate-800">{{ $pengaduan->description }}</dd>
                </div>
            </dl>

            @if ($pengaduan->photo_path)
                <a href="{{ route('admin.pengaduan.photo', $pengaduan) }}" target="_blank"
                   class="mt-4 inline-flex rounded-lg border border-slate-300 px-3 py-1.5 text-sm hover:bg-slate-50">Lihat Foto</a>
            @endif
        </div>

        @if (! empty($actionOptions))
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <h3 class="font-semibold text-slate-900">Ubah Status</h3>
                <form method="POST" action="{{ route('admin.pengaduan.status', $pengaduan) }}" class="mt-3 space-y-3">
                    @csrf
                    <div>
                        <label for="status" class="block text-sm font-medium text-slate-700">Status baru</label>
                        <select id="status" name="status" class="mt-1 w-full rounded-md border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                            @foreach ($actionOptions as $value => $label)
                                <option value="{{ $value }}" @selected(old('status') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="note" class="block text-sm font-medium text-slate-700">Catatan (wajib saat menolak)</label>
                        <textarea id="note" name="note" rows="3" maxlength="1000"
                                  class="mt-1 w-full rounded-md border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('note') }}</textarea>
                    </div>
                    <button class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">Simpan Status</button>
                </form>
            </div>
        @endif

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <h3 class="font-semibold text-slate-900">Riwayat</h3>
            <ol class="mt-3 space-y-3">
                @forelse ($pengaduan->updates as $update)
                    <li class="border-l-2 border-slate-200 pl-3">
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($update->status_after)
                                <x-status :status="$update->status_after" />
                            @endif
                            <span class="text-xs text-slate-500">{{ $update->created_at->translatedFormat('d M Y, H:i') }}</span>
                            @if ($update->actor)
                                <span class="text-xs text-slate-400">oleh {{ $update->actor->name }}</span>
                            @endif
                        </div>
                        @if ($update->note)
                            <p class="mt-1 text-sm text-slate-700">{{ $update->note }}</p>
                        @endif
                    </li>
                @empty
                    <li class="text-sm text-slate-500">Belum ada riwayat.</li>
                @endforelse
            </ol>
        </div>

        <a href="{{ route('admin.pengaduan.index') }}" class="text-sm text-slate-600 hover:underline">Kembali</a>
    </div>
@endsection


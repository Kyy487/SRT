@extends('layouts.srt')

@section('title', 'Detail Pengaduan')

@section('content')
    <div class="max-w-3xl space-y-5">
        @php
            $steps = [
                ['label' => 'Terkirim', 'desc' => 'Laporan diterima sistem.'],
                ['label' => 'Diverifikasi', 'desc' => 'Pengurus meninjau laporan.'],
                ['label' => 'Diproses', 'desc' => 'Laporan sedang ditindaklanjuti.'],
                ['label' => 'Selesai', 'desc' => 'Penanganan selesai.'],
            ];
            $state = $pengaduan->status->value;
            $activeIndex = match ($state) {
                'baru' => 0,
                'diproses' => 2,
                'selesai' => 3,
                'ditolak' => 1,
                default => 0,
            };
        @endphp

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="text-sm text-slate-500">{{ $pengaduan->category->label() }} · {{ $pengaduan->created_at->translatedFormat('d F Y, H:i') }}</p>
                    <h2 class="mt-1 text-lg font-semibold text-slate-900">{{ $pengaduan->title }}</h2>
                </div>
                <x-status :status="$pengaduan->status" />
            </div>

            <div class="mt-5">
                <p class="text-sm font-medium text-slate-800">Perkembangan Laporan</p>
                <ol class="mt-3 grid gap-3 sm:grid-cols-4">
                    @foreach ($steps as $index => $step)
                        @php
                            $done = $index <= $activeIndex && $state !== 'ditolak';
                            $current = $index === $activeIndex && $state !== 'ditolak';
                            $rejected = $state === 'ditolak' && $index === 1;
                        @endphp
                        <li class="rounded-xl border px-3 py-3 {{ $rejected ? 'border-red-200 bg-red-50' : ($done ? 'border-emerald-200 bg-emerald-50' : 'border-slate-200 bg-slate-50') }}">
                            <div class="flex items-center gap-2">
                                <span class="flex h-7 w-7 items-center justify-center rounded-full text-xs font-semibold {{ $rejected ? 'bg-red-600 text-white' : ($done ? 'bg-emerald-700 text-white' : 'bg-slate-200 text-slate-600') }}">{{ $index + 1 }}</span>
                                <span class="text-sm font-medium {{ $rejected ? 'text-red-800' : ($done ? 'text-emerald-900' : 'text-slate-600') }}">{{ $step['label'] }}</span>
                            </div>
                            <p class="mt-2 text-xs leading-5 {{ $rejected ? 'text-red-700' : ($done ? 'text-emerald-800/80' : 'text-slate-500') }}">
                                {{ $rejected ? 'Laporan ditolak. Lihat catatan pengurus di bawah.' : $step['desc'] }}
                            </p>
                        </li>
                    @endforeach
                </ol>
                @if ($state === 'ditolak')
                    <p class="mt-3 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-800">Status saat ini: Ditolak. Silakan cek catatan pengurus pada riwayat.</p>
                @endif
            </div>

            <dl class="mt-5 grid gap-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-slate-500">Pelapor</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $pengaduan->reporter?->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Lokasi</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $pengaduan->location_text ?: '-' }}</dd>
                </div>
                @if ($pengaduan->hasCoordinates())
                    <div class="sm:col-span-2">
                        <dt class="text-slate-500">Koordinat</dt>
                        <dd class="mt-1 font-mono text-sm text-slate-800">{{ $pengaduan->latitude }}, {{ $pengaduan->longitude }}</dd>
                    </div>
                @endif
                <div class="sm:col-span-2">
                    <dt class="text-slate-500">Deskripsi</dt>
                    <dd class="mt-1 whitespace-pre-line leading-6 text-slate-800">{{ $pengaduan->description }}</dd>
                </div>
            </dl>

            @if ($pengaduan->photo_path)
                <div class="mt-5">
                    <p class="text-sm font-medium text-slate-800">Foto Laporan</p>
                    <div class="mt-2 overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                        <img src="{{ route('pengaduan.photo', $pengaduan) }}" alt="Foto pengaduan {{ $pengaduan->title }}" class="max-h-96 w-full object-contain" loading="lazy">
                    </div>
                    <a href="{{ route('pengaduan.photo', $pengaduan) }}" target="_blank" class="mt-3 inline-flex min-h-[44px] items-center rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Buka foto</a>
                </div>
            @endif
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="text-base font-semibold text-slate-900">Riwayat Status</h3>
            <ol class="mt-4 space-y-4">
                @forelse ($pengaduan->updates as $update)
                    <li class="border-l-2 border-slate-200 pl-4">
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
                            <p class="mt-1 text-sm leading-6 text-slate-700">{{ $update->note }}</p>
                        @endif
                    </li>
                @empty
                    <li class="text-sm text-slate-500">Belum ada riwayat.</li>
                @endforelse
            </ol>
        </div>

        <a href="{{ route('pengaduan.index') }}" class="inline-flex min-h-[44px] items-center text-sm font-medium text-slate-600 hover:text-slate-900">Kembali ke daftar pengaduan</a>
    </div>
@endsection

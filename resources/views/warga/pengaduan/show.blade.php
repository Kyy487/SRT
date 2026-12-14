@extends('layouts.srt')

@section('title', 'Detail Pengaduan')

@section('actions')
    <a href="{{ route('pengaduan.index') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-3.5 py-2 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/40">
        ← Kembali
    </a>
@endsection

@section('content')
<div class="mx-auto max-w-3xl space-y-4">
    @php
        $steps = [
            ['label' => 'Terkirim', 'desc' => 'Laporan diterima sistem.'],
            ['label' => 'Diverifikasi', 'desc' => 'Pengurus meninjau laporan.'],
            ['label' => 'Diproses', 'desc' => 'Laporan ditindaklanjuti.'],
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

    <!-- 1. KARTU DETAIL & PROGRES LAPORAN -->
    <section class="overflow-hidden rounded-lg border border-[#9f1239]/30 bg-white shadow-2xs">
        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-[#9f1239]/15 bg-[#831843] px-4 py-4 text-white sm:px-5">
            <div>
                <span class="block text-[10px] font-semibold uppercase tracking-wider text-[#fecdd3]">
                    {{ $pengaduan->category->label() }} · {{ $pengaduan->created_at->translatedFormat('d F Y, H:i') }} WIB
                </span>
                <h2 class="mt-0.5 text-base font-bold sm:text-lg">{{ $pengaduan->title }}</h2>
            </div>
            <x-status :status="$pengaduan->status" />
        </div>

        <div class="space-y-4 p-4 sm:p-5">
            <!-- Stepper Perkembangan Laporan -->
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#831843]">Perkembangan Penanganan</p>
                <ol class="mt-2.5 grid gap-2.5 sm:grid-cols-4">
                    @foreach ($steps as $index => $step)
                        @php
                            $done = $index <= $activeIndex && $state !== 'ditolak';
                            $rejected = $state === 'ditolak' && $index === 1;
                        @endphp
                        <li class="rounded-lg border p-3 {{ $rejected ? 'border-[#e11d48]/40 bg-[#fecdd3]/40' : ($done ? 'border-[#059669]/30 bg-[#059669]/5' : 'border-[#9f1239]/20 bg-[#fff1f2]/40') }}">
                            <div class="flex items-center gap-2">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg text-[11px] font-bold {{ $rejected ? 'bg-[#e11d48] text-white' : ($done ? 'bg-[#059669] text-white' : 'bg-[#fecdd3] text-[#831843]') }}">
                                    {{ $index + 1 }}
                                </span>
                                <span class="text-xs font-bold {{ $rejected ? 'text-[#831843]' : ($done ? 'text-[#059669]' : 'text-[#4c0519]/70') }}">
                                    {{ $step['label'] }}
                                </span>
                            </div>
                            <p class="mt-2 text-[11px] leading-4 {{ $rejected ? 'text-[#831843]' : ($done ? 'text-[#065f46]/85' : 'text-[#4c0519]/60') }}">
                                {{ $rejected ? 'Laporan ditolak. Cek catatan pengurus di bawah.' : $step['desc'] }}
                            </p>
                        </li>
                    @endforeach
                </ol>

                @if ($state === 'ditolak')
                    <div class="mt-3 rounded-lg border border-[#e11d48]/40 bg-[#fecdd3]/40 px-3.5 py-2.5 text-xs font-semibold text-[#831843]">
                        Status saat ini: Ditolak. Silakan periksa catatan pengurus pada riwayat status di bawah.
                    </div>
                @endif
            </div>

            <!-- Detail Informasi Pengaduan -->
            <dl class="grid gap-3 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2]/40 p-3.5 text-xs sm:grid-cols-2">
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Pelapor</dt>
                    <dd class="mt-1 font-bold text-[#4c0519]">{{ $pengaduan->reporter?->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Lokasi Kejadian</dt>
                    <dd class="mt-1 font-bold text-[#4c0519]">{{ $pengaduan->location_text ?: '-' }}</dd>
                </div>
                @if ($pengaduan->hasCoordinates())
                    <div class="border-t border-[#9f1239]/15 pt-2.5 sm:col-span-2">
                        <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Koordinat GPS</dt>
                        <dd class="mt-1 font-semibold text-[#831843]">{{ $pengaduan->latitude }}, {{ $pengaduan->longitude }}</dd>
                    </div>
                @endif
                <div class="border-t border-[#9f1239]/15 pt-2.5 sm:col-span-2">
                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Deskripsi Laporan</dt>
                    <dd class="mt-1 whitespace-pre-line leading-relaxed text-[#4c0519]">{{ $pengaduan->description }}</dd>
                </div>
            </dl>

            <!-- Lampiran Foto -->
            @if ($pengaduan->photo_path)
                <div class="border-t border-[#9f1239]/15 pt-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#831843]">Foto Kondisi Lapangan</p>
                    <div class="mt-2 overflow-hidden rounded-lg border border-[#9f1239]/25 bg-[#fff1f2]/40">
                        <img src="{{ route('pengaduan.photo', $pengaduan) }}" alt="Foto pengaduan {{ $pengaduan->title }}" class="max-h-96 w-full object-contain" loading="lazy">
                    </div>
                    <a href="{{ route('pengaduan.photo', $pengaduan) }}" target="_blank" class="mt-3 inline-flex min-h-[40px] items-center rounded-lg border border-[#9f1239]/30 bg-white px-4 py-2 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/40">
                        Buka Foto Ukuran Penuh ↗
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- 2. TIMELINE RIWAYAT STATUS -->
    <section class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs sm:p-5">
        <div class="mb-3 flex items-center justify-between border-b border-[#9f1239]/15 pb-2.5">
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#831843]">Riwayat Tindak Lanjut</h3>
            <span class="text-[11px] text-[#4c0519]/70">{{ $pengaduan->updates->count() }} Pembaruan</span>
        </div>

        <ol class="space-y-3">
            @forelse ($pengaduan->updates as $update)
                <li class="border-l-2 border-[#e11d48]/50 pl-3.5">
                    <div class="flex flex-wrap items-center gap-2">
                        @if ($update->status_after)
                            <x-status :status="$update->status_after" />
                        @endif
                        <span class="text-[11px] font-semibold text-[#831843]">{{ $update->created_at->translatedFormat('d M Y, H:i') }}</span>
                        @if ($update->actor)
                            <span class="text-[11px] text-[#4c0519]/65">· oleh {{ $update->actor->name }}</span>
                        @endif
                    </div>
                    @if ($update->note)
                        <p class="mt-1.5 rounded bg-[#fff1f2]/50 px-3 py-2 text-xs leading-relaxed text-[#4c0519]">
                            {{ $update->note }}
                        </p>
                    @endif
                </li>
            @empty
                <li class="rounded-lg border border-dashed border-[#9f1239]/25 bg-[#fff1f2]/30 px-4 py-5 text-center text-xs text-[#4c0519]/70">
                    Belum ada catatan pembaruan status dari pengurus RT.
                </li>
            @endforelse
        </ol>
    </section>
</div>
@endsection
@extends('layouts.srt')

@section('title', 'Dashboard Warga')

@section('actions')
    <a href="{{ route('surat.create') }}" class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c]">
        <span>+ Ajukan Surat</span>
    </a>
@endsection

@section('content')
<div class="space-y-4">
    <!-- 1. KARTU IDENTITAS WARGA & KK -->
    <section class="overflow-hidden rounded-lg border border-[#9f1239]/30 bg-white shadow-2xs">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#9f1239]/15 bg-[#831843] px-4 py-3.5 text-white">
            <div>
                <span class="block text-[10px] font-semibold uppercase tracking-wider text-[#fecdd3]">PORTAL WARGA RT {{ config('srt.rt') }} / RW {{ config('srt.rw') }}</span>
                <h2 class="mt-0.5 text-base font-bold tracking-tight">{{ auth()->user()->name }}</h2>
            </div>
            <a href="{{ route('keluarga.show') }}" class="inline-flex items-center gap-1 rounded bg-white/15 px-2.5 py-1 text-[11px] font-semibold text-white transition hover:bg-white/25">
                <span>KK {{ $family->maskedNoKk() }}</span>
                <span>→</span>
            </a>
        </div>

        <div class="grid grid-cols-3 divide-x divide-[#9f1239]/15 bg-[#fff1f2]/40 text-xs">
            <div class="p-3">
                <p class="text-[10px] font-semibold uppercase text-[#831843]">Kepala KK</p>
                <p class="mt-0.5 truncate font-bold text-[#4c0519]">{{ $family->head_of_family_name }}</p>
            </div>
            <div class="p-3">
                <p class="text-[10px] font-semibold uppercase text-[#831843]">Blok / Hunian</p>
                <p class="mt-0.5 truncate font-bold text-[#4c0519]">{{ $family->address_block }}</p>
            </div>
            <div class="p-3">
                <p class="text-[10px] font-semibold uppercase text-[#831843]">Anggota</p>
                <p class="mt-0.5 font-bold text-[#e11d48]">{{ $family->members->count() }} Jiwa</p>
            </div>
        </div>
    </section>

    <!-- 2. PINTASAN LAYANAN WARGA (4 Tombol Jempol) -->
    <section>
        <p class="mb-2 px-0.5 text-[11px] font-semibold uppercase tracking-wider text-[#831843]">Layanan Mandiri Warga</p>
        <div class="grid grid-cols-4 gap-2">
            <a href="{{ route('surat.create') }}" class="flex flex-col items-center justify-center gap-1.5 rounded-lg border border-[#9f1239]/25 bg-white p-3 text-center shadow-2xs transition hover:border-[#e11d48] hover:bg-[#fecdd3]/30">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#fecdd3] text-[#e11d48]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>
                </span>
                <span class="text-[11px] font-semibold text-[#4c0519]">Buat Surat</span>
            </a>

            <a href="{{ route('iuran.index') }}" class="flex flex-col items-center justify-center gap-1.5 rounded-lg border border-[#9f1239]/25 bg-white p-3 text-center shadow-2xs transition hover:border-[#e11d48] hover:bg-[#fecdd3]/30">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#fecdd3] text-[#e11d48]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 00-2.25-2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 003 12m18 0v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 9m18 0V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v3" /></svg>
                </span>
                <span class="text-[11px] font-semibold text-[#4c0519]">Iuran RT</span>
            </a>

            <a href="{{ route('tamu.index') }}" class="flex flex-col items-center justify-center gap-1.5 rounded-lg border border-[#9f1239]/25 bg-white p-3 text-center shadow-2xs transition hover:border-[#e11d48] hover:bg-[#fecdd3]/30">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#fecdd3] text-[#e11d48]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                </span>
                <span class="text-[11px] font-semibold text-[#4c0519]">Lapor Tamu</span>
            </a>

            <a href="{{ route('pengaduan.index') }}" class="flex flex-col items-center justify-center gap-1.5 rounded-lg border border-[#9f1239]/25 bg-white p-3 text-center shadow-2xs transition hover:border-[#e11d48] hover:bg-[#fecdd3]/30">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#fecdd3] text-[#e11d48]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" /></svg>
                </span>
                <span class="text-[11px] font-semibold text-[#4c0519]">Pengaduan</span>
            </a>
        </div>
    </section>

    <!-- 3. KARTU STATUS IURAN & AKTIVITAS KELUARGA -->
    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <a href="{{ route('iuran.index') }}" class="flex flex-col justify-between rounded-lg border {{ $totalOutstanding > 0 ? 'border-[#D97706]/40 bg-[#D97706]/5' : 'border-[#059669]/30 bg-[#059669]/5' }} p-4 shadow-2xs transition hover:opacity-90">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-semibold uppercase tracking-wider {{ $totalOutstanding > 0 ? 'text-[#D97706]' : 'text-[#059669]' }}">
                    {{ $totalOutstanding > 0 ? 'Tunggakan Iuran' : 'Status Iuran' }}
                </span>
                <span class="text-xs font-bold {{ $totalOutstanding > 0 ? 'text-[#D97706]' : 'text-[#059669]' }}">→</span>
            </div>
            <p class="mt-2 text-xl font-bold {{ $totalOutstanding > 0 ? 'text-[#D97706]' : 'text-[#059669]' }}">
                Rp{{ number_format($totalOutstanding, 0, ',', '.') }}
            </p>
            <p class="mt-0.5 text-[11px] text-[#4c0519]/75">
                {{ $totalOutstanding > 0 ? 'Klik untuk bayar / unggah bukti' : 'Tidak ada tunggakan bulan ini' }}
            </p>
        </a>

        <a href="{{ route('pengaduan.index') }}" class="flex flex-col justify-between rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs transition hover:border-[#e11d48]">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Pengaduan Aktif</span>
                <span class="text-xs font-bold text-[#e11d48]">→</span>
            </div>
            <p class="mt-2 text-2xl font-bold text-[#4c0519]">{{ $openComplaints }}</p>
            <p class="mt-0.5 text-[11px] text-[#4c0519]/70">Laporan sedang diproses pengurus</p>
        </a>

        <a href="{{ route('tamu.index') }}" class="flex flex-col justify-between rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs transition hover:border-[#e11d48]">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Tamu Hari Ini</span>
                <span class="text-xs font-bold text-[#e11d48]">→</span>
            </div>
            <p class="mt-2 text-2xl font-bold text-[#059669]">{{ $todayGuests }}</p>
            <p class="mt-0.5 text-[11px] text-[#4c0519]/70">Tamu tercatat berkunjung hari ini</p>
        </a>

        <a href="{{ route('surat.index') }}" class="flex flex-col justify-between rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs transition hover:border-[#e11d48]">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Total Surat</span>
                <span class="text-xs font-bold text-[#e11d48]">→</span>
            </div>
            <p class="mt-2 text-2xl font-bold text-[#4c0519]">{{ $letters->count() }}</p>
            <p class="mt-0.5 text-[11px] text-[#4c0519]/70">Riwayat permohonan surat Anda</p>
        </a>
    </div>

    <!-- 4. SURAT TERBARU & AGENDA TERDEKAT -->
    <div class="grid gap-4 lg:grid-cols-2">
        <section class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs">
            <div class="mb-3 flex items-center justify-between border-b border-[#9f1239]/15 pb-2.5">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-[#831843]">Permohonan Surat Terbaru</h2>
                <a href="{{ route('surat.index') }}" class="text-[11px] font-semibold text-[#e11d48] hover:underline">Semua →</a>
            </div>
            <div class="space-y-2">
                @forelse ($letters as $letter)
                    <a href="{{ route('surat.show', $letter) }}" class="flex min-h-[44px] items-center justify-between gap-3 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2]/40 px-3.5 py-2.5 transition hover:border-[#e11d48] hover:bg-[#fecdd3]/30">
                        <div class="min-w-0">
                            <p class="truncate text-xs font-bold text-[#4c0519]">{{ $letter->letter_type->label() }}</p>
                            <p class="mt-0.5 text-[11px] text-[#831843]/80">{{ $letter->created_at->translatedFormat('d M Y') }}</p>
                        </div>
                        <x-status :status="$letter->status" />
                    </a>
                @empty
                    <div class="rounded-lg border border-dashed border-[#9f1239]/25 bg-[#fff1f2]/30 px-4 py-5 text-center">
                        <p class="text-xs font-semibold text-[#4c0519]">Belum ada permohonan surat</p>
                        <a href="{{ route('surat.create') }}" class="mt-1.5 inline-block text-xs font-bold text-[#e11d48] hover:underline">+ Ajukan Surat Pertama →</a>
                    </div>
                @endforelse
            </div>
        </section>

        <section class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs">
            <div class="mb-3 flex items-center justify-between border-b border-[#9f1239]/15 pb-2.5">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-[#831843]">Agenda Lingkungan Terdekat</h2>
                <a href="{{ route('kalender') }}" class="text-[11px] font-semibold text-[#e11d48] hover:underline">Kalender →</a>
            </div>
            <div class="space-y-2">
                @forelse ($upcoming as $event)
                    <div class="flex items-center gap-3 rounded-lg border border-[#9f1239]/20 bg-white px-3.5 py-2.5">
                        <div class="flex h-11 w-11 shrink-0 flex-col items-center justify-center rounded-lg bg-[#fecdd3] text-center">
                            <span class="text-[9px] font-bold uppercase text-[#e11d48]">{{ $event->start_time->translatedFormat('M') }}</span>
                            <span class="text-sm font-bold leading-none text-[#4c0519]">{{ $event->start_time->format('d') }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-xs font-bold text-[#4c0519]">{{ $event->title }}</p>
                            <p class="mt-0.5 truncate text-[11px] text-[#831843]">{{ $event->start_time->format('H:i') }} WIB · {{ $event->location }}</p>
                        </div>
                    </div>
                @empty
                    <div class="rounded-lg border border-dashed border-[#9f1239]/25 bg-[#fff1f2]/30 px-4 py-5 text-center">
                        <p class="text-xs text-[#4c0519]/75">Belum ada agenda kegiatan terdekat.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    <!-- 5. PAPAN PENGUMUMAN RT -->
    <section class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs">
        <div class="mb-3 flex items-center justify-between border-b border-[#9f1239]/15 pb-2.5">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-[#831843]">Pengumuman Terbaru</h2>
            <a href="{{ route('pengumuman.index') }}" class="text-[11px] font-semibold text-[#e11d48] hover:underline">Lihat Semua →</a>
        </div>
        <div class="space-y-2.5">
            @forelse ($announcements as $announcement)
                <article class="rounded-lg border border-[#9f1239]/20 border-l-4 border-l-[#e11d48] bg-[#fff1f2]/30 px-3.5 py-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-xs font-bold text-[#4c0519] sm:text-sm">{{ $announcement->title }}</h3>
                        @if ($announcement->priority->value !== 'normal')
                            <x-status :status="$announcement->priority" />
                        @endif
                    </div>
                    <p class="mt-1 text-xs leading-5 text-[#4c0519]/80">{{ Str::limit($announcement->content, 160) }}</p>
                </article>
            @empty
                <div class="rounded-lg border border-dashed border-[#9f1239]/25 bg-[#fff1f2]/30 px-4 py-5 text-center">
                    <p class="text-xs text-[#4c0519]/75">Belum ada pengumuman dari pengurus RT.</p>
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection
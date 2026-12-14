@extends('layouts.srt')

@section('title', 'Pengumuman RT')

@section('content')
<div class="space-y-4">
    <!-- Banner Info Papan Pengumuman -->
    <div class="flex items-center justify-between rounded-lg border border-[#9f1239]/25 bg-white px-4 py-3 shadow-2xs">
        <div>
            <span class="inline-block rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
                PAPAN INFORMASI RESMI
            </span>
            <p class="mt-1 text-xs text-[#4c0519]/80">
                Informasi kegiatan, kerja bakti, dan edaran pengurus RT {{ config('srt.rt') }} / RW {{ config('srt.rw') }}.
            </p>
        </div>
        <span class="hidden shrink-0 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2] px-3 py-1.5 text-xs font-bold text-[#831843] sm:inline-block">
            {{ $announcements->total() }} Info
        </span>
    </div>

    <!-- Daftar Pengumuman -->
    <div class="space-y-3">
        @forelse ($announcements as $announcement)
            <article class="overflow-hidden rounded-lg border border-[#9f1239]/25 border-l-4 border-l-[#e11d48] bg-white p-4 shadow-2xs transition hover:border-[#e11d48]/60 sm:p-5">
                <div class="flex flex-wrap items-start justify-between gap-2 border-b border-[#9f1239]/15 pb-3">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 text-[11px] text-[#831843]/80">
                            <svg class="h-3.5 w-3.5 text-[#e11d48]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ $announcement->published_at?->translatedFormat('d F Y, H:i') ?? 'Baru diterbitkan' }}</span>
                        </div>
                        <h2 class="text-base font-bold leading-snug text-[#4c0519]">{{ $announcement->title }}</h2>
                    </div>
                    <x-status :status="$announcement->priority" />
                </div>

                <div class="mt-3 text-xs leading-6 whitespace-pre-line text-[#4c0519]/90 sm:text-sm">
                    {{ $announcement->content }}
                </div>
            </article>
        @empty
            <!-- Empty State Terstruktur -->
            <div class="flex flex-col items-center justify-center rounded-lg border border-dashed border-[#9f1239]/30 bg-white px-4 py-10 text-center">
                <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-[#fecdd3] text-[#e11d48]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 110-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 01-1.44-4.282m3.102.069a18.03 18.03 0 01-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 018.835 2.535M10.34 6.66a23.847 23.847 0 008.835-2.535m0 0A23.74 23.74 0 0018.795 3m.38 1.125a23.91 23.91 0 011.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 001.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 010 3.46" />
                    </svg>
                </div>
                <p class="mt-3 text-sm font-bold text-[#4c0519]">Belum Ada Pengumuman</p>
                <p class="mt-1 max-w-xs text-xs text-[#4c0519]/70">Saat ini belum ada edaran atau informasi terbaru dari pengurus RT.</p>
            </div>
        @endforelse
    </div>

    @if ($announcements->hasPages())
        <div class="pt-2">{{ $announcements->links() }}</div>
    @endif
</div>
@endsection
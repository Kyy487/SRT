@extends('layouts.srt')

@section('title', 'Kalender Kegiatan')

@section('content')
<div class="space-y-4">
    <!-- Banner Info Kalender -->
    <div class="flex items-center justify-between rounded-lg border border-[#9f1239]/25 bg-white px-4 py-3 shadow-2xs">
        <div>
            <span class="inline-block rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
                AGENDA LINGKUNGAN
            </span>
            <p class="mt-1 text-xs text-[#4c0519]/80">
                Jadwal kegiatan warga, rapat RT, posyandu, dan kerja bakti RT {{ config('srt.rt') }} / RW {{ config('srt.rw') }}.
            </p>
        </div>
        <span class="hidden shrink-0 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2] px-3 py-1.5 text-xs font-bold text-[#831843] sm:inline-block">
            {{ $events->total() }} Agenda
        </span>
    </div>

    <!-- Grid Kartu Agenda -->
    <div class="grid gap-3 sm:grid-cols-2">
        @forelse ($events as $event)
            <article class="flex gap-3.5 rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs transition hover:border-[#e11d48]/60">
                <!-- Blok Tanggal Visual -->
                <div class="flex h-16 w-14 shrink-0 flex-col items-center justify-center rounded-lg border border-[#e11d48]/30 bg-[#fff1f2] text-center">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#e11d48]">
                        {{ $event->start_time->translatedFormat('M') }}
                    </span>
                    <span class="text-xl font-bold leading-tight text-[#4c0519]">
                        {{ $event->start_time->format('d') }}
                    </span>
                    <span class="text-[10px] text-[#831843]/75">
                        {{ $event->start_time->format('Y') }}
                    </span>
                </div>

                <!-- Detail Kegiatan -->
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center justify-between gap-1.5">
                        <span class="inline-block rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
                            {{ $event->category->label() }}
                        </span>
                    </div>

                    <h2 class="mt-1.5 text-sm font-bold leading-snug text-[#4c0519]">
                        {{ $event->title }}
                    </h2>

                    <div class="mt-2 space-y-1 text-xs text-[#831843]">
                        <p class="flex items-center gap-1.5">
                            <svg class="h-3.5 w-3.5 shrink-0 text-[#e11d48]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ $event->start_time->format('H:i') }} – {{ $event->end_time->format('H:i') }} WIB</span>
                        </p>
                        <p class="flex items-center gap-1.5">
                            <svg class="h-3.5 w-3.5 shrink-0 text-[#e11d48]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                            </svg>
                            <span class="truncate">{{ $event->location }}</span>
                        </p>
                    </div>

                    @if ($event->description)
                        <p class="mt-2.5 border-t border-[#9f1239]/15 pt-2 text-xs leading-5 text-[#4c0519]/80">
                            {{ $event->description }}
                        </p>
                    @endif
                </div>
            </article>
        @empty
            <!-- Empty State Terstruktur -->
            <div class="col-span-full flex flex-col items-center justify-center rounded-lg border border-dashed border-[#9f1239]/30 bg-white px-4 py-10 text-center">
                <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-[#fecdd3] text-[#e11d48]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                    </svg>
                </div>
                <p class="mt-3 text-sm font-bold text-[#4c0519]">Belum Ada Agenda Kegiatan</p>
                <p class="mt-1 max-w-xs text-xs text-[#4c0519]/70">Jadwal kegiatan RT akan ditampilkan di sini apabila pengurus telah menjadwalkannya.</p>
            </div>
        @endforelse
    </div>

    @if ($events->hasPages())
        <div class="pt-2">{{ $events->links() }}</div>
    @endif
</div>
@endsection
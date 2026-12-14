@extends('layouts.srt')

@section('title', 'Lapor Tamu')

@section('actions')
    <a href="{{ route('tamu.create') }}" class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c]">
        <span>+ Lapor Tamu</span>
    </a>
@endsection

@section('content')
<div class="space-y-4">
    <!-- Banner Info Lapor Tamu -->
    <div class="flex items-center justify-between rounded-lg border border-[#9f1239]/25 bg-white px-4 py-3 shadow-2xs">
        <div>
            <span class="inline-block rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
                KEAMANAN &amp; KETERTIBAN LINGKUNGAN
            </span>
            <p class="mt-1 text-xs text-[#4c0519]/80">
                Catat dan laporkan tamu yang berkunjung atau menginap di kediaman Anda untuk menjaga ketertiban RT.
            </p>
        </div>
        <span class="hidden shrink-0 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2] px-3 py-1.5 text-xs font-bold text-[#831843] sm:inline-block">
            {{ $reports->total() }} Laporan
        </span>
    </div>

    <!-- TAMPILAN MOBILE: Kartu Interaktif Ramah Jempol -->
    <div class="space-y-2.5 md:hidden">
        @forelse ($reports as $report)
            <a href="{{ route('tamu.show', $report) }}" class="block rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs transition hover:border-[#e11d48] hover:bg-[#fff1f2]/40">
                <div class="flex items-start justify-between gap-2 border-b border-[#9f1239]/15 pb-2.5">
                    <div class="min-w-0">
                        <span class="text-[11px] font-semibold text-[#831843]">
                            {{ $report->visit_at->translatedFormat('d M Y, H:i') }} WIB
                        </span>
                        <h2 class="mt-0.5 truncate text-sm font-bold text-[#4c0519]">{{ $report->guest_name }}</h2>
                        <p class="text-[11px] text-[#4c0519]/70">{{ $report->guest_phone }}</p>
                    </div>
                    <x-status :status="$report->status" />
                </div>

                <div class="mt-2.5 flex items-center justify-between gap-2 text-xs">
                    <div class="min-w-0">
                        <span class="inline-block rounded bg-[#fecdd3]/70 px-2 py-0.5 text-[10px] font-bold text-[#831843]">
                            {{ $report->guest_count }} Orang
                        </span>
                        <p class="mt-1 truncate text-[#4c0519]/85">{{ $report->purpose }}</p>
                    </div>
                    <span class="shrink-0 font-bold text-[#e11d48]">Detail →</span>
                </div>
            </a>
        @empty
            <div class="flex flex-col items-center justify-center rounded-lg border border-dashed border-[#9f1239]/30 bg-white px-4 py-10 text-center">
                <p class="text-sm font-bold text-[#4c0519]">Belum Ada Laporan Tamu</p>
                <p class="mt-1 max-w-xs text-xs text-[#4c0519]/70">Laporkan tamu yang berkunjung atau menginap di rumah Anda.</p>
                <a href="{{ route('tamu.create') }}" class="mt-4 inline-flex min-h-[40px] items-center justify-center rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white hover:bg-[#be123c]">
                    + Lapor Tamu Baru
                </a>
            </div>
        @endforelse
    </div>

    <!-- TAMPILAN DESKTOP: Tabel Terstruktur -->
    <div class="hidden overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs md:block">
        <table class="min-w-full divide-y divide-[#9f1239]/15 text-xs">
            <thead class="bg-[#fff1f2] text-left text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                <tr>
                    <th class="px-4 py-3">Waktu Kunjungan</th>
                    <th class="px-4 py-3">Identitas Tamu</th>
                    <th class="px-4 py-3">Jumlah</th>
                    <th class="px-4 py-3">Tujuan</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#9f1239]/10">
                @forelse ($reports as $report)
                    <tr class="transition hover:bg-[#fff1f2]/50">
                        <td class="px-4 py-3 text-[#4c0519]/80">{{ $report->visit_at->translatedFormat('d M Y, H:i') }}</td>
                        <td class="px-4 py-3">
                            <p class="font-bold text-[#4c0519]">{{ $report->guest_name }}</p>
                            <p class="text-[11px] text-[#831843]/80">{{ $report->guest_phone }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-block rounded bg-[#fecdd3]/70 px-2 py-0.5 text-[10px] font-bold text-[#831843]">
                                {{ $report->guest_count }} Orang
                            </span>
                        </td>
                        <td class="px-4 py-3 text-[#4c0519]/85">{{ $report->purpose }}</td>
                        <td class="px-4 py-3"><x-status :status="$report->status" /></td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('tamu.show', $report) }}" class="inline-flex items-center rounded-lg border border-[#9f1239]/25 bg-[#fff1f2] px-3 py-1.5 text-xs font-semibold text-[#e11d48] transition hover:bg-[#fecdd3]/60">
                                Detail →
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-xs text-[#4c0519]/70">
                            Belum ada laporan tamu. <a href="{{ route('tamu.create') }}" class="font-bold text-[#e11d48] hover:underline">Lapor tamu baru →</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($reports->hasPages())
        <div class="pt-2">{{ $reports->links() }}</div>
    @endif
</div>
@endsection
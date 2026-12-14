@extends('layouts.srt')

@section('title', 'Laporan Tamu')

@section('actions')
    <a href="{{ route('admin.tamu.export', request()->only('status', 'date', 'q')) }}"
       class="inline-flex min-h-[40px] items-center justify-center rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c]">
        Ekspor CSV
    </a>
@endsection

@section('content')
<div class="space-y-4">
    <!-- 1. BANNER BUKU TAMU & KEAMANAN LINGKUNGAN -->
    <div class="flex items-center justify-between rounded-lg border border-[#9f1239]/25 bg-white px-4 py-3 shadow-2xs">
        <div>
            <span class="inline-block rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
                BUKU TAMU &amp; KEAMANAN LINGKUNGAN
            </span>
            <p class="mt-1 text-xs text-[#4c0519]/80">
                Pantau laporan tamu menginap atau kunjungan luar wilayah yang dilaporkan oleh warga RT.
            </p>
        </div>
        <span class="hidden shrink-0 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2] px-3 py-1.5 text-xs font-bold text-[#831843] sm:inline-block">
            {{ $reports->total() }} Laporan
        </span>
    </div>

    <!-- 2. BAR FILTER LAPORAN TAMU -->
    <form method="GET" action="{{ route('admin.tamu.index') }}" class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs">
        <div class="grid items-end gap-3 sm:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-3">
                <label for="status" class="block text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Status Laporan</label>
                <select id="status" name="status" class="mt-1.5 block h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                    <option value="">Semua Status</option>
                    @foreach ($statusOptions as $value => $label)
                        <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-3">
                <label for="date" class="block text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Tanggal Kunjungan</label>
                <input id="date" name="date" type="date" value="{{ $date }}"
                       class="mt-1.5 block h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
            </div>

            <div class="lg:col-span-3">
                <label for="q" class="block text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Cari Tamu / KK</label>
                <input id="q" name="q" value="{{ $q }}" placeholder="Nama, telepon, No. KK..."
                       class="mt-1.5 block h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
            </div>

            <div class="flex items-center gap-2 lg:col-span-3">
                <button type="submit" class="inline-flex h-[40px] flex-1 items-center justify-center rounded-lg bg-[#831843] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#9f1239]">
                    Filter
                </button>
                @if ($status || $date || $q)
                    <a href="{{ route('admin.tamu.index') }}" class="inline-flex h-[40px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-3 py-2 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/40">
                        Reset
                    </a>
                @endif
            </div>
        </div>
    </form>

    <!-- 3. TAMPILAN MOBILE: KARTU LAPORAN TAMU -->
    <div class="space-y-2.5 md:hidden">
        @forelse ($reports as $report)
            <article class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs">
                <div class="flex items-start justify-between gap-2 border-b border-[#9f1239]/15 pb-2.5">
                    <div class="min-w-0">
                        <span class="text-[11px] font-semibold text-[#831843]">
                            {{ $report->visit_at->translatedFormat('d M Y, H:i') }}
                        </span>
                        <h3 class="mt-0.5 truncate text-sm font-bold text-[#4c0519]">{{ $report->guest_name }}</h3>
                        <p class="mt-0.5 text-[11px] text-[#4c0519]/75">
                            Telp: <span class="font-semibold">{{ $report->guest_phone }}</span> · {{ $report->guest_count }} orang
                        </p>
                    </div>
                    <x-status :status="$report->status" />
                </div>

                <div class="mt-2.5 space-y-1 text-xs">
                    <p class="text-[#4c0519]/85"><span class="font-semibold text-[#831843]">Tujuan:</span> {{ $report->purpose }}</p>
                    <p class="text-[#4c0519]/85"><span class="font-semibold text-[#831843]">Tuan Rumah KK:</span> {{ $report->family?->maskedNoKk() ?? '—' }}</p>
                </div>

                <div class="mt-3">
                    <a href="{{ route('admin.tamu.show', $report) }}"
                       class="inline-flex min-h-[38px] w-full items-center justify-center rounded-lg border border-[#9f1239]/30 bg-[#fff1f2] px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-[#e11d48] transition hover:bg-[#fecdd3]/60">
                        Tinjau Laporan →
                    </a>
                </div>
            </article>
        @empty
            <div class="rounded-lg border border-dashed border-[#9f1239]/30 bg-white px-4 py-10 text-center">
                <p class="text-sm font-bold text-[#4c0519]">Tidak Ada Laporan Tamu</p>
                <p class="mt-1 text-xs text-[#4c0519]/70">Belum ada kunjungan tamu yang dilaporkan atau tidak cocok dengan filter.</p>
            </div>
        @endforelse
    </div>

    <!-- 4. TAMPILAN DESKTOP: TABEL LAPORAN TAMU -->
    <div class="hidden overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs md:block">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#9f1239]/15 text-xs">
                <thead class="bg-[#fff1f2] text-left text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                    <tr>
                        <th class="px-4 py-3">Waktu Kunjungan</th>
                        <th class="px-4 py-3">Identitas Tamu</th>
                        <th class="px-4 py-3 text-center">Jumlah</th>
                        <th class="px-4 py-3">Tujuan</th>
                        <th class="px-4 py-3">No. KK</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#9f1239]/10">
                    @forelse ($reports as $report)
                        <tr class="transition hover:bg-[#fff1f2]/50">
                            <td class="whitespace-nowrap px-4 py-3 font-semibold text-[#4c0519]/85">{{ $report->visit_at->translatedFormat('d M Y, H:i') }}</td>
                            <td class="px-4 py-3">
                                <p class="font-bold text-[#4c0519]">{{ $report->guest_name }}</p>
                                <p class="mt-0.5 text-[11px] text-[#831843]/80">{{ $report->guest_phone }}</p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-center font-bold text-[#4c0519]">{{ $report->guest_count }} orang</td>
                            <td class="px-4 py-3 text-[#4c0519]/85">{{ $report->purpose }}</td>
                            <td class="whitespace-nowrap px-4 py-3 font-semibold text-[#831843]">{{ $report->family?->maskedNoKk() ?? '—' }}</td>
                            <td class="px-4 py-3"><x-status :status="$report->status" /></td>
                            <td class="whitespace-nowrap px-4 py-3 text-right">
                                <a href="{{ route('admin.tamu.show', $report) }}"
                                   class="inline-flex items-center rounded-lg border border-[#9f1239]/25 bg-[#fff1f2] px-3 py-1.5 text-xs font-semibold text-[#e11d48] transition hover:bg-[#fecdd3]/60">
                                    Tinjau →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-xs text-[#4c0519]/70">
                                Tidak ada laporan tamu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($reports->hasPages())
        <div class="pt-1">{{ $reports->links() }}</div>
    @endif
</div>
@endsection
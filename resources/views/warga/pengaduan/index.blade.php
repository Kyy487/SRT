@extends('layouts.srt')

@section('title', 'Pengaduan Warga')

@section('actions')
    <a href="{{ route('pengaduan.create') }}" class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c]">
        <span>+ Buat Pengaduan</span>
    </a>
@endsection

@section('content')
<div class="space-y-4">
    <!-- Banner Info Pengaduan -->
    <div class="flex items-center justify-between rounded-lg border border-[#9f1239]/25 bg-white px-4 py-3 shadow-2xs">
        <div>
            <span class="inline-block rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
                LAYANAN PENGADUAN &amp; ASPIRASI
            </span>
            <p class="mt-1 text-xs text-[#4c0519]/80">
                Laporkan kendala fasilitas, kebersihan, atau keamanan lingkungan agar ditindaklanjuti pengurus RT.
            </p>
        </div>
        <span class="hidden shrink-0 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2] px-3 py-1.5 text-xs font-bold text-[#831843] sm:inline-block">
            {{ $complaints->total() }} Laporan
        </span>
    </div>

    <!-- TAMPILAN DESKTOP: Tabel Terstruktur -->
    <div class="hidden overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs md:block">
        <table class="min-w-full divide-y divide-[#9f1239]/15 text-xs">
            <thead class="bg-[#fff1f2] text-left text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Judul Pengaduan</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#9f1239]/10">
                @forelse ($complaints as $complaint)
                    <tr class="transition hover:bg-[#fff1f2]/50">
                        <td class="px-4 py-3 text-[#4c0519]/80">{{ $complaint->created_at->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-block rounded bg-[#fecdd3]/70 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
                                {{ $complaint->category->label() }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-bold text-[#4c0519]">{{ $complaint->title }}</td>
                        <td class="px-4 py-3"><x-status :status="$complaint->status" /></td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('pengaduan.show', $complaint) }}" class="inline-flex items-center rounded-lg border border-[#9f1239]/25 bg-[#fff1f2] px-3 py-1.5 text-xs font-semibold text-[#e11d48] transition hover:bg-[#fecdd3]/60">
                                Detail →
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-xs text-[#4c0519]/70">
                            Belum ada pengaduan warga. <a href="{{ route('pengaduan.create') }}" class="font-bold text-[#e11d48] hover:underline">Buat pengaduan pertama →</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- TAMPILAN MOBILE: Kartu Interaktif Ramah Jempol -->
    <div class="space-y-2.5 md:hidden">
        @forelse ($complaints as $complaint)
            <a href="{{ route('pengaduan.show', $complaint) }}" class="block rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs transition hover:border-[#e11d48] hover:bg-[#fff1f2]/40">
                <div class="flex items-start justify-between gap-2 border-b border-[#9f1239]/15 pb-2.5">
                    <div class="min-w-0">
                        <span class="inline-block rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
                            {{ $complaint->category->label() }}
                        </span>
                        <h2 class="mt-1.5 text-sm font-bold leading-snug text-[#4c0519]">{{ $complaint->title }}</h2>
                    </div>
                    <x-status :status="$complaint->status" />
                </div>

                <p class="mt-2.5 text-xs leading-5 text-[#4c0519]/80">
                    {{ \Illuminate\Support\Str::limit($complaint->description, 110) }}
                </p>

                <div class="mt-3 flex items-center justify-between border-t border-[#9f1239]/10 pt-2 text-xs">
                    <span class="text-[11px] text-[#831843]/80">{{ $complaint->created_at->translatedFormat('d M Y') }}</span>
                    <span class="font-bold text-[#e11d48]">Lihat Detail →</span>
                </div>
            </a>
        @empty
            <div class="flex flex-col items-center justify-center rounded-lg border border-dashed border-[#9f1239]/30 bg-white px-4 py-10 text-center">
                <p class="text-sm font-bold text-[#4c0519]">Belum Ada Pengaduan</p>
                <p class="mt-1 max-w-xs text-xs text-[#4c0519]/70">Jika ada kendala fasilitas atau keamanan di lingkungan, silakan buat laporan baru.</p>
                <a href="{{ route('pengaduan.create') }}" class="mt-4 inline-flex min-h-[40px] items-center justify-center rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white hover:bg-[#be123c]">
                    + Buat Pengaduan
                </a>
            </div>
        @endforelse
    </div>

    @if ($complaints->hasPages())
        <div class="pt-2">{{ $complaints->links() }}</div>
    @endif
</div>
@endsection
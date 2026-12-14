@extends('layouts.srt')

@section('title', 'Permohonan Surat')

@section('actions')
    <a href="{{ route('surat.create') }}" class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c]">
        <span>+ Ajukan Surat</span>
    </a>
@endsection

@section('content')
<div class="space-y-4">
    <!-- Banner Info Layanan Surat -->
    <div class="flex items-center justify-between rounded-lg border border-[#9f1239]/25 bg-white px-4 py-3 shadow-2xs">
        <div>
            <span class="inline-block rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
                RIWAYAT ADMINISTRASI SURAT
            </span>
            <p class="mt-1 text-xs text-[#4c0519]/80">
                Pantau status verifikasi dan unduh PDF surat pengantar yang telah disahkan pengurus RT.
            </p>
        </div>
        <span class="hidden shrink-0 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2] px-3 py-1.5 text-xs font-bold text-[#831843] sm:inline-block">
            {{ $letters->total() }} Surat
        </span>
    </div>

    <!-- TAMPILAN MOBILE: Kartu Interaktif Ramah Jempol -->
    <div class="space-y-2.5 md:hidden">
        @forelse ($letters as $letter)
            <a href="{{ route('surat.show', $letter) }}" class="block rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs transition hover:border-[#e11d48] hover:bg-[#fff1f2]/40">
                <div class="flex items-start justify-between gap-2 border-b border-[#9f1239]/15 pb-2.5">
                    <div>
                        <span class="text-[11px] text-[#831843]/80">{{ $letter->created_at->translatedFormat('d M Y') }}</span>
                        <h2 class="mt-0.5 text-sm font-bold text-[#4c0519]">{{ $letter->letter_type->label() }}</h2>
                    </div>
                    <x-status :status="$letter->status" />
                </div>

                <div class="mt-2.5 flex items-center justify-between text-xs">
                    <div>
                        <span class="text-[10px] uppercase text-[#4c0519]/60">Nomor Surat: </span>
                        <span class="font-semibold text-[#831843]">{{ $letter->letter_number ?? 'Menunggu Pengesahan' }}</span>
                    </div>
                    <span class="font-bold text-[#e11d48]">Detail →</span>
                </div>
            </a>
        @empty
            <div class="flex flex-col items-center justify-center rounded-lg border border-dashed border-[#9f1239]/30 bg-white px-4 py-10 text-center">
                <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-[#fecdd3] text-[#e11d48]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                    </svg>
                </div>
                <p class="mt-3 text-sm font-bold text-[#4c0519]">Belum Ada Permohonan Surat</p>
                <p class="mt-1 max-w-xs text-xs text-[#4c0519]/70">Ajukan surat pengantar RT secara online kapan saja tanpa perlu antre.</p>
                <a href="{{ route('surat.create') }}" class="mt-4 inline-flex min-h-[40px] items-center justify-center rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white hover:bg-[#be123c]">
                    + Ajukan Surat Sekarang
                </a>
            </div>
        @endforelse
    </div>

    <!-- TAMPILAN DESKTOP: Tabel Terstruktur -->
    <div class="hidden overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs md:block">
        <table class="min-w-full divide-y divide-[#9f1239]/15 text-xs">
            <thead class="bg-[#fff1f2] text-left text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Jenis Surat</th>
                    <th class="px-4 py-3">Nomor Surat</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#9f1239]/10">
                @forelse ($letters as $letter)
                    <tr class="transition hover:bg-[#fff1f2]/50">
                        <td class="px-4 py-3 text-[#4c0519]/80">{{ $letter->created_at->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3 font-bold text-[#4c0519]">{{ $letter->letter_type->label() }}</td>
                        <td class="px-4 py-3 text-[#831843]">{{ $letter->letter_number ?? '—' }}</td>
                        <td class="px-4 py-3"><x-status :status="$letter->status" /></td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('surat.show', $letter) }}" class="inline-flex items-center rounded-lg border border-[#9f1239]/25 bg-[#fff1f2] px-3 py-1.5 text-xs font-semibold text-[#e11d48] transition hover:bg-[#fecdd3]/60">
                                Detail →
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-xs text-[#4c0519]/70">
                            Belum ada permohonan surat. <a href="{{ route('surat.create') }}" class="font-bold text-[#e11d48] hover:underline">Ajukan surat pertama →</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($letters->hasPages())
        <div class="pt-2">{{ $letters->links() }}</div>
    @endif
</div>
@endsection
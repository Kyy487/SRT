@extends('layouts.srt')

@section('title', 'Perubahan Data Keluarga')

@section('actions')
    <a href="{{ route('perubahan.create') }}" class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c]">
        <span>+ Ajukan Perubahan</span>
    </a>
@endsection

@section('content')
<div class="space-y-4">
    <!-- Banner Info Perubahan Data -->
    <div class="flex items-center justify-between rounded-lg border border-[#9f1239]/25 bg-white px-4 py-3 shadow-2xs">
        <div>
            <span class="inline-block rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
                RIWAYAT PEMBARUAN DATA KK
            </span>
            <p class="mt-1 text-xs text-[#4c0519]/80">
                Pantau status pengajuan penambahan anggota baru, pindah domisili, atau perbaikan biodata keluarga.
            </p>
        </div>
        <span class="hidden shrink-0 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2] px-3 py-1.5 text-xs font-bold text-[#831843] sm:inline-block">
            {{ $requests->total() }} Pengajuan
        </span>
    </div>

    <!-- TAMPILAN MOBILE: Kartu Daftar Terstruktur -->
    <div class="space-y-2.5 md:hidden">
        @forelse ($requests as $item)
            <article class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs">
                <div class="flex items-start justify-between gap-2 border-b border-[#9f1239]/15 pb-2.5">
                    <div>
                        <span class="text-[11px] text-[#831843]/80">{{ $item->created_at->translatedFormat('d M Y') }}</span>
                        <h2 class="mt-0.5 text-sm font-bold text-[#4c0519]">{{ $item->change_type->label() }}</h2>
                    </div>
                    <x-status :status="$item->status" />
                </div>

                <div class="mt-2.5 space-y-2 text-xs">
                    <div>
                        <span class="block text-[10px] font-semibold uppercase text-[#831843]">Keterangan:</span>
                        <p class="mt-0.5 leading-5 text-[#4c0519]/85">{{ Str::limit($item->payload['description'] ?? '-', 120) }}</p>
                    </div>

                    @if ($item->admin_notes)
                        <div class="rounded border border-[#9f1239]/15 bg-[#fff1f2]/60 px-2.5 py-2">
                            <span class="block text-[10px] font-semibold uppercase text-[#831843]">Catatan Pengurus:</span>
                            <p class="mt-0.5 text-[#4c0519]">{{ $item->admin_notes }}</p>
                        </div>
                    @endif
                </div>
            </article>
        @empty
            <div class="flex flex-col items-center justify-center rounded-lg border border-dashed border-[#9f1239]/30 bg-white px-4 py-10 text-center">
                <p class="text-sm font-bold text-[#4c0519]">Belum Ada Pengajuan Perubahan</p>
                <p class="mt-1 max-w-xs text-xs text-[#4c0519]/70">Ajukan pembaruan data jika ada anggota keluarga baru atau perubahan biodata KK.</p>
                <a href="{{ route('perubahan.create') }}" class="mt-4 inline-flex min-h-[40px] items-center justify-center rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white hover:bg-[#be123c]">
                    + Ajukan Perubahan Data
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
                    <th class="px-4 py-3">Jenis Perubahan</th>
                    <th class="px-4 py-3">Keterangan</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Catatan Pengurus</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#9f1239]/10">
                @forelse ($requests as $item)
                    <tr class="transition hover:bg-[#fff1f2]/50">
                        <td class="px-4 py-3 text-[#4c0519]/80">{{ $item->created_at->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3 font-bold text-[#4c0519]">{{ $item->change_type->label() }}</td>
                        <td class="px-4 py-3 text-[#4c0519]/85">{{ Str::limit($item->payload['description'] ?? '-', 80) }}</td>
                        <td class="px-4 py-3"><x-status :status="$item->status" /></td>
                        <td class="px-4 py-3 text-[#4c0519]/80">{{ $item->admin_notes ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-xs text-[#4c0519]/70">
                            Belum ada pengajuan perubahan data. <a href="{{ route('perubahan.create') }}" class="font-bold text-[#e11d48] hover:underline">Ajukan perubahan data →</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($requests->hasPages())
        <div class="pt-2">{{ $requests->links() }}</div>
    @endif
</div>
@endsection
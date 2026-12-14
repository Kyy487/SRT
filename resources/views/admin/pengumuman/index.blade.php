@extends('layouts.srt')

@section('title', 'Pengumuman')

@section('actions')
    <a href="{{ route('admin.pengumuman.create') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c]">
        + Buat Pengumuman
    </a>
@endsection

@section('content')
<div class="space-y-4">
    <!-- Banner Info Pengumuman -->
    <div class="flex items-center justify-between rounded-lg border border-[#9f1239]/25 bg-white px-4 py-3 shadow-2xs">
        <div>
            <span class="inline-block rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
                PAPAN INFORMASI &amp; PENGUMUMAN RT
            </span>
            <p class="mt-1 text-xs text-[#4c0519]/80">
                Kelola siaran informasi resmi, imbauan keamanan, dan pengumuman penting untuk seluruh warga RT.
            </p>
        </div>
        <span class="hidden shrink-0 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2] px-3 py-1.5 text-xs font-bold text-[#831843] sm:inline-block">
            {{ $announcements->total() }} Pengumuman
        </span>
    </div>

    <!-- TAMPILAN MOBILE: Kartu Pengumuman -->
    <div class="space-y-2.5 md:hidden">
        @forelse ($announcements as $announcement)
            <article class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs">
                <div class="flex items-start justify-between gap-2 border-b border-[#9f1239]/15 pb-2.5">
                    <div class="min-w-0">
                        <span class="text-[11px] font-semibold text-[#831843]/85">
                            @if ($announcement->published_at)
                                Dipublikasikan {{ $announcement->published_at->translatedFormat('d M Y, H:i') }}
                            @else
                                <span class="rounded bg-[#fecdd3]/80 px-1.5 py-0.5 text-[10px] font-bold uppercase text-[#831843]">Draft</span>
                            @endif
                        </span>
                        <h3 class="mt-1 text-sm font-bold text-[#4c0519]">{{ $announcement->title }}</h3>
                    </div>
                    <x-status :status="$announcement->priority" />
                </div>

                <div class="mt-3 flex items-center gap-2">
                    <a href="{{ route('admin.pengumuman.edit', $announcement) }}" class="inline-flex min-h-[38px] flex-1 items-center justify-center rounded-lg border border-[#9f1239]/30 bg-[#fff1f2] px-3 py-1.5 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/60">
                        Ubah
                    </a>
                    <form method="POST" action="{{ route('admin.pengumuman.destroy', $announcement) }}"
                          onsubmit="return confirm('Hapus pengumuman ini?')" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex min-h-[38px] w-full items-center justify-center rounded-lg border border-[#e11d48]/30 bg-white px-3 py-1.5 text-xs font-semibold text-[#e11d48] transition hover:bg-[#fecdd3]/40">
                            Hapus
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <div class="rounded-lg border border-dashed border-[#9f1239]/30 bg-white px-4 py-10 text-center">
                <p class="text-sm font-bold text-[#4c0519]">Belum Ada Pengumuman</p>
                <p class="mt-1 text-xs text-[#4c0519]/70">Klik tombol + Buat Pengumuman di atas untuk menerbitkan informasi baru.</p>
            </div>
        @endforelse
    </div>

    <!-- TAMPILAN DESKTOP: Tabel Pengumuman -->
    <div class="hidden overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs md:block">
        <table class="min-w-full divide-y divide-[#9f1239]/15 text-xs">
            <thead class="bg-[#fff1f2] text-left text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                <tr>
                    <th class="px-4 py-3">Judul Pengumuman</th>
                    <th class="px-4 py-3">Prioritas</th>
                    <th class="px-4 py-3">Waktu Publikasi</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#9f1239]/10">
                @forelse ($announcements as $announcement)
                    <tr class="transition hover:bg-[#fff1f2]/50">
                        <td class="px-4 py-3 font-bold text-[#4c0519]">{{ $announcement->title }}</td>
                        <td class="px-4 py-3"><x-status :status="$announcement->priority" /></td>
                        <td class="whitespace-nowrap px-4 py-3 text-[#4c0519]/85">
                            @if ($announcement->published_at)
                                {{ $announcement->published_at->translatedFormat('d M Y, H:i') }}
                            @else
                                <span class="inline-block rounded bg-[#fecdd3]/80 px-2 py-0.5 text-[10px] font-bold uppercase text-[#831843]">Draft</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <div class="inline-flex items-center justify-end gap-2">
                                <a href="{{ route('admin.pengumuman.edit', $announcement) }}" class="inline-flex items-center rounded-lg border border-[#9f1239]/25 bg-[#fff1f2] px-3 py-1.5 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/60">
                                    Ubah
                                </a>
                                <form method="POST" action="{{ route('admin.pengumuman.destroy', $announcement) }}"
                                      onsubmit="return confirm('Hapus pengumuman ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center rounded-lg border border-[#e11d48]/30 bg-white px-3 py-1.5 text-xs font-semibold text-[#e11d48] transition hover:bg-[#fecdd3]/40">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-xs text-[#4c0519]/70">
                            Belum ada pengumuman yang diterbitkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($announcements->hasPages())
        <div class="pt-1">{{ $announcements->links() }}</div>
    @endif
</div>
@endsection
@extends('layouts.srt')

@section('title', 'Kalender Kegiatan')

@section('actions')
    <a href="{{ route('admin.kalender.create') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c]">
        + Buat Agenda
    </a>
@endsection

@section('content')
<div class="space-y-4">
    <!-- Banner Info Kalender -->
    <div class="flex items-center justify-between rounded-lg border border-[#9f1239]/25 bg-white px-4 py-3 shadow-2xs">
        <div>
            <span class="inline-block rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
                JADWAL &amp; KEGIATAN WILAYAH
            </span>
            <p class="mt-1 text-xs text-[#4c0519]/80">
                Kelola jadwal kerja bakti, rapat RT, posyandu, dan agenda kegiatan warga lainnya.
            </p>
        </div>
        <span class="hidden shrink-0 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2] px-3 py-1.5 text-xs font-bold text-[#831843] sm:inline-block">
            {{ $events->total() }} Agenda
        </span>
    </div>

    <!-- TAMPILAN MOBILE: Kartu Agenda -->
    <div class="space-y-2.5 md:hidden">
        @forelse ($events as $event)
            <article class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs">
                <div class="flex items-start justify-between gap-2 border-b border-[#9f1239]/15 pb-2.5">
                    <div>
                        <span class="inline-block rounded bg-[#fecdd3]/80 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#831843]">
                            {{ $event->category->label() }}
                        </span>
                        <h3 class="mt-1.5 text-sm font-bold text-[#4c0519]">{{ $event->title }}</h3>
                    </div>
                </div>

                <div class="mt-2.5 space-y-1 text-xs text-[#4c0519]/85">
                    <p><span class="font-semibold text-[#831843]">Waktu:</span> {{ $event->start_time->translatedFormat('d M Y, H:i') }}</p>
                    <p><span class="font-semibold text-[#831843]">Lokasi:</span> {{ $event->location }}</p>
                </div>

                <div class="mt-3 flex items-center gap-2 border-t border-[#9f1239]/15 pt-3">
                    <a href="{{ route('admin.kalender.edit', $event) }}" class="inline-flex min-h-[38px] flex-1 items-center justify-center rounded-lg border border-[#9f1239]/30 bg-[#fff1f2] px-3 py-1.5 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/60">
                        Ubah
                    </a>
                    <form method="POST" action="{{ route('admin.kalender.destroy', $event) }}"
                          onsubmit="return confirm('Hapus agenda ini?')" class="flex-1">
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
                <p class="text-sm font-bold text-[#4c0519]">Belum Ada Agenda Kegiatan</p>
                <p class="mt-1 text-xs text-[#4c0519]/70">Klik tombol + Buat Agenda di atas untuk menambahkan jadwal baru.</p>
            </div>
        @endforelse
    </div>

    <!-- TAMPILAN DESKTOP: Tabel Agenda -->
    <div class="hidden overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs md:block">
        <table class="min-w-full divide-y divide-[#9f1239]/15 text-xs">
            <thead class="bg-[#fff1f2] text-left text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                <tr>
                    <th class="px-4 py-3">Agenda Kegiatan</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Waktu Pelaksanaan</th>
                    <th class="px-4 py-3">Lokasi</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#9f1239]/10">
                @forelse ($events as $event)
                    <tr class="transition hover:bg-[#fff1f2]/50">
                        <td class="px-4 py-3 font-bold text-[#4c0519]">{{ $event->title }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-block rounded bg-[#fecdd3]/80 px-2 py-0.5 text-[10px] font-bold text-[#831843]">
                                {{ $event->category->label() }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-[#4c0519]/85">{{ $event->start_time->translatedFormat('d M Y, H:i') }}</td>
                        <td class="px-4 py-3 text-[#4c0519]/85">{{ $event->location }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <div class="inline-flex items-center justify-end gap-2">
                                <a href="{{ route('admin.kalender.edit', $event) }}" class="inline-flex items-center rounded-lg border border-[#9f1239]/25 bg-[#fff1f2] px-3 py-1.5 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/60">
                                    Ubah
                                </a>
                                <form method="POST" action="{{ route('admin.kalender.destroy', $event) }}"
                                      onsubmit="return confirm('Hapus agenda ini?')">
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
                        <td colspan="5" class="px-4 py-8 text-center text-xs text-[#4c0519]/70">
                            Belum ada agenda kegiatan yang dijadwalkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($events->hasPages())
        <div class="pt-1">{{ $events->links() }}</div>
    @endif
</div>
@endsection
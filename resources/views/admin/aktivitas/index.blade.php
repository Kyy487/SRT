@extends('layouts.srt')

@section('title', 'Log Aktivitas')

@section('content')
<div class="space-y-4">
    <!-- Banner Audit Sistem -->
    <div class="flex items-center justify-between rounded-lg border border-[#9f1239]/25 bg-white px-4 py-3 shadow-2xs">
        <div>
            <span class="inline-block rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
                AUDIT &amp; REKAM JEJAK SISTEM
            </span>
            <p class="mt-1 text-xs text-[#4c0519]/80">
                Pantau seluruh riwayat aktivitas pengguna, perubahan data kependudukan, dan tindakan pengurus RT.
            </p>
        </div>
        <span class="hidden shrink-0 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2] px-3 py-1.5 text-xs font-bold text-[#831843] sm:inline-block">
            {{ $logs->total() }} Log Tercatat
        </span>
    </div>

    <!-- Bar Filter -->
    <form method="GET" action="{{ route('admin.aktivitas.index') }}" class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs">
        <div class="grid gap-3 sm:grid-cols-12 sm:items-end">
            <div class="sm:col-span-4">
                <label for="action" class="block text-[11px] font-semibold uppercase tracking-wider text-[#831843]">Jenis Aksi</label>
                <select id="action" name="action" class="mt-1 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                    <option value="">Semua Aksi</option>
                    @foreach ($actions as $option)
                        <option value="{{ $option }}" @selected($action === $option)>{{ $option }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-5">
                <label for="q" class="block text-[11px] font-semibold uppercase tracking-wider text-[#831843]">Cari Deskripsi</label>
                <input id="q" name="q" value="{{ $q }}" placeholder="Ketik kata kunci aktivitas..."
                       class="mt-1 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
            </div>

            <div class="flex items-center gap-2 sm:col-span-3">
                <button type="submit" class="inline-flex min-h-[40px] flex-1 items-center justify-center rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c]">
                    Filter
                </button>
                @if ($action || $q)
                    <a href="{{ route('admin.aktivitas.index') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-3 py-2 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/40">
                        Reset
                    </a>
                @endif
            </div>
        </div>
    </form>

    <!-- TAMPILAN MOBILE: Kartu Log Audit -->
    <div class="space-y-2.5 md:hidden">
        @forelse ($logs as $log)
            <article class="rounded-lg border border-[#9f1239]/25 bg-white p-3.5 shadow-2xs">
                <div class="flex items-start justify-between gap-2 border-b border-[#9f1239]/15 pb-2">
                    <div>
                        <span class="text-[11px] font-semibold text-[#831843]">
                            {{ $log->created_at?->translatedFormat('d M Y, H:i') }}
                        </span>
                        <p class="mt-0.5 text-xs font-bold text-[#4c0519]">{{ $log->actor?->name ?? 'Sistem' }}</p>
                    </div>
                    <span class="rounded bg-[#fecdd3]/80 px-2 py-0.5 text-[10px] font-bold text-[#831843]">
                        {{ $log->action }}
                    </span>
                </div>

                <p class="mt-2 text-xs leading-relaxed text-[#4c0519]/90">{{ $log->description }}</p>

                <div class="mt-2 flex items-center justify-between border-t border-[#9f1239]/10 pt-2 text-[10px] text-[#831843]/75">
                    <span>IP Address:</span>
                    <span class="font-semibold">{{ $log->ip_address ?? '—' }}</span>
                </div>
            </article>
        @empty
            <div class="rounded-lg border border-dashed border-[#9f1239]/30 bg-white px-4 py-10 text-center">
                <p class="text-sm font-bold text-[#4c0519]">Belum Ada Log Aktivitas</p>
                <p class="mt-1 text-xs text-[#4c0519]/70">Tidak ditemukan riwayat aktivitas yang sesuai dengan filter saat ini.</p>
            </div>
        @endforelse
    </div>

    <!-- TAMPILAN DESKTOP: Tabel Audit -->
    <div class="hidden overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs md:block">
        <table class="min-w-full divide-y divide-[#9f1239]/15 text-xs">
            <thead class="bg-[#fff1f2] text-left text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                <tr>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Aktor</th>
                    <th class="px-4 py-3">Aksi</th>
                    <th class="px-4 py-3">Deskripsi</th>
                    <th class="px-4 py-3 text-right">IP Address</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#9f1239]/10">
                @forelse ($logs as $log)
                    <tr class="transition hover:bg-[#fff1f2]/50">
                        <td class="whitespace-nowrap px-4 py-3 text-[#4c0519]/80">{{ $log->created_at?->translatedFormat('d M Y, H:i') }}</td>
                        <td class="whitespace-nowrap px-4 py-3 font-bold text-[#4c0519]">{{ $log->actor?->name ?? 'Sistem' }}</td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <span class="inline-block rounded bg-[#fecdd3]/80 px-2 py-0.5 text-[10px] font-bold text-[#831843]">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-[#4c0519]/90">{{ $log->description }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right font-semibold text-[#831843]/80">{{ $log->ip_address ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-xs text-[#4c0519]/70">
                            Belum ada aktivitas yang tercatat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($logs->hasPages())
        <div class="pt-2">{{ $logs->links() }}</div>
    @endif
</div>
@endsection
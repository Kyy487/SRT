@extends('layouts.srt')

@section('title', 'Pengaduan Warga')

@section('content')
<div class="space-y-4">
    <!-- 1. BANNER PENGADUAN WARGA -->
    <div class="flex items-center justify-between rounded-lg border border-[#9f1239]/25 bg-white px-4 py-3 shadow-2xs">
        <div>
            <span class="inline-block rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
                ASPIRASI &amp; PENGADUAN WARGA
            </span>
            <p class="mt-1 text-xs text-[#4c0519]/80">
                Tinjau, tindak lanjuti, dan perbarui status laporan permasalahan lingkungan dari warga RT.
            </p>
        </div>
        <span class="hidden shrink-0 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2] px-3 py-1.5 text-xs font-bold text-[#831843] sm:inline-block">
            {{ $complaints->total() }} Laporan
        </span>
    </div>

    <!-- 2. BAR FILTER PENGADUAN -->
    <form method="GET" action="{{ route('admin.pengaduan.index') }}" class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs">
        <div class="grid gap-3 sm:grid-cols-12 sm:items-end">
            <div class="sm:col-span-4">
                <label for="status" class="block text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Status Laporan</label>
                <select id="status" name="status" class="mt-1 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                    <option value="">Semua Status</option>
                    @foreach ($statusOptions as $value => $label)
                        <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-5">
                <label for="category" class="block text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Kategori Pengaduan</label>
                <select id="category" name="category" class="mt-1 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                    <option value="">Semua Kategori</option>
                    @foreach ($categoryOptions as $value => $label)
                        <option value="{{ $value }}" @selected($category === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2 sm:col-span-3">
                <button type="submit" class="inline-flex min-h-[40px] flex-1 items-center justify-center rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c]">
                    Filter
                </button>
                @if ($status || $category)
                    <a href="{{ route('admin.pengaduan.index') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-3 py-2 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/40">
                        Reset
                    </a>
                @endif
            </div>
        </div>
    </form>

    <!-- 3. DAFTAR KARTU PENGADUAN -->
    <div class="space-y-3">
        @forelse ($complaints as $item)
            <article class="overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs transition hover:border-[#e11d48]">
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-[#9f1239]/15 bg-[#fff1f2]/50 px-4 py-3 sm:px-5">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#831843]">
                                {{ $item->category->label() }}
                            </span>
                            <span class="text-[11px] font-semibold text-[#831843]/85">
                                {{ $item->created_at->translatedFormat('d M Y, H:i') }}
                            </span>
                        </div>
                        <h3 class="mt-1.5 text-sm font-bold text-[#4c0519]">{{ $item->title }}</h3>
                        <p class="mt-0.5 text-[11px] text-[#831843]/80">
                            Pelapor: <span class="font-semibold text-[#4c0519]">{{ $item->reporter?->name }}</span> · KK {{ $item->family?->maskedNoKk() }}
                        </p>
                    </div>
                    <x-status :status="$item->status" />
                </div>

                <div class="p-4 sm:px-5">
                    <p class="text-xs leading-relaxed text-[#4c0519]/85">{{ Str::limit($item->description, 200) }}</p>

                    <div class="mt-3.5 flex justify-end border-t border-[#9f1239]/10 pt-3">
                        <a href="{{ route('admin.pengaduan.show', $item) }}"
                           class="inline-flex min-h-[38px] w-full items-center justify-center rounded-lg border border-[#9f1239]/30 bg-[#fff1f2] px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-[#e11d48] transition hover:bg-[#fecdd3]/60 sm:w-auto">
                            Tinjau Pengaduan →
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-lg border border-dashed border-[#9f1239]/30 bg-white px-4 py-10 text-center">
                <p class="text-sm font-bold text-[#4c0519]">Tidak Ada Pengaduan Warga</p>
                <p class="mt-1 text-xs text-[#4c0519]/70">Belum ada laporan masuk atau tidak ditemukan laporan yang sesuai filter.</p>
            </div>
        @endforelse
    </div>

    @if ($complaints->hasPages())
        <div class="pt-1">{{ $complaints->links() }}</div>
    @endif
</div>
@endsection
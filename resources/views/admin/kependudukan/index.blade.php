@extends('layouts.srt')

@section('title', 'Data Kependudukan')

@section('actions')
    <a href="{{ route('admin.kependudukan.export', request()->only(['q', 'occupancy', 'category'])) }}"
       class="inline-flex min-h-[40px] items-center justify-center rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c]">
        Ekspor CSV
    </a>
@endsection

@section('content')
<div class="space-y-4">
    <!-- 1. BANNER RINGKASAN KEPENDUDUKAN -->
    <div class="flex items-center justify-between rounded-lg border border-[#9f1239]/25 bg-white px-4 py-3 shadow-2xs">
        <div>
            <span class="inline-block rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
                DATABASE KARTU KELUARGA (KK)
            </span>
            <p class="mt-1 text-xs text-[#4c0519]/80">
                Pantau rekapitulasi kepala keluarga, status hunian, jumlah anggota jiwa, dan penerima bantuan sosial.
            </p>
        </div>
        <span class="hidden shrink-0 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2] px-3 py-1.5 text-xs font-bold text-[#831843] sm:inline-block">
            {{ $families->total() }} KK Terdaftar
        </span>
    </div>

    <!-- 2. BAR FILTER KEPENDUDUKAN -->
    <form method="GET" class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4 lg:items-end">
            <div>
                <label for="q" class="block text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Cari KK / Kepala / Blok</label>
                <input id="q" name="q" value="{{ request('q') }}" placeholder="Ketik nama, No. KK, atau blok..."
                       class="mt-1 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
            </div>

            <div>
                <label for="occupancy" class="block text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Status Hunian</label>
                <select id="occupancy" name="occupancy" class="mt-1 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                    <option value="">Semua Status Huni</option>
                    @foreach ($occupancyOptions as $value => $label)
                        <option value="{{ $value }}" @selected(request('occupancy') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="category" class="block text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Kategori Khusus</label>
                <select id="category" name="category" class="mt-1 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                    <option value="">Semua Kategori</option>
                    <option value="balita" @selected(request('category') === 'balita')>Ada Balita</option>
                    <option value="lansia" @selected(request('category') === 'lansia')>Ada Lansia</option>
                    <option value="bansos" @selected(request('category') === 'bansos')>Penerima Bansos</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="inline-flex min-h-[40px] flex-1 items-center justify-center rounded-lg bg-[#831843] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#9f1239]">
                    Terapkan
                </button>
                @if (request()->hasAny(['q', 'occupancy', 'category']) && (request('q') || request('occupancy') || request('category')))
                    <a href="{{ route('admin.kependudukan.index') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-3 py-2 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/40">
                        Reset
                    </a>
                @endif
            </div>
        </div>
    </form>

    <!-- 3. TAMPILAN MOBILE: KARTU KEPENDUDUKAN -->
    <div class="space-y-2.5 md:hidden">
        @forelse ($families as $family)
            <article class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs">
                <div class="flex items-start justify-between gap-2 border-b border-[#9f1239]/15 pb-2.5">
                    <div class="min-w-0">
                        <span class="text-[11px] font-bold text-[#831843]">{{ $family->maskedNoKk() }}</span>
                        <h3 class="mt-0.5 truncate text-sm font-bold text-[#4c0519]">{{ $family->head_of_family_name }}</h3>
                        <p class="mt-0.5 text-[11px] text-[#4c0519]/75">Blok / Alamat: <span class="font-semibold">{{ $family->address_block }}</span></p>
                    </div>
                    <span class="shrink-0 rounded bg-[#fecdd3]/80 px-2 py-0.5 text-[10px] font-bold text-[#831843]">
                        {{ $family->occupancy_status->label() }}
                    </span>
                </div>

                <div class="mt-2.5 grid grid-cols-3 gap-2 text-xs">
                    <div>
                        <span class="block text-[10px] uppercase text-[#831843]/75">Anggota</span>
                        <span class="font-bold text-[#4c0519]">{{ $family->members_count }} Jiwa</span>
                    </div>
                    <div>
                        <span class="block text-[10px] uppercase text-[#831843]/75">Akun Aktif</span>
                        <span class="font-bold text-[#4c0519]">{{ $family->users_count }} Akun</span>
                    </div>
                    <div class="text-right">
                        <span class="block text-[10px] uppercase text-[#831843]/75">Bansos</span>
                        @if ($family->is_bansos_recipient)
                            <span class="inline-block rounded bg-[#059669]/15 px-2 py-0.5 text-[10px] font-bold text-[#059669]">Ya</span>
                        @else
                            <span class="inline-block rounded bg-[#fff1f2] px-2 py-0.5 text-[10px] font-semibold text-[#831843]/70">Tidak</span>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-lg border border-dashed border-[#9f1239]/30 bg-white px-4 py-10 text-center">
                <p class="text-sm font-bold text-[#4c0519]">Tidak Ada KK yang Cocok</p>
                <p class="mt-1 text-xs text-[#4c0519]/70">Ubah atau hapus filter pencarian untuk melihat data kependudukan lainnya.</p>
            </div>
        @endforelse
    </div>

    <!-- 4. TAMPILAN DESKTOP: TABEL KEPENDUDUKAN -->
    <div class="hidden overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs md:block">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#9f1239]/15 text-xs">
                <thead class="bg-[#fff1f2] text-left text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                    <tr>
                        <th class="px-4 py-3">No. KK</th>
                        <th class="px-4 py-3">Kepala Keluarga</th>
                        <th class="px-4 py-3">Blok / Alamat</th>
                        <th class="px-4 py-3">Status Huni</th>
                        <th class="px-4 py-3 text-center">Anggota</th>
                        <th class="px-4 py-3 text-center">Akun</th>
                        <th class="px-4 py-3 text-center">Bansos</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#9f1239]/10">
                    @forelse ($families as $family)
                        <tr class="transition hover:bg-[#fff1f2]/50">
                            <td class="whitespace-nowrap px-4 py-3 font-semibold text-[#831843]">{{ $family->maskedNoKk() }}</td>
                            <td class="px-4 py-3 font-bold text-[#4c0519]">{{ $family->head_of_family_name }}</td>
                            <td class="px-4 py-3 text-[#4c0519]/85">{{ $family->address_block }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-block rounded bg-[#fecdd3]/80 px-2 py-0.5 text-[10px] font-bold text-[#831843]">
                                    {{ $family->occupancy_status->label() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center font-bold text-[#4c0519]">{{ $family->members_count }}</td>
                            <td class="px-4 py-3 text-center font-semibold text-[#4c0519]/85">{{ $family->users_count }}</td>
                            <td class="px-4 py-3 text-center">
                                @if ($family->is_bansos_recipient)
                                    <span class="inline-block rounded bg-[#059669]/15 px-2.5 py-0.5 text-[10px] font-bold text-[#059669]">Ya</span>
                                @else
                                    <span class="inline-block rounded bg-[#fff1f2] px-2.5 py-0.5 text-[10px] font-semibold text-[#831843]/70">Tidak</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center">
                                <p class="text-xs font-bold text-[#4c0519]">Tidak ada KK yang cocok.</p>
                                <p class="mt-1 text-[11px] text-[#4c0519]/70">Ubah atau hapus filter untuk melihat data lain.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($families->hasPages())
        <div class="pt-1">{{ $families->links() }}</div>
    @endif
</div>
@endsection
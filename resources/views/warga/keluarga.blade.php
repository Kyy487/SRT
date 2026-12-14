@extends('layouts.srt')

@section('title', 'Data Keluarga')

@section('actions')
    <a href="{{ route('perubahan.create') }}" class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c]">
        <span>+ Ajukan Perubahan</span>
    </a>
@endsection

@section('content')
<div class="space-y-4">
    <!-- 1. KARTU IDENTITAS KARTU KELUARGA (KK) -->
    <section class="overflow-hidden rounded-lg border border-[#9f1239]/30 bg-white shadow-2xs">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#9f1239]/15 bg-[#831843] px-4 py-3 text-white">
            <div>
                <span class="block text-[10px] font-semibold uppercase tracking-wider text-[#fecdd3]">KARTU KELUARGA TERDAFTAR</span>
                <p class="mt-0.5 text-sm font-bold tracking-wider">{{ $family->maskedNoKk() }}</p>
            </div>
            <span class="rounded bg-white/15 px-2.5 py-1 text-[11px] font-semibold text-white">
                {{ $family->occupancy_status->label() }}
            </span>
        </div>

        <div class="grid grid-cols-1 divide-y divide-[#9f1239]/15 sm:grid-cols-3 sm:divide-x sm:divide-y-0">
            <div class="p-3.5 sm:p-4">
                <p class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Kepala Keluarga</p>
                <p class="mt-1 text-sm font-bold text-[#4c0519]">{{ $family->head_of_family_name }}</p>
            </div>
            <div class="p-3.5 sm:p-4">
                <p class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Blok / Alamat Rumah</p>
                <p class="mt-1 text-sm font-bold text-[#4c0519]">{{ $family->address_block }}</p>
            </div>
            <div class="p-3.5 sm:p-4">
                <p class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Jumlah Anggota</p>
                <p class="mt-1 text-sm font-bold text-[#e11d48]">{{ $members->count() }} Jiwa</p>
            </div>
        </div>
    </section>

    <!-- 2. DAFTAR ANGGOTA KELUARGA -->
    <section>
        <div class="mb-2 flex items-center justify-between px-0.5">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-[#831843]">Daftar Anggota Keluarga</h2>
            <span class="text-[11px] text-[#4c0519]/70">Total {{ $members->count() }} orang</span>
        </div>

        <!-- TAMPILAN MOBILE: Kartu Anggota Ramah Jempol -->
        <div class="space-y-2.5 md:hidden">
            @forelse ($members as $member)
                <div class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs {{ $member->is_alive ? '' : 'opacity-65' }}">
                    <div class="flex items-start justify-between gap-2 border-b border-[#9f1239]/15 pb-2.5">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded bg-[#fecdd3] text-[11px] font-bold text-[#831843]">
                                    {{ $member->gender->value }}
                                </span>
                                <h3 class="text-sm font-bold text-[#4c0519]">{{ $member->full_name }}</h3>
                            </div>
                            <p class="mt-1 text-xs text-[#831843]">{{ $member->relationship->label() }}</p>
                        </div>
                        <x-status :status="$member->is_alive ? 'approved' : 'rejected'" />
                    </div>

                    <dl class="mt-2.5 grid grid-cols-2 gap-2 text-xs">
                        <div>
                            <dt class="text-[10px] uppercase text-[#4c0519]/60">NIK</dt>
                            <dd class="font-semibold text-[#4c0519]">{{ $member->maskedNik() }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] uppercase text-[#4c0519]/60">Usia &amp; Kategori</dt>
                            <dd class="font-semibold text-[#4c0519]">
                                {{ $member->age() }} th · <span class="text-[#831843]">{{ $ageCategory->label($ageCategory->of($member->birth_date)) }}</span>
                            </dd>
                        </div>
                    </dl>
                </div>
            @empty
                <div class="rounded-lg border border-dashed border-[#9f1239]/30 bg-white px-4 py-8 text-center">
                    <p class="text-sm font-bold text-[#4c0519]">Data Anggota Belum Tersedia</p>
                    <p class="mt-1 text-xs text-[#4c0519]/70">Silakan ajukan penambahan anggota keluarga melalui tombol di atas.</p>
                </div>
            @endforelse
        </div>

        <!-- TAMPILAN DESKTOP: Tabel Terstruktur -->
        <div class="hidden overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs md:block">
            <table class="min-w-full divide-y divide-[#9f1239]/15 text-xs">
                <thead class="bg-[#fff1f2] text-left text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                    <tr>
                        <th class="px-4 py-3">Nama Lengkap</th>
                        <th class="px-4 py-3">NIK</th>
                        <th class="px-4 py-3">Hubungan</th>
                        <th class="px-4 py-3">L/P</th>
                        <th class="px-4 py-3">Usia</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#9f1239]/10">
                    @forelse ($members as $member)
                        <tr class="transition hover:bg-[#fff1f2]/50 {{ $member->is_alive ? 'text-[#4c0519]' : 'text-[#4c0519]/50' }}">
                            <td class="px-4 py-3 font-bold text-[#4c0519]">{{ $member->full_name }}</td>
                            <td class="px-4 py-3 text-[#831843]">{{ $member->maskedNik() }}</td>
                            <td class="px-4 py-3">{{ $member->relationship->label() }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex h-5 w-5 items-center justify-center rounded bg-[#fecdd3]/70 text-[10px] font-bold text-[#831843]">
                                    {{ $member->gender->value }}
                                </span>
                            </td>
                            <td class="px-4 py-3 font-semibold">{{ $member->age() }} th</td>
                            <td class="px-4 py-3 text-[#831843]">{{ $ageCategory->label($ageCategory->of($member->birth_date)) }}</td>
                            <td class="px-4 py-3">
                                <x-status :status="$member->is_alive ? 'approved' : 'rejected'" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-xs text-[#4c0519]/70">Data anggota keluarga belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
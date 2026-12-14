@extends('layouts.srt')

@section('title', 'Analitik RT')

@section('content')
@php
    $population = $data['population'];
    $letters = $data['letters'];
    $dues = $data['dues'];
    $complaints = $data['complaints'];
    $guests = $data['guests'];
    $ageMax = max(1, collect($population['age'])->max('count'));
    $occupancyMax = max(1, collect($population['occupancy'])->max('count'));
@endphp

<div class="space-y-4">
    <!-- 1. BANNER PERIODE & FILTER -->
    <section class="overflow-hidden rounded-lg border border-[#9f1239]/30 bg-white shadow-2xs">
        <div class="flex flex-col gap-4 bg-[#831843] px-4 py-4 text-white sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div>
                <span class="inline-block rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#831843]">
                    RINGKASAN ANALITIK WILAYAH
                </span>
                <h2 class="mt-1 text-base font-bold sm:text-lg">{{ $data['period_label'] }}</h2>
                <p class="mt-0.5 text-xs text-[#fecdd3]">
                    Rentang Data: {{ $data['start']->translatedFormat('d M Y') }} – {{ $data['end']->translatedFormat('d M Y') }}
                </p>
            </div>

            <form method="GET" action="{{ route('admin.analitik.index') }}" class="flex flex-wrap items-end gap-2">
                <div>
                    <label for="period" class="block text-[10px] font-semibold uppercase tracking-wider text-[#fecdd3]">Pilih Periode</label>
                    <select id="period" name="period" class="mt-1 block min-h-[40px] rounded-lg border-0 bg-white text-xs font-semibold text-[#4c0519] focus:ring-2 focus:ring-[#fecdd3]">
                        @foreach ($periodOptions as $value => $label)
                            <option value="{{ $value }}" @selected($period === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="inline-flex min-h-[40px] items-center justify-center rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c]">
                    Tampilkan
                </button>
            </form>
        </div>
    </section>

    <!-- 2. KPI UTAMA (4 KARTU) -->
    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs">
            <span class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Keluarga (KK)</span>
            <p class="mt-1.5 text-2xl font-bold text-[#4c0519]">{{ $population['families'] }}</p>
            <p class="mt-0.5 text-[11px] text-[#4c0519]/65">Kartu Keluarga terdaftar</p>
        </div>

        <div class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs">
            <span class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Anggota Hidup</span>
            <p class="mt-1.5 text-2xl font-bold text-[#4c0519]">{{ $population['members'] }}</p>
            <p class="mt-0.5 text-[11px] text-[#4c0519]/65">Total jiwa berdomisili</p>
        </div>

        <div class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs">
            <span class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Penerima Bansos</span>
            <p class="mt-1.5 text-2xl font-bold text-[#831843]">{{ $population['bansos'] }}</p>
            <p class="mt-0.5 text-[11px] text-[#4c0519]/65">KK terdata bantuan sosial</p>
        </div>

        <div class="rounded-lg border border-[#e11d48]/35 bg-[#fff1f2] p-4 shadow-2xs">
            <span class="text-[10px] font-semibold uppercase tracking-wider text-[#e11d48]">Laporan Tamu</span>
            <p class="mt-1.5 text-2xl font-bold text-[#831843]">{{ $guests['total'] }}</p>
            <p class="mt-0.5 text-[11px] font-semibold text-[#831843]/80">{{ $guests['guests'] }} orang tamu berkunjung</p>
        </div>
    </div>

    <!-- 3. DEMOGRAFI: STATUS HUNIAN & KELOMPOK USIA -->
    <div class="grid gap-4 lg:grid-cols-2">
        <section class="overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs">
            <div class="flex items-center justify-between border-b border-[#9f1239]/15 bg-[#fff1f2] px-4 py-3">
                <h2 class="text-xs font-bold uppercase tracking-wider text-[#831843]">Status Hunian</h2>
                <span class="rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-bold text-[#831843]">{{ $population['families'] }} KK</span>
            </div>
            <div class="space-y-3 p-4">
                @foreach ($population['occupancy'] as $row)
                    <div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-[#4c0519]/85">{{ $row['label'] }}</span>
                            <span class="font-bold text-[#4c0519]">{{ $row['count'] }}</span>
                        </div>
                        <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-[#fff1f2]">
                            <div class="h-2 rounded-full bg-[#831843]" style="width: {{ round(($row['count'] / $occupancyMax) * 100) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs">
            <div class="flex items-center justify-between border-b border-[#9f1239]/15 bg-[#fff1f2] px-4 py-3">
                <h2 class="text-xs font-bold uppercase tracking-wider text-[#831843]">Kelompok Usia</h2>
                <span class="rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-bold text-[#831843]">{{ $population['members'] }} Jiwa</span>
            </div>
            <div class="space-y-3 p-4">
                @foreach ($population['age'] as $row)
                    <div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-[#4c0519]/85">{{ $row['label'] }}</span>
                            <span class="font-bold text-[#4c0519]">{{ $row['count'] }}</span>
                        </div>
                        <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-[#fff1f2]">
                            <div class="h-2 rounded-full bg-[#e11d48]" style="width: {{ round(($row['count'] / $ageMax) * 100) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <!-- 4. LAYANAN: SURAT PENGANTAR & PENGADUAN WARGA -->
    <div class="grid gap-4 lg:grid-cols-2">
        <section class="overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs">
            <div class="flex items-center justify-between border-b border-[#9f1239]/15 bg-[#fff1f2] px-4 py-3">
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#831843]">Surat Pengantar</h2>
                    <p class="text-[11px] text-[#4c0519]/70">Berdasarkan tanggal pengajuan</p>
                </div>
                <span class="text-xl font-bold text-[#831843]">{{ $letters['total'] }}</span>
            </div>

            <div class="p-4">
                <div class="grid gap-2 sm:grid-cols-2">
                    @foreach ($letters['by_status'] as $row)
                        <div class="flex items-center justify-between rounded-lg border border-[#9f1239]/15 bg-[#fff1f2]/40 px-3 py-2">
                            <x-status :status="$row['value']" />
                            <span class="text-xs font-bold text-[#4c0519]">{{ $row['count'] }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 border-t border-[#9f1239]/15 pt-3.5">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#831843]">Rincian Jenis Surat</p>
                    <div class="mt-2 space-y-2">
                        @foreach ($letters['by_type'] as $row)
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-[#4c0519]/85">{{ $row['label'] }}</span>
                                <span class="font-bold text-[#4c0519]">{{ $row['count'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section class="overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs">
            <div class="flex items-center justify-between border-b border-[#9f1239]/15 bg-[#fff1f2] px-4 py-3">
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#831843]">Pengaduan Warga</h2>
                    <p class="text-[11px] text-[#4c0519]/70">Berdasarkan tanggal laporan</p>
                </div>
                <span class="text-xl font-bold text-[#831843]">{{ $complaints['total'] }}</span>
            </div>

            <div class="p-4">
                <div class="grid gap-2 sm:grid-cols-2">
                    @foreach ($complaints['by_status'] as $row)
                        <div class="flex items-center justify-between rounded-lg border border-[#9f1239]/15 bg-[#fff1f2]/40 px-3 py-2">
                            <x-status :status="$row['value']" />
                            <span class="text-xs font-bold text-[#4c0519]">{{ $row['count'] }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 border-t border-[#9f1239]/15 pt-3.5">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#831843]">Rincian Kategori</p>
                    <div class="mt-2 space-y-2">
                        @foreach ($complaints['by_category'] as $row)
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-[#4c0519]/85">{{ $row['label'] }}</span>
                                <span class="font-bold text-[#4c0519]">{{ $row['count'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- 5. KEUANGAN: IURAN WARGA -->
    <section class="overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs">
        <div class="flex flex-col gap-2 border-b border-[#9f1239]/15 bg-[#fff1f2] px-4 py-3.5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xs font-bold uppercase tracking-wider text-[#831843]">Keuangan &amp; Iuran Warga</h2>
                <p class="text-[11px] text-[#4c0519]/70">Tagihan dengan periode mulai dalam rentang analitik</p>
            </div>
            <div class="sm:text-right">
                <span class="block text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Tingkat Koleksi</span>
                <span class="text-xl font-bold text-[#059669]">{{ number_format($dues['collection_rate'], 1, ',', '.') }}%</span>
            </div>
        </div>

        <div class="p-4">
            <div class="grid gap-3 sm:grid-cols-3">
                <div class="rounded-lg border border-[#9f1239]/20 bg-[#fff1f2]/50 p-3.5">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Total Tagihan</span>
                    <p class="mt-1 text-base font-bold text-[#4c0519]">Rp{{ number_format($dues['billed'], 0, ',', '.') }}</p>
                </div>
                <div class="rounded-lg border border-[#059669]/30 bg-[#059669]/5 p-3.5">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-[#059669]">Terbayar</span>
                    <p class="mt-1 text-base font-bold text-[#059669]">Rp{{ number_format($dues['paid'], 0, ',', '.') }}</p>
                </div>
                <div class="rounded-lg border border-[#e11d48]/35 bg-[#fecdd3]/35 p-3.5">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Tunggakan</span>
                    <p class="mt-1 text-base font-bold text-[#e11d48]">Rp{{ number_format($dues['outstanding'], 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="mt-4 grid gap-4 lg:grid-cols-2">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#831843]">Status Tagihan</p>
                    <div class="mt-2.5 grid gap-2 sm:grid-cols-3">
                        @foreach ($dues['by_status'] as $row)
                            <div class="rounded-lg border border-[#9f1239]/15 bg-[#fff1f2]/40 px-3 py-2.5">
                                <x-status :status="$row['value']" />
                                <p class="mt-2 text-base font-bold text-[#4c0519]">{{ $row['count'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#831843]">Rekap per Jenis Iuran</p>
                    <div class="mt-2.5 overflow-x-auto rounded-lg border border-[#9f1239]/15">
                        <table class="min-w-full divide-y divide-[#9f1239]/15 text-xs">
                            <thead class="bg-[#fff1f2] text-left text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
                                <tr>
                                    <th class="px-3 py-2">Jenis</th>
                                    <th class="px-3 py-2 text-right">Tagihan</th>
                                    <th class="px-3 py-2 text-right">Terbayar</th>
                                    <th class="px-3 py-2 text-right">Tunggakan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#9f1239]/10">
                                @foreach ($dues['by_type'] as $row)
                                    <tr>
                                        <td class="px-3 py-2 font-semibold text-[#4c0519]">{{ $row['label'] }}</td>
                                        <td class="px-3 py-2 text-right text-[#4c0519]/85">Rp{{ number_format($row['billed'], 0, ',', '.') }}</td>
                                        <td class="px-3 py-2 text-right font-semibold text-[#059669]">Rp{{ number_format($row['paid'], 0, ',', '.') }}</td>
                                        <td class="px-3 py-2 text-right font-semibold text-[#e11d48]">Rp{{ number_format($row['outstanding'], 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. KEAMANAN: TREN LAPORAN TAMU -->
    <section class="overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs">
        <div class="flex flex-col gap-2 border-b border-[#9f1239]/15 bg-[#fff1f2] px-4 py-3.5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xs font-bold uppercase tracking-wider text-[#831843]">Statistik Kunjungan Tamu</h2>
                <p class="text-[11px] text-[#4c0519]/70">Berdasarkan jadwal kunjungan, per {{ $guests['trend_unit'] }}</p>
            </div>
            <div class="flex gap-5 sm:text-right">
                <div>
                    <span class="block text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Laporan</span>
                    <span class="text-lg font-bold text-[#4c0519]">{{ $guests['total'] }}</span>
                </div>
                <div>
                    <span class="block text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Total Orang</span>
                    <span class="text-lg font-bold text-[#e11d48]">{{ $guests['guests'] }}</span>
                </div>
            </div>
        </div>

        <div class="p-4">
            <div class="grid gap-2 sm:grid-cols-3">
                @foreach ($guests['by_status'] as $row)
                    <div class="flex items-center justify-between rounded-lg border border-[#9f1239]/15 bg-[#fff1f2]/40 px-3 py-2">
                        <x-status :status="$row['value']" />
                        <span class="text-xs font-bold text-[#4c0519]">{{ $row['count'] }}</span>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 border-t border-[#9f1239]/15 pt-3.5">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#831843]">Tren Kunjungan</p>
                @forelse ($guests['trend'] as $row)
                    <div class="mt-2.5 flex items-center gap-3">
                        <span class="w-16 shrink-0 text-[11px] font-semibold text-[#831843]">{{ $row['label'] }}</span>
                        <div class="h-4 flex-1 overflow-hidden rounded bg-[#fff1f2]">
                            <div class="h-4 rounded bg-[#e11d48]" style="width: {{ round(($row['reports'] / $guests['trend_max']) * 100) }}%"></div>
                        </div>
                        <span class="w-36 shrink-0 text-right text-[11px] font-semibold text-[#4c0519]/80">{{ $row['reports'] }} lap / {{ $row['guests'] }} org</span>
                    </div>
                @empty
                    <p class="mt-2 text-xs text-[#4c0519]/70">Belum ada laporan tamu pada periode ini.</p>
                @endforelse
            </div>
        </div>
    </section>
</div>
@endsection
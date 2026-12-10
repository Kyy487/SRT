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

    <div class="mb-6 flex flex-col gap-4 rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-medium text-slate-500">Ringkasan periode</p>
            <h2 class="mt-1 text-lg font-semibold text-slate-900">{{ $data['period_label'] }}</h2>
            <p class="mt-1 text-xs text-slate-500">
                {{ $data['start']->translatedFormat('d M Y') }} - {{ $data['end']->translatedFormat('d M Y') }}
            </p>
        </div>
        <form method="GET" action="{{ route('admin.analitik.index') }}" class="flex flex-wrap items-end gap-2">
            <label for="period" class="block text-sm font-medium text-slate-700">Periode</label>
            <select id="period" name="period" class="rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                @foreach ($periodOptions as $value => $label)
                    <option value="{{ $value }}" @selected($period === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">
                Tampilkan
            </button>
        </form>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Keluarga (KK)</p>
            <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $population['families'] }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Anggota Hidup</p>
            <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $population['members'] }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Penerima Bansos</p>
            <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $population['bansos'] }}</p>
        </div>
        <div class="rounded-xl bg-emerald-50 p-5 shadow-sm ring-1 ring-emerald-200">
            <p class="text-sm text-emerald-800">Laporan Tamu</p>
            <p class="mt-2 text-2xl font-semibold text-emerald-900">{{ $guests['total'] }}</p>
            <p class="mt-1 text-xs text-emerald-700">{{ $guests['guests'] }} orang tamu</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-semibold text-slate-900">Status Hunian</h2>
                <span class="text-xs text-slate-500">{{ $population['families'] }} KK</span>
            </div>
            <div class="mt-4 space-y-3">
                @foreach ($population['occupancy'] as $row)
                    <div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-600">{{ $row['label'] }}</span>
                            <span class="font-medium text-slate-900">{{ $row['count'] }}</span>
                        </div>
                        <div class="mt-1 h-2 rounded-full bg-slate-100">
                            <div class="h-2 rounded-full bg-sky-500" style="width: {{ round(($row['count'] / $occupancyMax) * 100) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-semibold text-slate-900">Kelompok Usia</h2>
                <span class="text-xs text-slate-500">{{ $population['members'] }} jiwa</span>
            </div>
            <div class="mt-4 space-y-3">
                @foreach ($population['age'] as $row)
                    <div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-600">{{ $row['label'] }}</span>
                            <span class="font-medium text-slate-900">{{ $row['count'] }}</span>
                        </div>
                        <div class="mt-1 h-2 rounded-full bg-slate-100">
                            <div class="h-2 rounded-full bg-emerald-500" style="width: {{ round(($row['count'] / $ageMax) * 100) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <div class="flex items-end justify-between gap-3">
                <div>
                    <h2 class="font-semibold text-slate-900">Surat Pengantar</h2>
                    <p class="mt-1 text-xs text-slate-500">Berdasarkan tanggal pengajuan</p>
                </div>
                <p class="text-2xl font-semibold text-slate-900">{{ $letters['total'] }}</p>
            </div>
            <div class="mt-4 grid gap-2 sm:grid-cols-2">
                @foreach ($letters['by_status'] as $row)
                    <div class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2">
                        <x-status :status="$row['value']" />
                        <span class="text-sm font-semibold text-slate-800">{{ $row['count'] }}</span>
                    </div>
                @endforeach
            </div>
            <div class="mt-4 border-t border-slate-100 pt-4">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Jenis surat</p>
                <div class="mt-2 space-y-2">
                    @foreach ($letters['by_type'] as $row)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-600">{{ $row['label'] }}</span>
                            <span class="font-medium text-slate-900">{{ $row['count'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <div class="flex items-end justify-between gap-3">
                <div>
                    <h2 class="font-semibold text-slate-900">Pengaduan Warga</h2>
                    <p class="mt-1 text-xs text-slate-500">Berdasarkan tanggal laporan</p>
                </div>
                <p class="text-2xl font-semibold text-slate-900">{{ $complaints['total'] }}</p>
            </div>
            <div class="mt-4 grid gap-2 sm:grid-cols-2">
                @foreach ($complaints['by_status'] as $row)
                    <div class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2">
                        <x-status :status="$row['value']" />
                        <span class="text-sm font-semibold text-slate-800">{{ $row['count'] }}</span>
                    </div>
                @endforeach
            </div>
            <div class="mt-4 border-t border-slate-100 pt-4">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Kategori</p>
                <div class="mt-2 space-y-2">
                    @foreach ($complaints['by_category'] as $row)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-600">{{ $row['label'] }}</span>
                            <span class="font-medium text-slate-900">{{ $row['count'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>

    <section class="mt-6 rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="font-semibold text-slate-900">Iuran Warga</h2>
                <p class="mt-1 text-xs text-slate-500">Tagihan dengan periode mulai dalam rentang analitik</p>
            </div>
            <div class="text-right">
                <p class="text-xs text-slate-500">Tingkat koleksi</p>
                <p class="text-2xl font-semibold text-emerald-700">{{ number_format($dues['collection_rate'], 1, ',', '.') }}%</p>
            </div>
        </div>

        <div class="mt-4 grid gap-3 sm:grid-cols-3">
            <div class="rounded-lg bg-slate-50 p-3">
                <p class="text-xs text-slate-500">Total Tagihan</p>
                <p class="mt-1 text-lg font-semibold text-slate-900">Rp{{ number_format($dues['billed'], 0, ',', '.') }}</p>
            </div>
            <div class="rounded-lg bg-emerald-50 p-3">
                <p class="text-xs text-emerald-700">Terbayar</p>
                <p class="mt-1 text-lg font-semibold text-emerald-800">Rp{{ number_format($dues['paid'], 0, ',', '.') }}</p>
            </div>
            <div class="rounded-lg bg-red-50 p-3">
                <p class="text-xs text-red-700">Tunggakan</p>
                <p class="mt-1 text-lg font-semibold text-red-800">Rp{{ number_format($dues['outstanding'], 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="mt-5 grid gap-6 lg:grid-cols-2">
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Status tagihan</p>
                <div class="mt-3 grid gap-2 sm:grid-cols-3">
                    @foreach ($dues['by_status'] as $row)
                        <div class="rounded-lg bg-slate-50 px-3 py-2">
                            <x-status :status="$row['value']" />
                            <p class="mt-2 text-lg font-semibold text-slate-900">{{ $row['count'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Rekap per jenis</p>
                <div class="mt-3 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left text-xs uppercase tracking-wide text-slate-500">
                                <th class="pb-2 pr-3 font-medium">Jenis</th>
                                <th class="pb-2 pr-3 text-right font-medium">Tagihan</th>
                                <th class="pb-2 pr-3 text-right font-medium">Terbayar</th>
                                <th class="pb-2 text-right font-medium">Tunggakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($dues['by_type'] as $row)
                                <tr>
                                    <td class="py-2 pr-3 text-slate-700">{{ $row['label'] }}</td>
                                    <td class="py-2 pr-3 text-right text-slate-700">Rp{{ number_format($row['billed'], 0, ',', '.') }}</td>
                                    <td class="py-2 pr-3 text-right text-emerald-700">Rp{{ number_format($row['paid'], 0, ',', '.') }}</td>
                                    <td class="py-2 text-right text-red-700">Rp{{ number_format($row['outstanding'], 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-6 rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="font-semibold text-slate-900">Tamu</h2>
                <p class="mt-1 text-xs text-slate-500">Berdasarkan jadwal kunjungan, per {{ $guests['trend_unit'] }}</p>
            </div>
            <div class="flex gap-6 text-right">
                <div>
                    <p class="text-xs text-slate-500">Laporan</p>
                    <p class="text-2xl font-semibold text-slate-900">{{ $guests['total'] }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Orang</p>
                    <p class="text-2xl font-semibold text-emerald-700">{{ $guests['guests'] }}</p>
                </div>
            </div>
        </div>

        <div class="mt-4 grid gap-2 sm:grid-cols-3">
            @foreach ($guests['by_status'] as $row)
                <div class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2">
                    <x-status :status="$row['value']" />
                    <span class="text-sm font-semibold text-slate-800">{{ $row['count'] }}</span>
                </div>
            @endforeach
        </div>

        <div class="mt-5">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Tren kunjungan</p>
            @forelse ($guests['trend'] as $row)
                <div class="mt-2 flex items-center gap-3">
                    <span class="w-16 shrink-0 text-xs text-slate-500">{{ $row['label'] }}</span>
                    <div class="h-5 flex-1 overflow-hidden rounded bg-slate-100">
                        <div class="h-5 rounded bg-emerald-500" style="width: {{ round(($row['reports'] / $guests['trend_max']) * 100) }}%"></div>
                    </div>
                    <span class="w-36 shrink-0 text-right text-xs text-slate-600">{{ $row['reports'] }} laporan / {{ $row['guests'] }} orang</span>
                </div>
            @empty
                <p class="mt-2 text-sm text-slate-500">Belum ada laporan tamu pada periode ini.</p>
            @endforelse
        </div>
    </section>
@endsection

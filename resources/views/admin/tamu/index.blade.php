@extends('layouts.srt')

@section('title', 'Laporan Tamu')

@section('actions')
    <a href="{{ route('admin.tamu.export', request()->only('status', 'date', 'q')) }}"
       class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">
        Ekspor CSV
    </a>
@endsection

@section('content')
    <form method="GET" action="{{ route('admin.tamu.index') }}" class="mb-4 flex flex-wrap items-end gap-3 rounded-xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
        <div>
            <label for="status" class="block text-xs font-medium text-slate-500">Status</label>
            <select id="status" name="status" class="mt-1 rounded-md border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                <option value="">Semua</option>
                @foreach ($statusOptions as $value => $label)
                    <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="date" class="block text-xs font-medium text-slate-500">Tanggal Kunjungan</label>
            <input id="date" name="date" type="date" value="{{ $date }}"
                   class="mt-1 rounded-md border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
        </div>
        <div>
            <label for="q" class="block text-xs font-medium text-slate-500">Cari</label>
            <input id="q" name="q" value="{{ $q }}" placeholder="Nama, telepon, KK"
                   class="mt-1 rounded-md border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
        </div>
        <button class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">Filter</button>
        <a href="{{ route('admin.tamu.index') }}" class="text-sm text-slate-600 hover:underline">Reset</a>
    </form>

    <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Waktu Kunjungan</th>
                    <th class="px-4 py-3">Tamu</th>
                    <th class="px-4 py-3">Jumlah</th>
                    <th class="px-4 py-3">Tujuan</th>
                    <th class="px-4 py-3">KK</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($reports as $report)
                    <tr>
                        <td class="px-4 py-3 text-slate-600">{{ $report->visit_at->translatedFormat('d M Y, H:i') }}</td>
                        <td class="px-4 py-3">
                            <p class="font-medium text-slate-800">{{ $report->guest_name }}</p>
                            <p class="text-xs text-slate-500">{{ $report->guest_phone }}</p>
                        </td>
                        <td class="px-4 py-3 text-slate-700">{{ $report->guest_count }} orang</td>
                        <td class="px-4 py-3 text-slate-700">{{ $report->purpose }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $report->family?->maskedNoKk() ?? '-' }}</td>
                        <td class="px-4 py-3"><x-status :status="$report->status" /></td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.tamu.show', $report) }}" class="text-sm text-emerald-700 hover:underline">Tinjau</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-slate-500">Tidak ada laporan tamu.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $reports->links() }}</div>
@endsection


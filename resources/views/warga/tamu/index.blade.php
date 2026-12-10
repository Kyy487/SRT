@extends('layouts.srt')

@section('title', 'Lapor Tamu')

@section('actions')
    <a href="{{ route('tamu.create') }}" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">
        Lapor Tamu
    </a>
@endsection

@section('content')
    <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Waktu Kunjungan</th>
                    <th class="px-4 py-3">Tamu</th>
                    <th class="px-4 py-3">Jumlah</th>
                    <th class="px-4 py-3">Tujuan</th>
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
                        <td class="px-4 py-3"><x-status :status="$report->status" /></td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('tamu.show', $report) }}" class="text-sm text-emerald-700 hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-slate-500">Belum ada laporan tamu.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $reports->links() }}</div>
@endsection

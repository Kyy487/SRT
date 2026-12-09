@extends('layouts.srt')

@section('title', 'Log Aktivitas')

@section('content')
    <form method="GET" action="{{ route('admin.aktivitas.index') }}" class="mb-4 flex flex-wrap items-end gap-3 rounded-xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
        <div>
            <label for="action" class="block text-xs font-medium text-slate-500">Aksi</label>
            <select id="action" name="action" class="mt-1 rounded-md border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                <option value="">Semua</option>
                @foreach ($actions as $option)
                    <option value="{{ $option }}" @selected($action === $option)>{{ $option }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="q" class="block text-xs font-medium text-slate-500">Cari deskripsi</label>
            <input id="q" name="q" value="{{ $q }}" class="mt-1 rounded-md border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
        </div>
        <button class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">Filter</button>
        <a href="{{ route('admin.aktivitas.index') }}" class="text-sm text-slate-600 hover:underline">Reset</a>
    </form>

    <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Aktor</th>
                    <th class="px-4 py-3">Aksi</th>
                    <th class="px-4 py-3">Deskripsi</th>
                    <th class="px-4 py-3">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($logs as $log)
                    <tr>
                        <td class="px-4 py-3 text-slate-600">{{ $log->created_at?->translatedFormat('d M Y, H:i') }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $log->actor?->name ?? 'Sistem' }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-slate-600">{{ $log->action }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $log->description }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-slate-500">{{ $log->ip_address ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada aktivitas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $logs->links() }}</div>
@endsection

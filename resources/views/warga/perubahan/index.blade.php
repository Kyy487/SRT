@extends('layouts.srt')

@section('title', 'Perubahan Data Keluarga')

@section('actions')
    <a href="{{ route('perubahan.create') }}" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">
        Ajukan Perubahan
    </a>
@endsection

@section('content')
    <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Jenis</th>
                    <th class="px-4 py-3">Keterangan</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Catatan Pengurus</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($requests as $item)
                    <tr>
                        <td class="px-4 py-3 text-slate-600">{{ $item->created_at->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $item->change_type->label() }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ Str::limit($item->payload['description'] ?? '-', 80) }}</td>
                        <td class="px-4 py-3"><x-status :status="$item->status" /></td>
                        <td class="px-4 py-3 text-slate-600">{{ $item->admin_notes ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada pengajuan perubahan data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $requests->links() }}</div>
@endsection

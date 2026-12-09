@extends('layouts.srt')

@section('title', 'Pengaduan Warga')

@section('actions')
    <a href="{{ route('pengaduan.create') }}" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">
        Buat Pengaduan
    </a>
@endsection

@section('content')
    <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($complaints as $complaint)
                    <tr>
                        <td class="px-4 py-3 text-slate-600">{{ $complaint->created_at->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $complaint->category->label() }}</td>
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $complaint->title }}</td>
                        <td class="px-4 py-3"><x-status :status="$complaint->status" /></td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('pengaduan.show', $complaint) }}" class="text-sm text-emerald-700 hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada pengaduan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $complaints->links() }}</div>
@endsection

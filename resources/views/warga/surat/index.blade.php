@extends('layouts.srt')

@section('title', 'Permohonan Surat')

@section('actions')
    <a href="{{ route('surat.create') }}" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">
        Ajukan Surat
    </a>
@endsection

@section('content')
    <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Jenis Surat</th>
                    <th class="px-4 py-3">Nomor</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($letters as $letter)
                    <tr>
                        <td class="px-4 py-3 text-slate-600">{{ $letter->created_at->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $letter->letter_type->label() }}</td>
                        <td class="px-4 py-3 font-mono text-xs">{{ $letter->letter_number ?? '—' }}</td>
                        <td class="px-4 py-3"><x-status :status="$letter->status" /></td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('surat.show', $letter) }}" class="text-sm text-emerald-700 hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada permohonan surat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $letters->links() }}</div>
@endsection

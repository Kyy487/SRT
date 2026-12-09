@extends('layouts.srt')

@section('title', 'Verifikasi Akun')

@section('content')
    <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Pemohon</th>
                    <th class="px-4 py-3">No. KK</th>
                    <th class="px-4 py-3">Diajukan</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($requests as $item)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-medium text-slate-800">{{ $item->payload['name'] ?? $item->requester->name }}</p>
                            <p class="text-xs text-slate-500">{{ $item->requester->email }}</p>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs">{{ $item->requester->family->no_kk }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $item->created_at->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3"><x-status :status="$item->status" /></td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.verifikasi.show', $item) }}" class="text-sm text-emerald-700 hover:underline">Tinjau</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-slate-500">Tidak ada pengajuan verifikasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $requests->links() }}</div>
@endsection

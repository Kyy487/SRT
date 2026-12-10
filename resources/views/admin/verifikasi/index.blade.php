@extends('layouts.srt')

@section('title', 'Verifikasi Akun')

@section('content')
    <div class="space-y-3">
        <p class="text-sm text-slate-600">Tinjau pengajuan verifikasi warga yang masuk.</p>

        <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm md:block">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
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
                            <td class="px-4 py-3 font-mono text-xs">{{ $item->requester->family->maskedNoKk() }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $item->created_at->translatedFormat('d M Y') }}</td>
                            <td class="px-4 py-3"><x-status :status="$item->status" /></td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.verifikasi.show', $item) }}" class="inline-flex min-h-[44px] items-center text-sm font-medium text-emerald-800 hover:underline">Tinjau</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">Tidak ada pengajuan verifikasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="space-y-3 md:hidden">
            @forelse ($requests as $item)
                <a href="{{ route('admin.verifikasi.show', $item) }}" class="block rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">{{ $item->payload['name'] ?? $item->requester->name }}</p>
                            <p class="mt-1 text-sm text-slate-500">{{ $item->requester->email }}</p>
                        </div>
                        <x-status :status="$item->status" />
                    </div>
                    <dl class="mt-3 grid grid-cols-2 gap-3 text-sm">
                        <div><dt class="text-slate-500">No. KK</dt><dd class="mt-1 font-mono text-xs text-slate-800">{{ $item->requester->family->maskedNoKk() }}</dd></div>
                        <div><dt class="text-slate-500">Diajukan</dt><dd class="mt-1 text-slate-800">{{ $item->created_at->translatedFormat('d M Y') }}</dd></div>
                    </dl>
                    <p class="mt-3 text-sm font-medium text-emerald-800">Tinjau pengajuan</p>
                </a>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-8 text-center text-sm text-slate-500">Tidak ada pengajuan verifikasi.</div>
            @endforelse
        </div>
    </div>

    <div class="mt-4">{{ $requests->links() }}</div>
@endsection

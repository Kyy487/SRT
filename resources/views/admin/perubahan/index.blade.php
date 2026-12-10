@extends('layouts.srt')

@section('title', 'Perubahan Data Warga')

@section('content')
    <div class="space-y-4">
        @forelse ($requests as $item)
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="font-semibold text-slate-900">{{ $item->change_type->label() }} â€” {{ $item->requester->name }}</p>
                        <p class="text-xs text-slate-500">KK {{ $item->requester->family->maskedNoKk() }} Â· {{ $item->created_at->translatedFormat('d M Y, H:i') }}</p>
                    </div>
                    <x-status :status="$item->status" />
                </div>

                <p class="mt-3 text-sm text-slate-700">{{ $item->payload['description'] ?? '-' }}</p>

                @if ($item->supporting_doc_path)
                    <p class="mt-2 text-xs text-slate-500">Dokumen pendukung tersimpan privat.</p>
                @endif

                @if ($item->status->value === 'pending')
                    <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end">
                        <form method="POST" action="{{ route('admin.perubahan.approve', $item) }}">
                            @csrf
                            <button class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">Setujui</button>
                        </form>
                        <form method="POST" action="{{ route('admin.perubahan.reject', $item) }}" class="flex flex-1 items-end gap-2">
                            @csrf
                            <input name="admin_notes" placeholder="Alasan penolakan"
                                   class="w-full rounded-md border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                            <button class="whitespace-nowrap rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-500">Tolak</button>
                        </form>
                    </div>
                @elseif ($item->admin_notes)
                    <p class="mt-3 rounded-lg bg-slate-50 p-2 text-sm text-slate-600">Catatan: {{ $item->admin_notes }}</p>
                @endif
            </div>
        @empty
            <p class="text-sm text-slate-500">Tidak ada pengajuan perubahan data.</p>
        @endforelse
    </div>

    <div class="mt-4">{{ $requests->links() }}</div>
@endsection


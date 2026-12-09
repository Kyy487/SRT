@extends('layouts.srt')

@section('title', 'Kalender Kegiatan')

@section('actions')
    <a href="{{ route('admin.kalender.create') }}" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">Buat Agenda</a>
@endsection

@section('content')
    <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Agenda</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Lokasi</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($events as $event)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $event->title }}</td>
                        <td class="px-4 py-3">{{ $event->category->label() }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $event->start_time->translatedFormat('d M Y, H:i') }}</td>
                        <td class="px-4 py-3">{{ $event->location }}</td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('admin.kalender.edit', $event) }}" class="text-emerald-700 hover:underline">Ubah</a>
                                <form method="POST" action="{{ route('admin.kalender.destroy', $event) }}"
                                      onsubmit="return confirm('Hapus agenda ini?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada agenda.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $events->links() }}</div>
@endsection

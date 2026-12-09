@extends('layouts.srt')

@section('title', 'Pengumuman')

@section('actions')
    <a href="{{ route('admin.pengumuman.create') }}" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">Buat Pengumuman</a>
@endsection

@section('content')
    <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Prioritas</th>
                    <th class="px-4 py-3">Publikasi</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($announcements as $announcement)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $announcement->title }}</td>
                        <td class="px-4 py-3"><x-status :status="$announcement->priority" /></td>
                        <td class="px-4 py-3 text-slate-600">{{ $announcement->published_at?->translatedFormat('d M Y, H:i') ?? 'Draft' }}</td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('admin.pengumuman.edit', $announcement) }}" class="text-emerald-700 hover:underline">Ubah</a>
                                <form method="POST" action="{{ route('admin.pengumuman.destroy', $announcement) }}"
                                      onsubmit="return confirm('Hapus pengumuman ini?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-slate-500">Belum ada pengumuman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $announcements->links() }}</div>
@endsection

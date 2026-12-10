@extends('layouts.srt')

@section('title', 'Pengaduan Warga')

@section('actions')
    <a href="{{ route('pengaduan.create') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700">Buat Pengaduan</a>
@endsection

@section('content')
    <div class="space-y-3">
        <p class="text-sm text-slate-600">Laporkan masalah lingkungan agar bisa ditindaklanjuti pengurus RT.</p>

        <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm md:block">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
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
                                <a href="{{ route('pengaduan.show', $complaint) }}" class="inline-flex min-h-[44px] items-center text-sm font-medium text-emerald-800 hover:underline">Lihat detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">Belum ada pengaduan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="space-y-3 md:hidden">
            @forelse ($complaints as $complaint)
                <a href="{{ route('pengaduan.show', $complaint) }}" class="block rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-900">{{ $complaint->title }}</p>
                            <p class="mt-1 text-sm text-slate-500">{{ $complaint->category->label() }} · {{ $complaint->created_at->translatedFormat('d M Y') }}</p>
                        </div>
                        <x-status :status="$complaint->status" />
                    </div>
                    <p class="mt-3 text-sm leading-6 text-slate-600">{{ \Illuminate\Support\Str::limit($complaint->description, 110) }}</p>
                    <p class="mt-3 text-sm font-medium text-emerald-800">Lihat detail</p>
                </a>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-8 text-center">
                    <p class="text-sm font-medium text-slate-800">Belum ada pengaduan</p>
                    <p class="mt-1 text-sm text-slate-500">Jika ada masalah di lingkungan, Anda bisa membuat laporan baru.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="mt-4">{{ $complaints->links() }}</div>
@endsection

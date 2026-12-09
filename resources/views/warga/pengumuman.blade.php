@extends('layouts.srt')

@section('title', 'Pengumuman')

@section('content')
    <div class="space-y-4">
        @forelse ($announcements as $announcement)
            <article class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="font-semibold text-slate-900">{{ $announcement->title }}</h2>
                    <x-status :status="$announcement->priority" />
                </div>
                <p class="mt-1 text-xs text-slate-500">{{ $announcement->published_at?->translatedFormat('d F Y, H:i') }}</p>
                <p class="mt-3 whitespace-pre-line text-sm text-slate-700">{{ $announcement->content }}</p>
            </article>
        @empty
            <p class="text-sm text-slate-500">Belum ada pengumuman.</p>
        @endforelse
    </div>

    <div class="mt-4">{{ $announcements->links() }}</div>
@endsection

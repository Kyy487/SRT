@extends('layouts.srt')

@section('title', 'Kalender Kegiatan')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2">
        @forelse ($events as $event)
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <div class="flex items-center justify-between">
                    <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">{{ $event->category->label() }}</span>
                    <span class="text-xs text-slate-500">{{ $event->start_time->translatedFormat('d M Y') }}</span>
                </div>
                <h2 class="mt-2 font-semibold text-slate-900">{{ $event->title }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $event->start_time->format('H:i') }} – {{ $event->end_time->format('H:i') }} · {{ $event->location }}</p>
                @if ($event->description)
                    <p class="mt-2 text-sm text-slate-600">{{ $event->description }}</p>
                @endif
            </div>
        @empty
            <p class="text-sm text-slate-500">Belum ada agenda kegiatan.</p>
        @endforelse
    </div>

    <div class="mt-4">{{ $events->links() }}</div>
@endsection

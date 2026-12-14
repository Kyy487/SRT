@extends('layouts.srt')

@section('title', 'Ubah Agenda')

@section('actions')
    <a href="{{ route('admin.kalender.index') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-3.5 py-2 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/40">
        ← Kembali
    </a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.kalender.update', $event) }}" class="mx-auto max-w-3xl space-y-4">
    @csrf
    @method('PUT')

    <div class="overflow-hidden rounded-lg border border-[#9f1239]/30 bg-white shadow-2xs">
        <div class="border-b border-[#9f1239]/15 bg-[#831843] px-4 py-3.5 text-white sm:px-5">
            <span class="block text-[10px] font-semibold uppercase tracking-wider text-[#fecdd3]">KALENDER &amp; KEGIATAN RT</span>
            <h2 class="mt-0.5 text-sm font-bold">Ubah Agenda: {{ $event->title }}</h2>
        </div>

        <div class="p-4 sm:p-5">
            @include('admin.kalender._form', ['event' => $event])
        </div>
    </div>

    <div class="flex flex-col-reverse gap-2.5 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('admin.kalender.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-[#831843] transition hover:bg-[#fecdd3]/40">
            Batal
        </a>
        <x-primary-button class="w-full justify-center sm:w-auto">
            Perbarui Agenda →
        </x-primary-button>
    </div>
</form>
@endsection
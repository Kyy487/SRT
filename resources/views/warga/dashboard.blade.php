@extends('layouts.srt')

@section('title', 'Dashboard Warga')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Kepala Keluarga</p>
            <p class="mt-2 text-lg font-semibold text-slate-900">{{ $family->head_of_family_name }}</p>
            <p class="mt-1 text-xs text-slate-500">KK {{ $family->no_kk }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Anggota Keluarga</p>
            <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $family->members->count() }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Permohonan Surat</p>
            <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $letters->count() }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Status Huni</p>
            <p class="mt-2 text-lg font-semibold text-slate-900">{{ $family->occupancy_status->label() }}</p>
        </div>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <a href="{{ route('iuran.index') }}" class="rounded-xl bg-red-50 p-5 ring-1 ring-red-200 hover:bg-red-100">
            <p class="text-sm font-medium text-red-800">Total Tunggakan Iuran</p>
            <p class="mt-1 text-2xl font-bold text-red-700">Rp{{ number_format($totalOutstanding, 0, ',', '.') }}</p>
        </a>
        <a href="{{ route('pengaduan.index') }}" class="rounded-xl bg-sky-50 p-5 ring-1 ring-sky-200 hover:bg-sky-100">
            <p class="text-sm font-medium text-sky-800">Pengaduan Aktif</p>
            <p class="mt-1 text-2xl font-bold text-sky-700">{{ $openComplaints }}</p>
        </a>
        <a href="{{ route('tamu.index') }}" class="rounded-xl bg-emerald-50 p-5 ring-1 ring-emerald-200 hover:bg-emerald-100">
            <p class="text-sm font-medium text-emerald-800">Tamu Hari Ini</p>
            <p class="mt-1 text-2xl font-bold text-emerald-700">{{ $todayGuests }}</p>
        </a>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">Surat Terbaru</h2>
                <a href="{{ route('surat.index') }}" class="text-sm text-emerald-700 hover:underline">Lihat semua</a>
            </div>
            @forelse ($letters as $letter)
                <a href="{{ route('surat.show', $letter) }}" class="flex items-center justify-between border-b border-slate-100 py-2 last:border-0">
                    <span class="text-sm text-slate-700">{{ $letter->letter_type->label() }}</span>
                    <x-status :status="$letter->status" />
                </a>
            @empty
                <p class="text-sm text-slate-500">Belum ada permohonan surat.</p>
            @endforelse
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">Agenda Mendatang</h2>
                <a href="{{ route('kalender') }}" class="text-sm text-emerald-700 hover:underline">Kalender</a>
            </div>
            @forelse ($upcoming as $event)
                <div class="border-b border-slate-100 py-2 last:border-0">
                    <p class="text-sm font-medium text-slate-800">{{ $event->title }}</p>
                    <p class="text-xs text-slate-500">{{ $event->start_time->translatedFormat('d M Y, H:i') }} · {{ $event->location }}</p>
                </div>
            @empty
                <p class="text-sm text-slate-500">Tidak ada agenda.</p>
            @endforelse
        </div>
    </div>

    <div class="mt-6 rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900">Pengumuman</h2>
            <a href="{{ route('pengumuman.index') }}" class="text-sm text-emerald-700 hover:underline">Lihat semua</a>
        </div>
        @forelse ($announcements as $announcement)
            <div class="border-b border-slate-100 py-3 last:border-0">
                <div class="flex items-center gap-2">
                    <p class="font-medium text-slate-800">{{ $announcement->title }}</p>
                    @if ($announcement->priority->value !== 'normal')
                        <x-status :status="$announcement->priority" />
                    @endif
                </div>
                <p class="mt-1 text-sm text-slate-600">{{ Str::limit($announcement->content, 160) }}</p>
            </div>
        @empty
            <p class="text-sm text-slate-500">Belum ada pengumuman.</p>
        @endforelse
    </div>
@endsection

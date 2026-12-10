@extends('layouts.srt')

@section('title', 'Dashboard Warga')

@section('actions')
    <a href="{{ route('surat.create') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700">Ajukan Surat</a>
@endsection

@section('content')
    <div class="space-y-6">
        <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Selamat datang,</p>
            <p class="mt-1 text-lg font-semibold text-slate-900">{{ auth()->user()->name }}</p>
            <p class="mt-1 text-sm text-slate-600">KK {{ $family->maskedNoKk() }} · {{ $family->head_of_family_name }}</p>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-sm text-slate-500">Anggota Keluarga</p>
                <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $family->members->count() }}</p>
                <p class="mt-1 text-sm text-slate-500">terdaftar di KK ini</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-sm text-slate-500">Permohonan Surat</p>
                <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $letters->count() }}</p>
                <p class="mt-1 text-sm text-slate-500">total permohonan Anda</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-sm text-slate-500">Status Hunian</p>
                <p class="mt-2 text-xl font-semibold text-slate-900">{{ $family->occupancy_status->label() }}</p>
                <p class="mt-1 text-sm text-slate-500">{{ $family->address_block }}</p>
            </div>
            <a href="{{ route('tamu.index') }}" class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 shadow-sm transition hover:bg-emerald-100/70">
                <p class="text-sm font-medium text-emerald-900">Tamu Hari Ini</p>
                <p class="mt-2 text-2xl font-semibold text-emerald-800">{{ $todayGuests }}</p>
                <p class="mt-1 text-sm text-emerald-800/80">laporan tamu hari ini</p>
            </a>
        </div>

        <div class="grid gap-3 sm:grid-cols-2">
            <a href="{{ route('iuran.index') }}" class="rounded-2xl border border-amber-200 bg-amber-50 p-4 shadow-sm transition hover:bg-amber-100/70">
                <p class="text-sm font-medium text-amber-900">Total Tunggakan Iuran</p>
                <p class="mt-2 text-2xl font-semibold text-amber-800">Rp{{ number_format($totalOutstanding, 0, ',', '.') }}</p>
                <p class="mt-1 text-sm text-amber-800/80">cek tagihan dan riwayat bayar</p>
            </a>
            <a href="{{ route('pengaduan.index') }}" class="rounded-2xl border border-sky-200 bg-sky-50 p-4 shadow-sm transition hover:bg-sky-100/70">
                <p class="text-sm font-medium text-sky-900">Pengaduan Aktif</p>
                <p class="mt-2 text-2xl font-semibold text-sky-800">{{ $openComplaints }}</p>
                <p class="mt-1 text-sm text-sky-800/80">pengaduan yang masih diproses</p>
            </a>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <h2 class="text-base font-semibold text-slate-900">Surat Terbaru</h2>
                    <a href="{{ route('surat.index') }}" class="inline-flex min-h-[44px] items-center text-sm font-medium text-emerald-800 hover:underline">Lihat semua</a>
                </div>
                <div class="space-y-3">
                    @forelse ($letters as $letter)
                        <a href="{{ route('surat.show', $letter) }}" class="flex min-h-[44px] items-center justify-between gap-3 rounded-xl border border-slate-100 px-3 py-3 hover:bg-slate-50">
                            <div>
                                <p class="text-sm font-medium text-slate-800">{{ $letter->letter_type->label() }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $letter->created_at->translatedFormat('d M Y') }}</p>
                            </div>
                            <x-status :status="$letter->status" />
                        </a>
                    @empty
                        <p class="rounded-xl bg-slate-50 px-4 py-4 text-sm text-slate-600">Belum ada permohonan surat.</p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <h2 class="text-base font-semibold text-slate-900">Agenda Terdekat</h2>
                    <a href="{{ route('kalender') }}" class="inline-flex min-h-[44px] items-center text-sm font-medium text-emerald-800 hover:underline">Lihat kalender</a>
                </div>
                <div class="space-y-3">
                    @forelse ($upcoming as $event)
                        <div class="rounded-xl border border-slate-100 px-3 py-3">
                            <p class="text-sm font-medium text-slate-800">{{ $event->title }}</p>
                            <p class="mt-1 text-sm text-slate-500">{{ $event->start_time->translatedFormat('d M Y, H:i') }} · {{ $event->location }}</p>
                        </div>
                    @empty
                        <p class="rounded-xl bg-slate-50 px-4 py-4 text-sm text-slate-600">Belum ada agenda terdekat.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="mb-4 flex items-center justify-between gap-3">
                <h2 class="text-base font-semibold text-slate-900">Pengumuman</h2>
                <a href="{{ route('pengumuman.index') }}" class="inline-flex min-h-[44px] items-center text-sm font-medium text-emerald-800 hover:underline">Lihat semua</a>
            </div>
            <div class="space-y-3">
                @forelse ($announcements as $announcement)
                    <div class="rounded-xl border border-slate-100 px-3 py-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="text-sm font-medium text-slate-800">{{ $announcement->title }}</p>
                            @if ($announcement->priority->value !== 'normal')
                                <x-status :status="$announcement->priority" />
                            @endif
                        </div>
                        <p class="mt-1 text-sm leading-6 text-slate-600">{{ Str::limit($announcement->content, 160) }}</p>
                    </div>
                @empty
                    <p class="rounded-xl bg-slate-50 px-4 py-4 text-sm text-slate-600">Belum ada pengumuman.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection

@extends('layouts.srt')

@section('title', 'Dashboard Pengurus')

@section('actions')
    <a href="{{ route('admin.verifikasi.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700">Lihat Verifikasi</a>
@endsection

@section('content')
    <div class="space-y-6">
        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-sm text-slate-500">Keluarga (KK)</p>
                <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $families }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-sm text-slate-500">Anggota Terdata</p>
                <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $members }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-sm text-slate-500">Akun Warga</p>
                <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $citizens }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-sm text-slate-500">Surat Menunggu</p>
                <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $pendingLetters }}</p>
            </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-5">
            <a href="{{ route('admin.verifikasi.index') }}" class="rounded-2xl border border-amber-200 bg-amber-50 p-4 shadow-sm transition hover:bg-amber-100/70">
                <p class="text-sm font-medium text-amber-900">Verifikasi Akun</p>
                <p class="mt-2 text-2xl font-semibold text-amber-800">{{ $pendingVerifications }}</p>
                <p class="mt-1 text-sm text-amber-800/80">menunggu ditinjau</p>
            </a>
            <a href="{{ route('admin.perubahan.index') }}" class="rounded-2xl border border-sky-200 bg-sky-50 p-4 shadow-sm transition hover:bg-sky-100/70">
                <p class="text-sm font-medium text-sky-900">Perubahan Data</p>
                <p class="mt-2 text-2xl font-semibold text-sky-800">{{ $pendingDataUpdates }}</p>
                <p class="mt-1 text-sm text-sky-800/80">pengajuan menunggu</p>
            </a>
            <a href="{{ route('admin.pengaduan.index', ['status' => 'baru']) }}" class="rounded-2xl border border-indigo-200 bg-indigo-50 p-4 shadow-sm transition hover:bg-indigo-100/70">
                <p class="text-sm font-medium text-indigo-900">Pengaduan Baru</p>
                <p class="mt-2 text-2xl font-semibold text-indigo-800">{{ $pendingComplaints }}</p>
                <p class="mt-1 text-sm text-indigo-800/80">perlu ditindaklanjuti</p>
            </a>
            <a href="{{ route('admin.tamu.index') }}" class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 shadow-sm transition hover:bg-emerald-100/70">
                <p class="text-sm font-medium text-emerald-900">Tamu Hari Ini</p>
                <p class="mt-2 text-2xl font-semibold text-emerald-800">{{ $todayGuests }}</p>
                <p class="mt-1 text-sm text-emerald-800/80">laporan masuk hari ini</p>
            </a>
            <a href="{{ route('admin.iuran.index') }}" class="rounded-2xl border border-rose-200 bg-rose-50 p-4 shadow-sm transition hover:bg-rose-100/70">
                <p class="text-sm font-medium text-rose-900">Total Tunggakan</p>
                <p class="mt-2 text-2xl font-semibold text-rose-800">Rp{{ number_format($unpaidTotal, 0, ',', '.') }}</p>
                <p class="mt-1 text-sm text-rose-800/80">{{ $pendingDuesPayments > 0 ? $pendingDuesPayments.' bukti menunggu verifikasi' : 'tidak ada bukti menunggu' }}</p>
            </a>
        </div>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-base font-semibold text-slate-900">Rekap Surat</h2>
                <a href="{{ route('admin.surat.index') }}" class="inline-flex min-h-[44px] items-center text-sm font-medium text-emerald-800 hover:underline">Lihat semua surat</a>
            </div>
            <div class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                @foreach (\App\Enums\LetterStatus::cases() as $status)
                    <div class="rounded-xl bg-slate-50 p-4 ring-1 ring-slate-200">
                        <p class="text-sm text-slate-500">{{ $status->label() }}</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $lettersByStatus[$status->value] ?? 0 }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection

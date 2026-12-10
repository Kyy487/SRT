@extends('layouts.srt')

@section('title', 'Dashboard Pengurus')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Keluarga (KK)</p>
            <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $families }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Anggota Terdata</p>
            <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $members }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Akun Warga</p>
            <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $citizens }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Surat Menunggu</p>
            <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $pendingLetters }}</p>
        </div>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <a href="{{ route('admin.verifikasi.index') }}" class="rounded-xl bg-amber-50 p-5 ring-1 ring-amber-200 hover:bg-amber-100">
            <p class="text-sm font-medium text-amber-800">Verifikasi Akun Menunggu</p>
            <p class="mt-1 text-3xl font-bold text-amber-700">{{ $pendingVerifications }}</p>
        </a>
        <a href="{{ route('admin.perubahan.index') }}" class="rounded-xl bg-sky-50 p-5 ring-1 ring-sky-200 hover:bg-sky-100">
            <p class="text-sm font-medium text-sky-800">Perubahan Data Menunggu</p>
            <p class="mt-1 text-3xl font-bold text-sky-700">{{ $pendingDataUpdates }}</p>
        </a>
        <a href="{{ route('admin.pengaduan.index', ['status' => 'baru']) }}" class="rounded-xl bg-indigo-50 p-5 ring-1 ring-indigo-200 hover:bg-indigo-100">
            <p class="text-sm font-medium text-indigo-800">Pengaduan Baru</p>
            <p class="mt-1 text-3xl font-bold text-indigo-700">{{ $pendingComplaints }}</p>
        </a>
        <a href="{{ route('admin.tamu.index') }}" class="rounded-xl bg-emerald-50 p-5 ring-1 ring-emerald-200 hover:bg-emerald-100">
            <p class="text-sm font-medium text-emerald-800">Tamu Hari Ini</p>
            <p class="mt-1 text-3xl font-bold text-emerald-700">{{ $todayGuests }}</p>
        </a>
        <a href="{{ route('admin.iuran.index') }}" class="rounded-xl bg-red-50 p-5 ring-1 ring-red-200 hover:bg-red-100">
            <p class="text-sm font-medium text-red-800">Total Tunggakan</p>
            <p class="mt-1 text-2xl font-bold text-red-700">Rp{{ number_format($unpaidTotal, 0, ',', '.') }}</p>
            @if ($pendingDuesPayments > 0)
                <p class="mt-1 text-xs text-red-700">{{ $pendingDuesPayments }} bukti menunggu verifikasi</p>
            @endif
        </a>
    </div>

    <div class="mt-6 rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
        <h2 class="font-semibold text-slate-900">Rekap Surat</h2>
        <div class="mt-3 grid gap-3 sm:grid-cols-4">
            @foreach (\App\Enums\LetterStatus::cases() as $status)
                <div class="rounded-lg bg-slate-50 p-3">
                    <p class="text-xs text-slate-500">{{ $status->label() }}</p>
                    <p class="mt-1 text-xl font-semibold text-slate-800">{{ $lettersByStatus[$status->value] ?? 0 }}</p>
                </div>
            @endforeach
        </div>
    </div>
@endsection

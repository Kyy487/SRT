<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SRT Digital') }} - @yield('title', 'Beranda')</title>
    <x-pwa-head />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 font-sans antialiased text-slate-800">
@php
    $user = auth()->user();
    $rt = config('srt.rt');
    $rw = config('srt.rw');
    $nav = $user->isPengurus()
        ? [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard'],
            ['label' => 'Analitik', 'route' => 'admin.analitik.index', 'pattern' => 'admin.analitik.*'],
            ['label' => 'Verifikasi', 'route' => 'admin.verifikasi.index', 'pattern' => 'admin.verifikasi.*'],
            ['label' => 'Perubahan Data', 'route' => 'admin.perubahan.index', 'pattern' => 'admin.perubahan.*'],
            ['label' => 'Surat', 'route' => 'admin.surat.index', 'pattern' => 'admin.surat.*'],
            ['label' => 'Kependudukan', 'route' => 'admin.kependudukan.index', 'pattern' => 'admin.kependudukan.*'],
            ['label' => 'Iuran', 'route' => 'admin.iuran.index', 'pattern' => 'admin.iuran.*'],
            ['label' => 'Pengaduan', 'route' => 'admin.pengaduan.index', 'pattern' => 'admin.pengaduan.*'],
            ['label' => 'Tamu', 'route' => 'admin.tamu.index', 'pattern' => 'admin.tamu.*'],
            ['label' => 'Kalender', 'route' => 'admin.kalender.index', 'pattern' => 'admin.kalender.*'],
            ['label' => 'Pengumuman', 'route' => 'admin.pengumuman.index', 'pattern' => 'admin.pengumuman.*'],
            ['label' => 'Aktivitas', 'route' => 'admin.aktivitas.index', 'pattern' => 'admin.aktivitas.*'],
        ]
        : [
            ['label' => 'Dashboard', 'route' => 'dashboard', 'pattern' => 'dashboard'],
            ['label' => 'Keluarga', 'route' => 'keluarga.show', 'pattern' => 'keluarga.show'],
            ['label' => 'Perubahan Data', 'route' => 'perubahan.index', 'pattern' => 'perubahan.*'],
            ['label' => 'Surat', 'route' => 'surat.index', 'pattern' => 'surat.*'],
            ['label' => 'Iuran', 'route' => 'iuran.index', 'pattern' => 'iuran.*'],
            ['label' => 'Pengaduan', 'route' => 'pengaduan.index', 'pattern' => 'pengaduan.*'],
            ['label' => 'Tamu', 'route' => 'tamu.index', 'pattern' => 'tamu.*'],
            ['label' => 'Kalender', 'route' => 'kalender', 'pattern' => 'kalender'],
            ['label' => 'Pengumuman', 'route' => 'pengumuman.index', 'pattern' => 'pengumuman.index'],
        ];
@endphp

<header class="bg-emerald-800 text-white">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3">
        <a href="{{ $user->isPengurus() ? route('admin.dashboard') : route('dashboard') }}" class="flex items-center gap-3">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-600 font-bold">RT</span>
            <span class="leading-tight">
                <span class="block text-sm font-semibold">{{ config('app.name', 'SRT Digital') }}</span>
                <span class="block text-xs text-emerald-200">RT {{ $rt }} / RW {{ $rw }}</span>
            </span>
        </a>
        <div class="flex items-center gap-3 text-sm">
            <span class="hidden text-right sm:block">
                <span class="block font-medium">{{ $user->name }}</span>
                <span class="block text-xs text-emerald-200">{{ $user->role->label() }}{{ $user->jabatan ? ' · '.$user->jabatan->label() : '' }}</span>
            </span>
            <a href="{{ route('profile.edit') }}" class="rounded border border-emerald-600 px-3 py-1.5 text-xs hover:bg-emerald-700">Profil</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="rounded bg-emerald-600 px-3 py-1.5 text-xs font-medium hover:bg-emerald-500">Keluar</button>
            </form>
        </div>
    </div>
    <nav class="border-t border-emerald-700/60 bg-emerald-900/30">
        <div class="mx-auto flex max-w-7xl gap-1 overflow-x-auto px-2">
            @foreach ($nav as $item)
                <a href="{{ route($item['route']) }}"
                   class="whitespace-nowrap border-b-2 px-3 py-2 text-sm {{ request()->routeIs($item['pattern']) ? 'border-white text-white' : 'border-transparent text-emerald-200 hover:text-white' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>
    </nav>
</header>

<main class="mx-auto max-w-7xl px-4 py-6">
    <div class="mb-5 flex items-center justify-between">
        <h1 class="text-xl font-semibold text-slate-900">@yield('title', 'Beranda')</h1>
        @yield('actions')
    </div>

    @if (session('status'))
        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>

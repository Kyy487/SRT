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
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">
@php
    $user = auth()->user();
    $rt = config('srt.rt');
    $rw = config('srt.rw');
    $nav = $user->isPengurus()
        ? [
            ['label' => 'Beranda', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'home'],
            ['label' => 'Analitik', 'route' => 'admin.analitik.index', 'pattern' => 'admin.analitik.*', 'icon' => 'chart'],
            ['label' => 'Verifikasi', 'route' => 'admin.verifikasi.index', 'pattern' => 'admin.verifikasi.*', 'icon' => 'check'],
            ['label' => 'Perubahan Data', 'route' => 'admin.perubahan.index', 'pattern' => 'admin.perubahan.*', 'icon' => 'edit'],
            ['label' => 'Surat', 'route' => 'admin.surat.index', 'pattern' => 'admin.surat.*', 'icon' => 'mail'],
            ['label' => 'Kependudukan', 'route' => 'admin.kependudukan.index', 'pattern' => 'admin.kependudukan.*', 'icon' => 'users'],
            ['label' => 'Iuran', 'route' => 'admin.iuran.index', 'pattern' => 'admin.iuran.*', 'icon' => 'wallet'],
            ['label' => 'Pengaduan', 'route' => 'admin.pengaduan.index', 'pattern' => 'admin.pengaduan.*', 'icon' => 'report'],
            ['label' => 'Tamu', 'route' => 'admin.tamu.index', 'pattern' => 'admin.tamu.*', 'icon' => 'guest'],
            ['label' => 'Kalender', 'route' => 'admin.kalender.index', 'pattern' => 'admin.kalender.*', 'icon' => 'calendar'],
            ['label' => 'Pengumuman', 'route' => 'admin.pengumuman.index', 'pattern' => 'admin.pengumuman.*', 'icon' => 'bell'],
            ['label' => 'Aktivitas', 'route' => 'admin.aktivitas.index', 'pattern' => 'admin.aktivitas.*', 'icon' => 'log'],
        ]
        : [
            ['label' => 'Beranda', 'route' => 'dashboard', 'pattern' => 'dashboard', 'icon' => 'home'],
            ['label' => 'Keluarga', 'route' => 'keluarga.show', 'pattern' => 'keluarga.show', 'icon' => 'users'],
            ['label' => 'Perubahan Data', 'route' => 'perubahan.index', 'pattern' => 'perubahan.*', 'icon' => 'edit'],
            ['label' => 'Surat', 'route' => 'surat.index', 'pattern' => 'surat.*', 'icon' => 'mail'],
            ['label' => 'Iuran', 'route' => 'iuran.index', 'pattern' => 'iuran.*', 'icon' => 'wallet'],
            ['label' => 'Pengaduan', 'route' => 'pengaduan.index', 'pattern' => 'pengaduan.*', 'icon' => 'report'],
            ['label' => 'Tamu', 'route' => 'tamu.index', 'pattern' => 'tamu.*', 'icon' => 'guest'],
            ['label' => 'Kalender', 'route' => 'kalender', 'pattern' => 'kalender', 'icon' => 'calendar'],
            ['label' => 'Pengumuman', 'route' => 'pengumuman.index', 'pattern' => 'pengumuman.index', 'icon' => 'bell'],
        ];
    $mobileKeys = $user->isPengurus()
        ? ['admin.dashboard', 'admin.verifikasi.index', 'admin.surat.index', 'admin.iuran.index']
        : ['dashboard', 'surat.index', 'iuran.index', 'pengaduan.index'];
    $mobileNav = collect($nav)->filter(fn ($item) => in_array($item['route'], $mobileKeys, true))->values();
    $homeRoute = $user->isPengurus() ? route('admin.dashboard') : route('dashboard');
    $icons = [
        'home' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />',
        'chart' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />',
        'check' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />',
        'edit' => '<path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zM19.5 7.125L16.862 4.487M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />',
        'mail' => '<path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />',
        'users' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />',
        'wallet' => '<path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 00-2.25-2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 003 12m18 0v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 9m18 0V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v3" />',
        'report' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008zM10.29 3.86l-7.5 13A1.125 1.125 0 003.75 18.75h16.5a1.125 1.125 0 00.96-1.89l-7.5-13a1.125 1.125 0 00-1.92 0z" />',
        'guest' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />',
        'calendar' => '<path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />',
        'bell' => '<path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />',
        'log' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />',
        'menu' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />',
    ];
@endphp

<div x-data="{ menuOpen: false }" class="min-h-screen">
    <header class="sticky top-0 z-30 border-b border-emerald-900/10 bg-emerald-800 text-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-3">
            <a href="{{ $homeRoute }}" class="flex min-w-0 items-center gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-700 text-sm font-bold tracking-wide">RT</span>
                <span class="min-w-0 leading-tight">
                    <span class="block truncate text-base font-semibold">{{ config('app.name', 'SRT Digital') }}</span>
                    <span class="block text-xs text-emerald-100">RT {{ $rt }} / RW {{ $rw }}</span>
                </span>
            </a>
            <div class="flex items-center gap-2">
                <div class="hidden text-right sm:block">
                    <p class="text-sm font-medium text-white">{{ $user->name }}</p>
                    <p class="text-xs text-emerald-100">{{ $user->role->label() }}{{ $user->jabatan ? ' · '.$user->jabatan->label() : '' }}</p>
                </div>
                <a href="{{ route('profile.edit') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-emerald-600/80 px-3 text-sm font-medium text-white transition hover:bg-emerald-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/70">
                    Profil
                </a>
                <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                    @csrf
                    <button class="inline-flex min-h-[44px] items-center rounded-lg bg-white/10 px-3 text-sm font-medium text-white transition hover:bg-white/15 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/70">Keluar</button>
                </form>
            </div>
        </div>
        <nav class="hidden border-t border-emerald-700/60 bg-emerald-900/20 lg:block">
            <div class="mx-auto flex max-w-7xl gap-1 overflow-x-auto px-4">
                @foreach ($nav as $item)
                    <a href="{{ route($item['route']) }}"
                       class="inline-flex min-h-[44px] items-center whitespace-nowrap border-b-2 px-3 text-sm font-medium transition {{ request()->routeIs($item['pattern']) ? 'border-white text-white' : 'border-transparent text-emerald-100 hover:text-white' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
        </nav>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-5 pb-28 sm:px-6 lg:py-6 lg:pb-8">
        <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-emerald-800">SRT Digital</p>
                <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">@yield('title', 'Beranda')</h1>
            </div>
            <div class="flex shrink-0 items-center gap-2">
                @yield('actions')
            </div>
        </div>

        @if (session('status'))
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <p class="font-medium">Periksa kembali data yang diisi.</p>
                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <nav class="fixed inset-x-0 bottom-0 z-40 border-t border-slate-200 bg-white/95 backdrop-blur lg:hidden" aria-label="Navigasi utama">
        <div class="mx-auto grid max-w-lg grid-cols-5 gap-1 px-2 pb-[calc(env(safe-area-inset-bottom)+0.35rem)] pt-2">
            @foreach ($mobileNav as $item)
                @php $active = request()->routeIs($item['pattern']); @endphp
                <a href="{{ route($item['route']) }}" class="flex min-h-[52px] flex-col items-center justify-center gap-1 rounded-xl px-1 text-[11px] font-medium {{ $active ? 'bg-emerald-50 text-emerald-800' : 'text-slate-500 hover:text-slate-800' }}" @if($active) aria-current="page" @endif>
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">{!! $icons[$item['icon']] ?? $icons['home'] !!}</svg>
                    <span class="truncate">{{ $item['label'] }}</span>
                </a>
            @endforeach
            <button type="button" @click="menuOpen = true" class="flex min-h-[52px] flex-col items-center justify-center gap-1 rounded-xl px-1 text-[11px] font-medium {{ request()->routeIs(collect($nav)->pluck('pattern')->all()) && !request()->routeIs(collect($mobileNav)->pluck('pattern')->all()) ? 'bg-emerald-50 text-emerald-800' : 'text-slate-500 hover:text-slate-800' }}" aria-haspopup="dialog" aria-controls="mobile-menu" :aria-expanded="menuOpen.toString()">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">{!! $icons['menu'] !!}</svg>
                <span>Menu</span>
            </button>
        </div>
    </nav>

    <div x-cloak x-show="menuOpen" class="fixed inset-0 z-50 lg:hidden" id="mobile-menu" role="dialog" aria-modal="true" aria-label="Menu layanan">
        <div x-show="menuOpen" x-transition.opacity class="absolute inset-0 bg-slate-900/40" @click="menuOpen = false"></div>
        <div x-show="menuOpen" x-transition class="absolute inset-x-0 bottom-0 max-h-[85vh] overflow-y-auto rounded-t-2xl bg-white px-4 pb-[calc(env(safe-area-inset-bottom)+1rem)] pt-3 shadow-xl">
            <div class="mx-auto mb-3 h-1.5 w-12 rounded-full bg-slate-200"></div>
            <div class="mb-4 flex items-start justify-between gap-3">
                <div>
                    <p class="text-base font-semibold text-slate-900">Menu Layanan</p>
                    <p class="mt-0.5 text-sm text-slate-500">{{ $user->name }} · {{ $user->role->label() }}</p>
                </div>
                <button type="button" @click="menuOpen = false" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600">
                    <span class="sr-only">Tutup menu</span>
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            <div class="grid grid-cols-2 gap-2">
                @foreach ($nav as $item)
                    @php $active = request()->routeIs($item['pattern']); @endphp
                    <a href="{{ route($item['route']) }}" class="flex min-h-[52px] items-center gap-3 rounded-xl border px-3 py-2 text-sm font-medium {{ $active ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">{!! $icons[$item['icon']] ?? $icons['home'] !!}</svg>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </div>
            <div class="mt-4 grid grid-cols-2 gap-2 border-t border-slate-100 pt-4">
                <a href="{{ route('profile.edit') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-slate-200 px-3 text-sm font-medium text-slate-700 hover:bg-slate-50">Profil</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="inline-flex min-h-[44px] w-full items-center justify-center rounded-xl bg-slate-100 px-3 text-sm font-medium text-slate-700 hover:bg-slate-200">Keluar</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>

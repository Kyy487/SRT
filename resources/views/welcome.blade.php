<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'SRT Digital') }} — RT {{ config('srt.rt') }} / RW {{ config('srt.rw') }}</title>
        <x-pwa-head />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            ::selection {
                background-color: #fecdd3;
                color: #4c0519;
                text-shadow: none;
            }
        </style>
    </head>
    <body class="min-h-screen bg-[#fff1f2] font-mono font-medium text-[#4c0519] antialiased">
        <!-- Top Bar Navigasi -->
        <header class="sticky top-0 z-30 border-b border-[#9f1239]/25 bg-[#831843] text-white">
            <div class="mx-auto flex h-14 max-w-5xl items-center justify-between px-4 sm:px-6">
                <a href="/" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg border border-white/25 bg-[#e11d48] text-xs font-bold tracking-wider text-white">
                        RT
                    </span>
                    <div class="leading-tight">
                        <span class="block text-sm font-bold text-white">{{ config('app.name', 'SRT Digital') }}</span>
                        <span class="block text-[10px] text-[#fecdd3]">RT {{ config('srt.rt') }} / RW {{ config('srt.rw') }}</span>
                    </div>
                </a>

                @if (Route::has('login'))
                    <nav class="flex items-center gap-2">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex min-h-[38px] items-center rounded-lg bg-[#e11d48] px-3.5 text-xs font-semibold uppercase tracking-wider text-white transition hover:bg-[#be123c]">
                                Buka Dashboard →
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex min-h-[38px] items-center rounded-lg border border-white/25 bg-white/10 px-3.5 text-xs font-semibold text-white transition hover:bg-white/20">
                                Masuk
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-flex min-h-[38px] items-center rounded-lg bg-[#e11d48] px-3.5 text-xs font-semibold text-white transition hover:bg-[#be123c]">
                                    Daftar
                                </a>
                            @endif
                        @endauth
                    </nav>
                @endif
            </div>
        </header>

        <main class="mx-auto max-w-5xl px-4 py-8 sm:px-6 sm:py-12">
            <!-- Hero Section -->
            <section class="overflow-hidden rounded-lg border border-[#9f1239]/30 bg-white shadow-2xs">
                <div class="grid gap-6 p-6 sm:p-8 lg:grid-cols-12 lg:items-center">
                    <div class="lg:col-span-7">
                        <span class="inline-block rounded bg-[#fecdd3] px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
                            LAYANAN ADMINISTRASI WARGA DIGITAL
                        </span>
                        <h1 class="mt-3 text-2xl font-bold tracking-tight text-[#4c0519] sm:text-3xl">
                            Urus Surat, Iuran &amp; Info Lingkungan RT {{ config('srt.rt') }} / RW {{ config('srt.rw') }} dari HP.
                        </h1>
                        <p class="mt-3 text-xs leading-6 text-[#4c0519]/80 sm:text-sm">
                            Tidak perlu antre atau bolak-balik ke rumah pengurus. Ajukan surat pengantar, unggah bukti iuran kas RT, lapor tamu menginap, dan pantau pengumuman warga dalam satu pintu.
                        </p>

                        <div class="mt-6 flex flex-col gap-2.5 sm:flex-row">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#e11d48] px-5 text-xs font-semibold uppercase tracking-wider text-white transition hover:bg-[#be123c]">
                                    Masuk ke Dashboard →
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#e11d48] px-5 text-xs font-semibold uppercase tracking-wider text-white transition hover:bg-[#be123c]">
                                    Masuk Akun Warga / Pengurus →
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-[#fff1f2] px-5 text-xs font-semibold uppercase tracking-wider text-[#831843] transition hover:bg-[#fecdd3]/60">
                                        Daftar / Gabung KK
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>

                    <!-- Panel Ringkasan Status Sistem -->
                    <div class="rounded-lg border border-[#9f1239]/25 bg-[#fff1f2]/70 p-4 sm:p-5 lg:col-span-5">
                        <div class="flex items-center justify-between border-b border-[#9f1239]/15 pb-3">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#831843]">Info Wilayah</span>
                            <span class="inline-flex items-center gap-1.5 rounded bg-[#059669]/15 px-2 py-0.5 text-[10px] font-bold text-[#059669]">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#059669]"></span> AKTIF 24 JAM
                            </span>
                        </div>
                        <dl class="mt-3 space-y-2.5 text-xs">
                            <div class="flex items-center justify-between">
                                <dt class="text-[#4c0519]/70">Wilayah</dt>
                                <dd class="font-bold text-[#4c0519]">RT {{ config('srt.rt') }} / RW {{ config('srt.rw') }}</dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="text-[#4c0519]/70">Metode Login</dt>
                                <dd class="font-semibold text-[#831843]">Email atau No. KK + NIK</dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="text-[#4c0519]/70">Dokumen Surat</dt>
                                <dd class="font-semibold text-[#4c0519]">Cetak PDF Resmi RT</dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="text-[#4c0519]/70">Transparansi Kas</dt>
                                <dd class="font-semibold text-[#4c0519]">Rekap Iuran Terverifikasi</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </section>

            <!-- 4 Fitur Utama Layanan Warga -->
            <section class="mt-6">
                <p class="mb-3 px-0.5 text-[11px] font-semibold uppercase tracking-wider text-[#831843]">Layanan Utama Warga</p>
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#fecdd3] text-xs font-bold text-[#e11d48]">01</span>
                        <h2 class="mt-3 text-sm font-bold text-[#4c0519]">Surat Pengantar</h2>
                        <p class="mt-1 text-xs leading-5 text-[#4c0519]/75">Ajukan surat domisili, SKTM, atau pengantar KTP/KK secara online dan pantau statusnya.</p>
                    </div>

                    <div class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#fecdd3] text-xs font-bold text-[#e11d48]">02</span>
                        <h2 class="mt-3 text-sm font-bold text-[#4c0519]">Iuran &amp; Kas RT</h2>
                        <p class="mt-1 text-xs leading-5 text-[#4c0519]/75">Cek tagihan iuran bulanan keluarga, unggah bukti transfer, dan unduh bukti lunas.</p>
                    </div>

                    <div class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#fecdd3] text-xs font-bold text-[#e11d48]">03</span>
                        <h2 class="mt-3 text-sm font-bold text-[#4c0519]">Data Keluarga</h2>
                        <p class="mt-1 text-xs leading-5 text-[#4c0519]/75">Kelola data anggota Kartu Keluarga dan ajukan pembaruan data kependudukan.</p>
                    </div>

                    <div class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#fecdd3] text-xs font-bold text-[#e11d48]">04</span>
                        <h2 class="mt-3 text-sm font-bold text-[#4c0519]">Pengaduan &amp; Tamu</h2>
                        <p class="mt-1 text-xs leading-5 text-[#4c0519]/75">Laporkan tamu wajib lapor 1x24 jam serta sampaikan aspirasi lingkungan ke pengurus.</p>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-[#9f1239]/15 bg-white/70 py-5">
            <div class="mx-auto flex max-w-5xl flex-col items-center justify-between gap-2 px-4 text-[11px] text-[#831843]/80 sm:flex-row sm:px-6">
                <span>{{ config('app.name', 'SRT Digital') }} — RT {{ config('srt.rt') }} / RW {{ config('srt.rw') }}</span>
                <span>Sistem Layanan Administrasi &amp; Kependudukan Warga</span>
            </div>
        </footer>
    </body>
</html>
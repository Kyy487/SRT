<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SRT Digital') }}</title>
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
        <div class="flex min-h-screen flex-col justify-center px-4 py-6 sm:px-6">
            <div class="mx-auto w-full max-w-md">
                <!-- Kartu Utama dengan Header Rose Tua Terintegrasi -->
                <div class="overflow-hidden rounded-lg border border-[#9f1239]/30 bg-white shadow-sm">
                    <!-- Banner Identitas Aplikasi di Atas Kartu -->
                    <div class="border-b border-[#9f1239]/25 bg-[#831843] px-5 py-4 text-white">
                        <a href="/" class="flex items-center justify-between gap-3 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#fecdd3]">
                            <div class="flex items-center gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-white/25 bg-[#e11d48] text-sm font-bold tracking-wide text-white shadow-2xs">
                                    RT
                                </span>
                                <div class="leading-tight">
                                    <span class="block text-sm font-bold text-white">{{ config('app.name', 'SRT Digital') }}</span>
                                    <span class="block text-[11px] text-[#fecdd3]">Portal Layanan Warga</span>
                                </div>
                            </div>
                            <span class="rounded border border-white/20 bg-white/10 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider text-[#fecdd3]">
                                RT {{ config('srt.rt') }} / RW {{ config('srt.rw') }}
                            </span>
                        </a>
                    </div>

                    <!-- Isi Form (Login / Register / Reset Password) -->
                    <div class="px-5 py-5 sm:px-6">
                        {{ $slot }}
                    </div>
                </div>

                <!-- Footer Ringkas -->
                <div class="mt-4 flex items-center justify-between px-1 text-[11px] text-[#831843]/80">
                    <span>Sistem Administrasi RT</span>
                    <span>RT {{ config('srt.rt') }} / RW {{ config('srt.rw') }}</span>
                </div>
            </div>
        </div>
    </body>
</html>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SRT Digital') }}</title>
        <x-pwa-head />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">
        <div class="flex min-h-screen flex-col justify-center px-4 py-8 sm:px-6">
            <div class="mx-auto w-full max-w-md">
                <a href="/" class="mx-auto flex w-fit items-center gap-3 rounded-2xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600 focus-visible:ring-offset-2">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-800 text-sm font-bold tracking-wide text-white shadow-sm">RT</span>
                    <span class="leading-tight">
                        <span class="block text-base font-semibold text-slate-900">{{ config('app.name', 'SRT Digital') }}</span>
                        <span class="block text-sm text-slate-500">RT {{ config('srt.rt') }} / RW {{ config('srt.rw') }}</span>
                    </span>
                </a>

                <div class="mt-6 rounded-2xl border border-slate-200 bg-white px-5 py-6 shadow-sm sm:px-6">
                    {{ $slot }}
                </div>
                <p class="mt-4 text-center text-xs text-slate-500">Layanan administrasi warga RT {{ config('srt.rt') }} / RW {{ config('srt.rw') }}.</p>
            </div>
        </div>
    </body>
</html>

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
    <body class="font-mono font-medium antialiased bg-[#fff1f2] text-[#4c0519]">
        <div class="min-h-screen flex flex-col pb-24 sm:pb-8">
            @include('layouts.navigation')

            @isset($header)
                <header class="border-b border-[#9f1239]/25 bg-white">
                    <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8 flex items-center justify-between gap-2">
                        <div>
                            <span class="inline-block rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#831843] mb-1">
                                SRT DIGITAL · RT 01 / RW 10
                            </span>
                            <div class="text-base font-semibold text-[#4c0519]">
                                {{ $header }}
                            </div>
                        </div>
                    </div>
                </header>
            @endisset

            <main class="flex-1 w-full mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
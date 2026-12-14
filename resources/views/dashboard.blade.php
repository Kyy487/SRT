<x-app-layout>
    <x-slot name="header">
        <h2 class="text-lg font-bold tracking-tight text-[#4c0519]">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white p-5 shadow-2xs">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                    <div>
                        <span class="inline-block rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
                            SESI AKTIF
                        </span>
                        <p class="mt-2 text-sm font-semibold text-[#4c0519]">
                            Selamat datang kembali, {{ auth()->user()->name ?? 'Warga' }}!
                        </p>
                        <p class="mt-0.5 text-xs text-[#4c0519]/75">
                            Silakan pilih portal layanan sesuai peran akun Anda di RT {{ config('srt.rt') }} / RW {{ config('srt.rw') }}.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @if (auth()->user()?->canAccessAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex min-h-[42px] items-center justify-center rounded-lg bg-[#e11d48] px-4 text-xs font-semibold uppercase tracking-wider text-white transition hover:bg-[#be123c]">
                                Portal Pengurus →
                            </a>
                        @else
                            <a href="{{ route('warga.dashboard') }}" class="inline-flex min-h-[42px] items-center justify-center rounded-lg bg-[#e11d48] px-4 text-xs font-semibold uppercase tracking-wider text-white transition hover:bg-[#be123c]">
                                Portal Warga →
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-[#9f1239]/30 bg-[#831843] text-white shadow-sm">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-14 justify-between items-center">
            <!-- Logo & Nama Aplikasi -->
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#fecdd3]">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#e11d48] border border-white/25 text-xs font-bold text-white shadow-xs">
                        RT
                    </span>
                    <div class="leading-tight">
                        <span class="block text-sm font-semibold text-white">{{ config('app.name', 'SRT Digital') }}</span>
                        <span class="block text-[10px] text-[#fecdd3]">Sistem Layanan Warga</span>
                    </div>
                </a>

                <!-- Menu Desktop -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'border-[#fecdd3] text-white' : 'border-transparent text-[#fecdd3]/80 hover:text-white' }}">
                        Beranda
                    </a>
                    <a href="{{ route('profile.edit') }}" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition {{ request()->routeIs('profile.*') ? 'border-[#fecdd3] text-white' : 'border-transparent text-[#fecdd3]/80 hover:text-white' }}">
                        Profil
                    </a>
                </div>
            </div>

            <!-- Dropdown Desktop -->
            <div class="hidden sm:ms-6 sm:flex sm:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex min-h-[40px] items-center rounded-lg border border-white/20 bg-[#e11d48] px-3 py-1.5 text-xs font-medium text-white transition hover:bg-[#be123c] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#fecdd3]">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profil
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Badge User di Mobile -->
            <div class="flex items-center sm:hidden">
                <span class="rounded border border-white/25 bg-[#e11d48] px-2.5 py-1 text-[11px] font-medium text-white">
                    {{ Str::limit(Auth::user()->name, 14) }}
                </span>
            </div>
        </div>
    </div>

    <!-- Bottom Navigation Bar (Khusus Tampilan HP) -->
    <div class="fixed bottom-0 inset-x-0 z-50 border-t-2 border-[#9f1239] bg-white shadow-[0_-4px_12px_rgba(76,5,25,0.08)] sm:hidden">
        <div class="grid grid-cols-3 h-16">
            <a href="{{ route('dashboard') }}" class="flex flex-col items-center justify-center gap-1 text-xs font-medium transition duration-150 {{ request()->routeIs('dashboard') ? 'bg-[#fecdd3]/60 text-[#e11d48] font-semibold border-t-2 border-[#e11d48]' : 'text-[#4c0519]/70 hover:bg-[#fff1f2] hover:text-[#4c0519]' }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>Beranda</span>
            </a>

            <a href="{{ route('profile.edit') }}" class="flex flex-col items-center justify-center gap-1 text-xs font-medium transition duration-150 {{ request()->routeIs('profile.*') ? 'bg-[#fecdd3]/60 text-[#e11d48] font-semibold border-t-2 border-[#e11d48]' : 'text-[#4c0519]/70 hover:bg-[#fff1f2] hover:text-[#4c0519]' }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span>Profil</span>
            </a>

            <form method="POST" action="{{ route('logout') }}" class="flex">
                @csrf
                <button type="submit" class="flex w-full flex-col items-center justify-center gap-1 text-xs font-medium text-[#DC2626] transition duration-150 hover:bg-[#fecdd3]/40">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>
</nav>
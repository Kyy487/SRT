<x-guest-layout>
    <div class="mb-4 border-b border-[#9f1239]/15 pb-3">
        <span class="inline-block rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
            KONFIRMASI KEAMANAN
        </span>
        <h1 class="mt-1.5 text-lg font-bold tracking-tight text-[#4c0519]">Konfirmasi Kata Sandi</h1>
        <p class="mt-0.5 text-xs leading-relaxed text-[#4c0519]/75">
            Ini adalah area aman aplikasi. Silakan konfirmasi kata sandi Anda sebelum melanjutkan.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-3">
        @csrf

        <!-- Password -->
        <div>
            <label for="password" class="block text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                Kata Sandi
            </label>
            <input id="password" name="password" type="password"
                   placeholder="••••••••" required autocomplete="current-password"
                   class="mt-1.5 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-medium text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div class="pt-1">
            <button type="submit"
                    class="inline-flex min-h-[40px] w-full items-center justify-center rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c]">
                Konfirmasi Kata Sandi →
            </button>
        </div>
    </form>
</x-guest-layout>
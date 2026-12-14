<x-guest-layout>
    <div class="mb-4 border-b border-[#9f1239]/15 pb-3">
        <span class="inline-block rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
            PEMULIHAN AKUN
        </span>
        <h1 class="mt-1.5 text-lg font-bold tracking-tight text-[#4c0519]">Lupa Kata Sandi</h1>
        <p class="mt-0.5 text-xs leading-relaxed text-[#4c0519]/75">
            Masukkan alamat email akun SRT Anda. Kami akan mengirimkan tautan untuk mengatur ulang kata sandi baru.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-3" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-3">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                Alamat Email
            </label>
            <input id="email" name="email" type="email" value="{{ old('email') }}"
                   placeholder="nama@email.com" required autofocus
                   class="mt-1.5 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-medium text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div class="pt-1">
            <button type="submit"
                    class="inline-flex min-h-[40px] w-full items-center justify-center rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c]">
                Kirim Tautan Reset Sandi →
            </button>
        </div>
    </form>

    <div class="mt-4 text-center">
        <a href="{{ route('login') }}" class="inline-flex min-h-[36px] items-center text-xs font-semibold text-[#e11d48] hover:text-[#be123c] hover:underline">
            ← Kembali ke Halaman Masuk
        </a>
    </div>
</x-guest-layout>
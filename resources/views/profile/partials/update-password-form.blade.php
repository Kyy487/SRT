<section>
    <form method="post" action="{{ route('password.update') }}" class="space-y-3.5">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">
                Kata Sandi Saat Ini
            </label>
            <input id="update_password_current_password" name="current_password" type="password"
                   placeholder="Masukkan kata sandi lama..."
                   autocomplete="current-password"
                   class="mt-1.5 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-medium text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1" />
        </div>

        <div>
            <label for="update_password_password" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">
                Kata Sandi Baru
            </label>
            <input id="update_password_password" name="password" type="password"
                   placeholder="Minimal 8 karakter..."
                   autocomplete="new-password"
                   class="mt-1.5 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-medium text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">
                Konfirmasi Kata Sandi Baru
            </label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password"
                   placeholder="Ulangi kata sandi baru..."
                   autocomplete="new-password"
                   class="mt-1.5 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-medium text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1" />
        </div>

        <div class="flex flex-wrap items-center gap-3 pt-1">
            <button type="submit"
                    class="inline-flex min-h-[40px] w-full items-center justify-center rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c] sm:w-auto">
                Simpan Kata Sandi
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="rounded bg-[#059669]/10 px-2.5 py-1 text-xs font-semibold text-[#059669]"
                >
                    ✓ Kata sandi berhasil diperbarui.
                </p>
            @endif
        </div>
    </form>
</section>
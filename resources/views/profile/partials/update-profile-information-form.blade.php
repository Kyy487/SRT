<section>
    <form method="post" action="{{ route('profile.update') }}" class="space-y-3.5">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">
                Nama Lengkap
            </label>
            <input id="name" name="name" type="text"
                   value="{{ old('name', $user->name) }}"
                   required autofocus autocomplete="name"
                   class="mt-1.5 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-medium text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
            <x-input-error class="mt-1" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">
                Alamat Email
            </label>
            <input id="email" name="email" type="email"
                   value="{{ old('email', $user->email) }}"
                   required autocomplete="username"
                   class="mt-1.5 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-medium text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
            <x-input-error class="mt-1" :messages="$errors->get('email')" />
        </div>

        <div class="flex flex-wrap items-center gap-3 pt-1">
            <button type="submit"
                    class="inline-flex min-h-[40px] w-full items-center justify-center rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c] sm:w-auto">
                Simpan Perubahan
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }"
                   x-show="show"
                   x-transition
                   x-init="setTimeout(() => show = false, 2500)"
                   class="rounded bg-[#059669]/10 px-2.5 py-1 text-xs font-semibold text-[#059669]">
                    ✓ Tersimpan.
                </p>
            @endif
        </div>
    </form>
</section>
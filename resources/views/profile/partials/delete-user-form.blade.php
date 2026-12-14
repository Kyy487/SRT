<section class="space-y-4">
    <header>
        <h2 class="text-xs font-bold uppercase tracking-wider text-[#831843]">
            Hapus Akun Permanen
        </h2>

        <p class="mt-1 text-xs leading-relaxed text-[#4c0519]/75">
            Setelah akun dihapus, seluruh riwayat pengajuan, laporan, dan data terkait akan dihapus secara permanen. Pastikan Anda telah menyimpan dokumen penting sebelum melanjutkan.
        </p>
    </header>

    <button
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="inline-flex min-h-[42px] items-center justify-center rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c]"
    >
        Hapus Akun
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="overflow-hidden rounded-lg bg-white font-mono">
            @csrf
            @method('delete')

            <div class="border-b border-[#e11d48]/20 bg-[#fecdd3]/40 px-5 py-3.5">
                <span class="block text-[10px] font-semibold uppercase tracking-wider text-[#e11d48]">KONFIRMASI TINDAKAN BERBAHAYA</span>
                <h2 class="mt-0.5 text-sm font-bold text-[#831843]">
                    Yakin Ingin Menghapus Akun?
                </h2>
            </div>

            <div class="p-5">
                <p class="text-xs leading-relaxed text-[#4c0519]/80">
                    Seluruh data akun Anda akan terhapus permanen dan tidak dapat dipulihkan. Masukkan kata sandi akun Anda untuk mengonfirmasi penghapusan.
                </p>

                <div class="mt-4">
                    <x-input-label for="password" value="Kata Sandi" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />

                    <x-text-input
                        id="password"
                        name="password"
                        type="password"
                        class="mt-1.5 block min-h-[42px] w-full text-xs"
                        placeholder="Masukkan kata sandi Anda..."
                    />

                    <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1.5" />
                </div>

                <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button
                        type="button"
                        x-on:click="$dispatch('close')"
                        class="inline-flex min-h-[42px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-wider text-[#831843] transition hover:bg-[#fecdd3]/40"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="inline-flex min-h-[42px] items-center justify-center rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c]"
                    >
                        Ya, Hapus Permanen
                    </button>
                </div>
            </div>
        </form>
    </x-modal>
</section>
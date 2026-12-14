<x-guest-layout>
    <div class="mb-4 border-b border-[#9f1239]/15 pb-3">
        <span class="inline-block rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
            VERIFIKASI EMAIL
        </span>
        <h1 class="mt-1.5 text-lg font-bold tracking-tight text-[#4c0519]">Verifikasi Alamat Email</h1>
        <p class="mt-0.5 text-xs leading-relaxed text-[#4c0519]/75">
            Terima kasih sudah mendaftar! Sebelum mulai menggunakan akun, silakan verifikasi alamat email Anda melalui tautan yang baru saja kami kirimkan. Jika belum menerima email, kami siap mengirimkan ulang.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-3 rounded-lg bg-[#059669]/10 px-3 py-2 text-xs font-semibold text-[#059669]">
            ✓ Tautan verifikasi baru telah dikirimkan ke alamat email yang Anda gunakan saat pendaftaran.
        </div>
    @endif

    <div class="space-y-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <button type="submit"
                    class="inline-flex min-h-[40px] w-full items-center justify-center rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c]">
                Kirim Ulang Email Verifikasi →
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf

            <button type="submit"
                    class="inline-flex min-h-[36px] items-center justify-center rounded-md px-3 text-xs font-semibold text-[#831843] transition hover:text-[#e11d48] hover:underline">
                Keluar dari Akun
            </button>
        </form>
    </div>
</x-guest-layout>
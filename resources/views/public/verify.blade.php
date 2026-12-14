<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Surat - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-[#fff1f2] p-4 font-mono text-[#4c0519] antialiased">
    <div class="mx-auto flex min-h-[calc(100vh-2rem)] w-full max-w-lg items-center justify-center">
        <div class="w-full overflow-hidden rounded-lg border border-[#9f1239]/30 bg-white shadow-2xs">
            <!-- Header Resmi Validasi -->
            <div class="border-b border-[#9f1239]/15 bg-[#831843] px-6 py-5 text-center text-white">
                <span class="inline-block rounded bg-[#fecdd3] px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#831843]">
                    SRT DIGITAL · RT {{ config('srt.rt') }} / RW {{ config('srt.rw') }}
                </span>

                <div class="mt-4 flex justify-center">
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-lg {{ $letter ? 'bg-[#059669] text-white' : 'bg-[#e11d48] text-white' }} text-xl font-bold shadow-2xs">
                        {{ $letter ? '✓' : '!' }}
                    </span>
                </div>

                <h1 class="mt-3 text-base font-bold uppercase tracking-wide sm:text-lg">
                    {{ $letter ? 'Dokumen Terverifikasi Sah' : 'Dokumen Tidak Ditemukan' }}
                </h1>
                <p class="mt-1 text-xs text-[#fecdd3]">
                    {{ $letter ? 'Tanda tangan elektronik & nomor registrasi valid' : 'Kode verifikasi tidak terdaftar di sistem RT' }}
                </p>
            </div>

            <!-- Isi Rincian Dokumen -->
            <div class="p-5 sm:p-6">
                @if ($letter)
                    <dl class="divide-y divide-[#9f1239]/15 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2]/40 px-4 text-xs">
                        <div class="flex items-start justify-between gap-4 py-3">
                            <dt class="shrink-0 text-[11px] font-semibold uppercase tracking-wider text-[#831843]">Nomor Surat</dt>
                            <dd class="text-right font-bold text-[#4c0519]">{{ $letter->letter_number }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4 py-3">
                            <dt class="shrink-0 text-[11px] font-semibold uppercase tracking-wider text-[#831843]">Jenis Surat</dt>
                            <dd class="text-right font-semibold text-[#4c0519]">{{ $letter->letter_type->label() }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4 py-3">
                            <dt class="shrink-0 text-[11px] font-semibold uppercase tracking-wider text-[#831843]">Atas Nama</dt>
                            <dd class="text-right font-bold text-[#4c0519]">{{ $letter->member?->full_name ?? $letter->user->name }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4 py-3">
                            <dt class="shrink-0 text-[11px] font-semibold uppercase tracking-wider text-[#831843]">Tanggal Terbit</dt>
                            <dd class="text-right font-semibold text-[#4c0519]">{{ $letter->approved_at?->translatedFormat('d F Y') }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4 py-3">
                            <dt class="shrink-0 text-[11px] font-semibold uppercase tracking-wider text-[#831843]">Penandatangan</dt>
                            <dd class="text-right font-bold text-[#831843]">{{ $letter->approver?->name }}</dd>
                        </div>
                    </dl>
                @else
                    <div class="rounded-lg border border-[#e11d48]/30 bg-[#fecdd3]/30 px-4 py-4 text-center text-xs leading-6 text-[#831843]">
                        Surat dengan kode verifikasi ini tidak ditemukan, belum diterbitkan, atau telah dibatalkan oleh pengurus RT.
                    </div>
                @endif

                <p class="mt-5 border-t border-[#9f1239]/15 pt-4 text-center text-[11px] leading-5 text-[#831843]/80">
                    Halaman resmi ini digunakan untuk memeriksa keaslian surat pengantar yang diterbitkan melalui sistem SRT Digital.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
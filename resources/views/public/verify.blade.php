<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Surat - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-slate-50 p-4 font-sans text-slate-800 antialiased">
    <div class="mx-auto flex min-h-[calc(100vh-2rem)] w-full max-w-lg items-center justify-center">
        <div class="w-full rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="mb-6 text-center">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-full {{ $letter ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }} text-xl font-semibold">
                    {{ $letter ? '✓' : '!' }}
                </span>
                <p class="mt-4 text-sm font-semibold text-emerald-800">SRT Digital</p>
                <h1 class="mt-1 text-xl font-semibold text-slate-900">
                    {{ $letter ? 'Dokumen Terverifikasi' : 'Dokumen Tidak Ditemukan' }}
                </h1>
                <p class="mt-2 text-sm text-slate-600">
                    RT {{ config('srt.rt') }} / RW {{ config('srt.rw') }}
                </p>
            </div>

            @if ($letter)
                <dl class="divide-y divide-slate-100 text-sm">
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">Nomor Surat</dt>
                        <dd class="text-right font-mono font-medium text-slate-900">{{ $letter->letter_number }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">Jenis Surat</dt>
                        <dd class="text-right text-slate-900">{{ $letter->letter_type->label() }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">Atas Nama</dt>
                        <dd class="text-right text-slate-900">{{ $letter->member?->full_name ?? $letter->user->name }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">Tanggal Terbit</dt>
                        <dd class="text-right text-slate-900">{{ $letter->approved_at?->translatedFormat('d F Y') }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">Penandatangan</dt>
                        <dd class="text-right text-slate-900">{{ $letter->approver?->name }}</dd>
                    </div>
                </dl>
            @else
                <p class="rounded-xl bg-slate-50 px-4 py-4 text-center text-sm leading-6 text-slate-600">
                    Surat dengan kode verifikasi ini tidak ditemukan atau belum diterbitkan.
                </p>
            @endif

            <p class="mt-6 text-center text-xs leading-5 text-slate-500">
                Halaman ini dipakai untuk memeriksa keaslian surat.
            </p>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Surat — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-100 p-4 font-sans text-slate-800">
    <div class="w-full max-w-lg rounded-2xl bg-white p-8 shadow-sm ring-1 ring-slate-200">
        <div class="mb-6 text-center">
            <span class="inline-flex h-12 w-12 items-center justify-center rounded-full {{ $letter ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }} text-2xl">
                {{ $letter ? '✓' : '✕' }}
            </span>
            <h1 class="mt-3 text-lg font-semibold">
                {{ $letter ? 'Dokumen Terverifikasi' : 'Dokumen Tidak Ditemukan' }}
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                RT {{ config('srt.rt') }} / RW {{ config('srt.rw') }} — {{ config('app.name') }}
            </p>
        </div>

        @if ($letter)
            <dl class="divide-y divide-slate-100 text-sm">
                <div class="flex justify-between py-2">
                    <dt class="text-slate-500">Nomor Surat</dt>
                    <dd class="font-mono font-medium">{{ $letter->letter_number }}</dd>
                </div>
                <div class="flex justify-between py-2">
                    <dt class="text-slate-500">Jenis Surat</dt>
                    <dd class="text-right">{{ $letter->letter_type->label() }}</dd>
                </div>
                <div class="flex justify-between py-2">
                    <dt class="text-slate-500">Atas Nama</dt>
                    <dd class="text-right">{{ $letter->member?->full_name ?? $letter->user->name }}</dd>
                </div>
                <div class="flex justify-between py-2">
                    <dt class="text-slate-500">Tanggal Terbit</dt>
                    <dd>{{ $letter->approved_at?->translatedFormat('d F Y') }}</dd>
                </div>
                <div class="flex justify-between py-2">
                    <dt class="text-slate-500">Penandatangan</dt>
                    <dd class="text-right">{{ $letter->approver?->name }}</dd>
                </div>
            </dl>
        @else
            <p class="text-center text-sm text-slate-600">
                Surat dengan kode verifikasi ini tidak ditemukan atau belum diterbitkan.
            </p>
        @endif

        <p class="mt-8 text-center text-xs text-slate-400">
            Halaman ini dapat diakses publik untuk memvalidasi keaslian surat.
        </p>
    </div>
</body>
</html>

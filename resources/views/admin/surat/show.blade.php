@extends('layouts.srt')

@section('title', 'Proses Surat')

@section('content')
    <div class="max-w-3xl space-y-5">
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <div class="flex items-start justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">{{ $surat->letter_type->label() }}</h2>
                    <p class="text-sm text-slate-500">Pemohon: {{ $surat->user->name }} Â· KK {{ $surat->user->family->maskedNoKk() }}</p>
                </div>
                <x-status :status="$surat->status" />
            </div>

            <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-slate-500">Atas Nama</dt>
                    <dd class="text-slate-800">{{ $surat->member?->full_name ?? $surat->user->name }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Nomor Surat</dt>
                    <dd class="font-mono text-slate-800">{{ $surat->letter_number ?? 'â€”' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-slate-500">Keperluan</dt>
                    <dd class="text-slate-800">{{ $surat->purpose_description }}</dd>
                </div>
            </dl>

            <a href="{{ route('admin.surat.attachment', $surat) }}" target="_blank"
               class="mt-4 inline-flex rounded-lg border border-slate-300 px-3 py-1.5 text-sm hover:bg-slate-50">Lihat Lampiran</a>
        </div>

        @if (! $surat->status->isFinal())
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <h3 class="font-semibold text-slate-900">Tindakan</h3>
                <div class="mt-3 flex flex-wrap items-start gap-3">
                    @if ($surat->status->value === 'menunggu_verifikasi')
                        <form method="POST" action="{{ route('admin.surat.process', $surat) }}">
                            @csrf
                            <button class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-medium text-white hover:bg-sky-500">Tandai Diproses</button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('admin.surat.approve', $surat) }}">
                        @csrf
                        <button class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">Setujui &amp; Terbitkan</button>
                    </form>

                    <form method="POST" action="{{ route('admin.surat.reject', $surat) }}" class="flex flex-1 items-end gap-2">
                        @csrf
                        <input name="rejection_reason" placeholder="Alasan penolakan"
                               class="w-full rounded-md border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <button class="whitespace-nowrap rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-500">Tolak</button>
                    </form>
                </div>
            </div>
        @endif

        @if ($surat->status->value === 'selesai')
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <p class="text-sm text-slate-600">Surat telah diterbitkan pada {{ $surat->approved_at?->translatedFormat('d F Y') }}.</p>
                <a href="{{ route('admin.surat.pdf', $surat) }}"
                   class="mt-3 inline-flex rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">Unduh PDF</a>
            </div>
        @endif

        <a href="{{ route('admin.surat.index') }}" class="text-sm text-slate-600 hover:underline">Kembali</a>
    </div>
@endsection


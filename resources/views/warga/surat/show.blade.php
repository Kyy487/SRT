@extends('layouts.srt')

@section('title', 'Detail Surat')

@section('content')
    <div class="max-w-3xl space-y-5">
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <div class="flex items-start justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">{{ $surat->letter_type->label() }}</h2>
                    <p class="mt-1 text-sm text-slate-500">Diajukan {{ $surat->created_at->translatedFormat('d F Y, H:i') }}</p>
                </div>
                <x-status :status="$surat->status" />
            </div>

            <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-slate-500">Nomor Surat</dt>
                    <dd class="font-mono font-medium text-slate-800">{{ $surat->letter_number ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Atas Nama</dt>
                    <dd class="font-medium text-slate-800">{{ $surat->member?->full_name ?? $surat->user->name }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-slate-500">Keperluan</dt>
                    <dd class="text-slate-800">{{ $surat->purpose_description }}</dd>
                </div>
                @if ($surat->approved_at)
                    <div>
                        <dt class="text-slate-500">Disetujui</dt>
                        <dd class="text-slate-800">{{ $surat->approved_at->translatedFormat('d F Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Penandatangan</dt>
                        <dd class="text-slate-800">{{ $surat->approver?->name }}</dd>
                    </div>
                @endif
                @if ($surat->rejection_reason)
                    <div class="sm:col-span-2">
                        <dt class="text-slate-500">Alasan Penolakan</dt>
                        <dd class="text-red-700">{{ $surat->rejection_reason }}</dd>
                    </div>
                @endif
            </dl>

            @if ($surat->status->value === 'selesai')
                <a href="{{ route('surat.pdf', $surat) }}"
                   class="mt-5 inline-flex rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">
                    Unduh PDF
                </a>
            @endif
        </div>

        <a href="{{ route('surat.index') }}" class="text-sm text-slate-600 hover:underline">Kembali</a>
    </div>
@endsection

@extends('layouts.srt')

@section('title', 'Detail Surat')

@section('actions')
    <a href="{{ route('surat.index') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-3.5 py-2 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/40">
        ← Kembali
    </a>
@endsection

@section('content')
<div class="mx-auto max-w-3xl space-y-4">
    <section class="overflow-hidden rounded-lg border border-[#9f1239]/30 bg-white shadow-2xs">
        <!-- Header Status Dokumen -->
        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-[#9f1239]/15 bg-[#831843] px-4 py-4 text-white sm:px-5">
            <div>
                <span class="block text-[10px] font-semibold uppercase tracking-wider text-[#fecdd3]">DOKUMEN PENGAJUAN SURAT</span>
                <h2 class="mt-0.5 text-base font-bold sm:text-lg">{{ $surat->letter_type->label() }}</h2>
                <p class="mt-1 text-[11px] text-[#fecdd3]/90">Diajukan {{ $surat->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>
            <x-status :status="$surat->status" />
        </div>

        <div class="space-y-4 p-4 sm:p-5">
            <!-- Metadata Utama -->
            <dl class="grid gap-3 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2]/40 p-3.5 text-xs sm:grid-cols-2">
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Nomor Surat</dt>
                    <dd class="mt-1 font-bold text-[#4c0519]">{{ $surat->letter_number ?? 'Menunggu Pengesahan' }}</dd>
                </div>
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Atas Nama</dt>
                    <dd class="mt-1 font-bold text-[#4c0519]">{{ $surat->member?->full_name ?? $surat->user->name }}</dd>
                </div>
                <div class="border-t border-[#9f1239]/15 pt-2.5 sm:col-span-2">
                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Keperluan / Tujuan</dt>
                    <dd class="mt-1 leading-relaxed text-[#4c0519]">{{ $surat->purpose_description }}</dd>
                </div>
            </dl>

            <!-- Informasi Pengesahan (Jika Sudah Disetujui) -->
            @if ($surat->approved_at)
                <dl class="grid gap-3 rounded-lg border border-[#059669]/30 bg-[#059669]/5 p-3.5 text-xs sm:grid-cols-2">
                    <div>
                        <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#059669]">Tanggal Disetujui</dt>
                        <dd class="mt-1 font-bold text-[#4c0519]">{{ $surat->approved_at->translatedFormat('d F Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#059669]">Penandatangan</dt>
                        <dd class="mt-1 font-bold text-[#4c0519]">{{ $surat->approver?->name ?? 'Pengurus RT' }}</dd>
                    </div>
                </dl>
            @endif

            <!-- Peringatan Alasan Penolakan (Jika Ditolak) -->
            @if ($surat->rejection_reason)
                <div class="rounded-lg border border-[#e11d48]/40 bg-[#fecdd3]/40 p-3.5 text-xs">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#831843]">Alasan Penolakan</p>
                    <p class="mt-1 leading-relaxed font-semibold text-[#831843]">{{ $surat->rejection_reason }}</p>
                </div>
            @endif

            <!-- Tombol Unduh PDF Jika Selesai -->
            @if ($surat->status->value === 'selesai')
                <div class="border-t border-[#9f1239]/15 pt-4">
                    <a href="{{ route('surat.pdf', $surat) }}"
                       class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-lg bg-[#e11d48] px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c] sm:w-auto">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                        <span>Unduh Surat Pengantar (PDF)</span>
                    </a>
                </div>
            @endif
        </div>
    </section>
</div>
@endsection
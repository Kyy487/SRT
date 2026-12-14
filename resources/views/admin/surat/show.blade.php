@extends('layouts.srt')

@section('title', 'Proses Surat')

@section('actions')
    <a href="{{ route('admin.surat.index') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-3.5 py-2 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/40">
        ← Kembali
    </a>
@endsection

@section('content')
<div class="mx-auto max-w-3xl space-y-4">
    <!-- 1. KARTU DETAIL PERMOHONAN SURAT -->
    <section class="overflow-hidden rounded-lg border border-[#9f1239]/30 bg-white shadow-2xs">
        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-[#9f1239]/15 bg-[#831843] px-4 py-4 text-white sm:px-5">
            <div>
                <span class="block text-[10px] font-semibold uppercase tracking-wider text-[#fecdd3]">
                    Pemohon: {{ $surat->user->name }} · KK {{ $surat->user->family?->maskedNoKk() ?? '—' }}
                </span>
                <h2 class="mt-0.5 text-base font-bold sm:text-lg">{{ $surat->letter_type->label() }}</h2>
            </div>
            <x-status :status="$surat->status" />
        </div>

        <div class="p-4 sm:p-5">
            <dl class="grid gap-3 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2]/40 p-3.5 text-xs sm:grid-cols-2">
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Atas Nama Warga</dt>
                    <dd class="mt-0.5 font-bold text-[#4c0519]">{{ $surat->member?->full_name ?? $surat->user->name }}</dd>
                </div>
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Nomor Surat Resmi</dt>
                    <dd class="mt-0.5 font-bold text-[#831843]">{{ $surat->letter_number ?? '— (Belum Diterbitkan)' }}</dd>
                </div>
                <div class="border-t border-[#9f1239]/15 pt-2.5 sm:col-span-2">
                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Keperluan Pengajuan</dt>
                    <dd class="mt-1 whitespace-pre-line leading-relaxed text-[#4c0519]/90">{{ $surat->purpose_description }}</dd>
                </div>
            </dl>

            <div class="mt-3.5">
                <a href="{{ route('admin.surat.attachment', $surat) }}" target="_blank"
                   class="inline-flex min-h-[38px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-4 py-1.5 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/50">
                    Lihat Lampiran Pemohon ↗
                </a>
            </div>
        </div>
    </section>

    <!-- 2. PANEL TINDAKAN VERIFIKASI SURAT -->
    @if (! $surat->status->isFinal())
        <section class="overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs">
            <div class="border-b border-[#9f1239]/15 bg-[#fff1f2] px-4 py-3 sm:px-5">
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#831843]">Tindakan Pengurus RT</h3>
            </div>

            <div class="space-y-4 p-4 sm:p-5">
                <div class="flex flex-col gap-2.5 sm:flex-row sm:flex-wrap sm:items-center">
                    @if ($surat->status->value === 'menunggu_verifikasi')
                        <form method="POST" action="{{ route('admin.surat.process', $surat) }}">
                            @csrf
                            <button type="submit" class="inline-flex min-h-[42px] w-full items-center justify-center rounded-lg border border-[#9f1239]/30 bg-[#fff1f2] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-[#831843] transition hover:bg-[#fecdd3]/60 sm:w-auto">
                                Tandai Diproses
                            </button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('admin.surat.approve', $surat) }}">
                        @csrf
                        <button type="submit" class="inline-flex min-h-[42px] w-full items-center justify-center rounded-lg bg-[#059669] px-5 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#047857] sm:w-auto">
                            Setujui &amp; Terbitkan Surat →
                        </button>
                    </form>
                </div>

                <div class="border-t border-[#9f1239]/15 pt-4">
                    <form method="POST" action="{{ route('admin.surat.reject', $surat) }}" class="flex flex-col gap-2 sm:flex-row sm:items-center">
                        @csrf
                        <input name="rejection_reason" placeholder="Tuliskan alasan penolakan (wajib jika ditolak)..."
                               class="block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
                        <button type="submit" class="inline-flex min-h-[42px] shrink-0 items-center justify-center rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c]">
                            Tolak Permohonan
                        </button>
                    </form>
                    <x-input-error :messages="$errors->get('rejection_reason')" class="mt-1" />
                </div>
            </div>
        </section>
    @endif

    <!-- 3. KARTU UNDUH PDF SURAT TERBIT -->
    @if ($surat->status->value === 'selesai')
        <section class="flex flex-col items-start justify-between gap-3 rounded-lg border border-[#059669]/30 bg-[#059669]/5 p-4 sm:flex-row sm:items-center sm:px-5">
            <div>
                <span class="inline-block rounded bg-[#059669]/15 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#059669]">
                    SURAT RESMI TERBIT
                </span>
                <p class="mt-1 text-xs font-semibold text-[#4c0519]">
                    Surat telah diterbitkan pada {{ $surat->approved_at?->translatedFormat('d F Y') }}.
                </p>
            </div>

            <a href="{{ route('admin.surat.pdf', $surat) }}"
               class="inline-flex min-h-[42px] w-full shrink-0 items-center justify-center rounded-lg bg-[#059669] px-5 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#047857] sm:w-auto">
                Unduh PDF Surat ↓
            </a>
        </section>
    @endif
</div>
@endsection
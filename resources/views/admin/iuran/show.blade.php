@extends('layouts.srt')

@section('title', 'Detail Tagihan Iuran')

@section('actions')
    <a href="{{ route('admin.iuran.index') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-3.5 py-2 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/40">
        ← Kembali
    </a>
@endsection

@section('content')
<div class="mx-auto max-w-3xl space-y-4">
    <!-- 1. KARTU DETAIL TAGIHAN -->
    <section class="overflow-hidden rounded-lg border border-[#9f1239]/30 bg-white shadow-2xs">
        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-[#9f1239]/15 bg-[#831843] px-4 py-4 text-white sm:px-5">
            <div>
                <span class="block text-[10px] font-semibold uppercase tracking-wider text-[#fecdd3]">
                    {{ $tagihan->family?->head_of_family_name }} · KK {{ $tagihan->family?->maskedNoKk() }} · {{ $tagihan->frequency->label() }}
                </span>
                <h2 class="mt-0.5 text-base font-bold sm:text-lg">{{ $tagihan->type->label() }} — {{ $tagihan->periodLabel() }}</h2>
            </div>
            <x-status :status="$tagihan->status" />
        </div>

        <div class="p-4 sm:p-5">
            <dl class="grid gap-3 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2]/40 p-3.5 text-xs sm:grid-cols-2">
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Nominal Tagihan</dt>
                    <dd class="mt-1 text-sm font-bold text-[#4c0519]">Rp{{ number_format($tagihan->amount, 0, ',', '.') }}</dd>
                </div>
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#059669]">Sudah Terbayar</dt>
                    <dd class="mt-1 text-sm font-bold text-[#059669]">Rp{{ number_format($tagihan->paid_amount, 0, ',', '.') }}</dd>
                </div>
                <div class="border-t border-[#9f1239]/15 pt-2.5">
                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#e11d48]">Sisa Tunggakan</dt>
                    <dd class="mt-1 text-sm font-bold text-[#e11d48]">Rp{{ number_format($tagihan->outstanding(), 0, ',', '.') }}</dd>
                </div>
                <div class="border-t border-[#9f1239]/15 pt-2.5">
                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Jatuh Tempo</dt>
                    <dd class="mt-1 font-bold text-[#4c0519]">{{ $tagihan->due_date->translatedFormat('d F Y') }}</dd>
                </div>
            </dl>
        </div>
    </section>

    <!-- 2. RIWAYAT & VERIFIKASI PEMBAYARAN -->
    <section class="overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs">
        <div class="flex items-center justify-between border-b border-[#9f1239]/15 bg-[#fff1f2] px-4 py-3 sm:px-5">
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#831843]">Riwayat &amp; Verifikasi Pembayaran</h3>
            <span class="rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-bold text-[#831843]">
                {{ $tagihan->payments->count() }} Setoran
            </span>
        </div>

        <div class="space-y-3 p-4 sm:p-5">
            @forelse ($tagihan->payments->sortByDesc('paid_at') as $payment)
                <div class="rounded-lg border border-[#9f1239]/25 bg-[#fff1f2]/30 p-3.5">
                    <div class="flex flex-wrap items-start justify-between gap-2 border-b border-[#9f1239]/15 pb-2.5">
                        <div>
                            <p class="text-sm font-bold text-[#4c0519]">Rp{{ number_format($payment->paid_amount, 0, ',', '.') }}</p>
                            <p class="mt-0.5 text-[11px] text-[#831843]/85">
                                Dibayar {{ $payment->paid_at->translatedFormat('d M Y') }}
                                @if ($payment->verifier) · Diverifikasi oleh <span class="font-semibold">{{ $payment->verifier->name }}</span> @endif
                            </p>
                        </div>
                        <x-status :status="$payment->status" />
                    </div>

                    @if ($payment->admin_notes)
                        <div class="mt-2.5 rounded border border-[#9f1239]/20 bg-white px-3 py-2 text-xs text-[#4c0519]/90">
                            <span class="font-bold text-[#831843]">Catatan Pengurus:</span> {{ $payment->admin_notes }}
                        </div>
                    @endif

                    <div class="mt-3 flex flex-col gap-2.5 sm:flex-row sm:flex-wrap sm:items-center">
                        <a href="{{ route('admin.iuran.proof', $payment) }}" target="_blank"
                           class="inline-flex min-h-[38px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-3.5 py-1.5 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/50">
                            Lihat Bukti Transfer ↗
                        </a>

                        @if ($payment->status->value === 'pending')
                            <form method="POST" action="{{ route('admin.iuran.verify', $payment) }}">
                                @csrf
                                <button type="submit" class="inline-flex min-h-[38px] w-full items-center justify-center rounded-lg bg-[#059669] px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#047857] sm:w-auto">
                                    ✓ Verifikasi
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.iuran.reject', $payment) }}" class="flex flex-1 flex-col gap-2 sm:flex-row sm:items-center">
                                @csrf
                                <input name="admin_notes" placeholder="Alasan penolakan (wajib jika ditolak)..."
                                       class="block min-h-[38px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
                                <button type="submit" class="inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-lg bg-[#e11d48] px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c]">
                                    Tolak
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="rounded-lg border border-dashed border-[#9f1239]/30 bg-white px-4 py-8 text-center">
                    <p class="text-xs font-bold text-[#4c0519]">Belum Ada Riwayat Pembayaran</p>
                    <p class="mt-1 text-[11px] text-[#4c0519]/70">Warga belum mengunggah bukti pembayaran untuk tagihan ini.</p>
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection
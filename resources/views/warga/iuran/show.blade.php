@extends('layouts.srt')

@section('title', 'Detail Tagihan Iuran')

@section('actions')
    <a href="{{ route('iuran.index') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-3.5 py-2 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/40">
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
                    {{ $tagihan->periodLabel() }} · {{ $tagihan->frequency->label() }}
                </span>
                <h2 class="mt-0.5 text-base font-bold sm:text-lg">{{ $tagihan->type->label() }}</h2>
            </div>
            <x-status :status="$tagihan->status" />
        </div>

        <dl class="grid grid-cols-2 gap-3 p-4 text-xs sm:grid-cols-4 sm:p-5">
            <div class="rounded-lg border border-[#9f1239]/20 bg-[#fff1f2]/40 p-3">
                <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Nominal</dt>
                <dd class="mt-1 text-sm font-bold text-[#4c0519]">Rp{{ number_format($tagihan->amount, 0, ',', '.') }}</dd>
            </div>
            <div class="rounded-lg border border-[#059669]/25 bg-[#059669]/5 p-3">
                <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#059669]">Sudah Dibayar</dt>
                <dd class="mt-1 text-sm font-bold text-[#059669]">Rp{{ number_format($tagihan->paid_amount, 0, ',', '.') }}</dd>
            </div>
            <div class="rounded-lg border {{ $tagihan->outstanding() > 0 ? 'border-[#e11d48]/30 bg-[#fecdd3]/30' : 'border-[#9f1239]/20 bg-[#fff1f2]/40' }} p-3">
                <dt class="text-[10px] font-semibold uppercase tracking-wider {{ $tagihan->outstanding() > 0 ? 'text-[#e11d48]' : 'text-[#831843]' }}">Sisa Tagihan</dt>
                <dd class="mt-1 text-sm font-bold {{ $tagihan->outstanding() > 0 ? 'text-[#e11d48]' : 'text-[#4c0519]' }}">
                    Rp{{ number_format($tagihan->outstanding(), 0, ',', '.') }}
                </dd>
            </div>
            <div class="rounded-lg border border-[#9f1239]/20 bg-[#fff1f2]/40 p-3">
                <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Jatuh Tempo</dt>
                <dd class="mt-1 text-sm font-bold text-[#4c0519]">{{ $tagihan->due_date->translatedFormat('d M Y') }}</dd>
            </div>
        </dl>
    </section>

    <!-- 2. STATUS VERIFIKASI / FORM PEMBAYARAN -->
    @if ($pending)
        <section class="rounded-lg border border-[#D97706]/40 bg-[#D97706]/5 p-4 shadow-2xs sm:p-5">
            <div class="flex items-start gap-3">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#D97706]/15 text-xs font-bold text-[#D97706]">!</span>
                <div class="flex-1">
                    <h3 class="text-sm font-bold text-[#92400e]">Bukti Pembayaran Sedang Diperiksa</h3>
                    <p class="mt-1 text-xs leading-5 text-[#92400e]/90">
                        Nominal: <span class="font-bold">Rp{{ number_format($pending->paid_amount, 0, ',', '.') }}</span> · Tanggal bayar <span class="font-bold">{{ $pending->paid_at->translatedFormat('d M Y') }}</span>. Status tagihan otomatis diperbarui setelah pengurus memverifikasi bukti Anda.
                    </p>
                    <a href="{{ route('iuran.proof', $pending) }}" target="_blank" class="mt-3 inline-flex min-h-[40px] items-center rounded-lg border border-[#D97706]/40 bg-white px-3.5 py-2 text-xs font-semibold text-[#92400e] transition hover:bg-[#D97706]/10">
                        Lihat Bukti Pembayaran ↗
                    </a>
                </div>
            </div>
        </section>
    @elseif (! $tagihan->status->isPaid())
        <section class="overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs">
            <div class="border-b border-[#9f1239]/15 bg-[#fff1f2] px-4 py-3 sm:px-5">
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#831843]">Kirim Bukti Pembayaran</h3>
                <p class="mt-0.5 text-[11px] text-[#4c0519]/75">Isi nominal sesuai yang dibayarkan, lalu unggah foto bukti transfer atau kwitansi.</p>
            </div>

            <form method="POST" action="{{ route('iuran.pay', $tagihan) }}" enctype="multipart/form-data" class="space-y-4 p-4 sm:p-5">
                @csrf
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="paid_amount" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Nominal Dibayar (Rp)</label>
                        <input id="paid_amount" name="paid_amount" type="number" min="1" max="{{ $tagihan->outstanding() }}"
                               value="{{ old('paid_amount', $tagihan->outstanding()) }}"
                               class="mt-1.5 block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-bold text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                        <p class="mt-1 text-[11px] text-[#831843]/80">Maksimal Rp{{ number_format($tagihan->outstanding(), 0, ',', '.') }}.</p>
                        <x-input-error :messages="$errors->get('paid_amount')" class="mt-1" />
                    </div>
                    <div>
                        <label for="paid_at" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Tanggal Bayar</label>
                        <input id="paid_at" name="paid_at" type="date" value="{{ old('paid_at', now()->toDateString()) }}"
                               class="mt-1.5 block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                        <x-input-error :messages="$errors->get('paid_at')" class="mt-1" />
                    </div>
                </div>

                <div class="rounded-lg border border-dashed border-[#9f1239]/30 bg-[#fff1f2]/50 p-3.5">
                    <label for="proof" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Unggah Bukti Pembayaran</label>
                    <input id="proof" name="proof" type="file" accept="image/jpeg,image/png,application/pdf"
                           data-compress-image data-max-dimension="1600" data-target-bytes="1536000" data-quality="0.82"
                           class="mt-2 block w-full text-xs text-[#4c0519] file:mr-3 file:min-h-[36px] file:cursor-pointer file:rounded-lg file:border-0 file:bg-[#e11d48] file:px-3.5 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-[#be123c]">
                    <p class="mt-2 text-[11px] text-[#831843]/80">Format JPG/PNG/PDF, maks 5 MB. Foto dikompresi otomatis; PDF tidak diubah.</p>
                    <p data-upload-status class="mt-1 text-[11px] font-semibold text-[#e11d48]" aria-live="polite"></p>
                    <x-input-error :messages="$errors->get('proof')" class="mt-1" />
                </div>

                <button class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-[#e11d48] px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c] sm:w-auto">
                    Kirim Bukti Pembayaran →
                </button>
            </form>
        </section>
    @else
        <section class="rounded-lg border border-[#059669]/30 bg-[#059669]/10 p-4 text-xs text-[#065f46] sm:p-5">
            <p class="text-sm font-bold">Tagihan Ini Sudah Lunas</p>
            <p class="mt-1">Terima kasih, pembayaran iuran keluarga Anda sudah tercatat dan terverifikasi.</p>
        </section>
    @endif

    <!-- 3. RIWAYAT PEMBAYARAN -->
    <section class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs sm:p-5">
        <div class="mb-3 flex items-center justify-between border-b border-[#9f1239]/15 pb-2.5">
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#831843]">Riwayat Pembayaran</h3>
            <span class="text-[11px] text-[#4c0519]/70">{{ $tagihan->payments->count() }} Transaksi</span>
        </div>

        <div class="space-y-2.5">
            @forelse ($tagihan->payments->sortByDesc('paid_at') as $payment)
                <div class="rounded-lg border border-[#9f1239]/20 bg-[#fff1f2]/30 p-3.5">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <p class="text-sm font-bold text-[#4c0519]">Rp{{ number_format($payment->paid_amount, 0, ',', '.') }}</p>
                            <p class="mt-0.5 text-[11px] text-[#831843]/80">Dibayar {{ $payment->paid_at->translatedFormat('d M Y') }}</p>
                        </div>
                        <x-status :status="$payment->status" />
                    </div>
                    @if ($payment->admin_notes)
                        <p class="mt-2 rounded bg-white px-2.5 py-1.5 text-xs text-[#4c0519]/85">
                            <span class="font-semibold text-[#831843]">Catatan Pengurus:</span> {{ $payment->admin_notes }}
                        </p>
                    @endif
                    <div class="mt-2.5 border-t border-[#9f1239]/10 pt-2">
                        <a href="{{ route('iuran.proof', $payment) }}" target="_blank" class="inline-flex items-center text-xs font-semibold text-[#e11d48] hover:underline">
                            Lihat Bukti Pembayaran ↗
                        </a>
                    </div>
                </div>
            @empty
                <div class="rounded-lg border border-dashed border-[#9f1239]/25 bg-[#fff1f2]/30 px-4 py-6 text-center text-xs text-[#4c0519]/70">
                    Belum ada riwayat pembayaran untuk tagihan ini.
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection
@extends('layouts.srt')

@section('title', 'Detail Tagihan Iuran')

@section('content')
    <div class="max-w-3xl space-y-5">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="text-sm text-slate-500">{{ $tagihan->periodLabel() }} · {{ $tagihan->frequency->label() }}</p>
                    <h2 class="mt-1 text-lg font-semibold text-slate-900">{{ $tagihan->type->label() }}</h2>
                </div>
                <x-status :status="$tagihan->status" />
            </div>

            <dl class="mt-5 grid gap-3 sm:grid-cols-2">
                <div class="rounded-xl bg-slate-50 p-4">
                    <dt class="text-sm text-slate-500">Nominal</dt>
                    <dd class="mt-1 text-base font-semibold text-slate-900">Rp{{ number_format($tagihan->amount, 0, ',', '.') }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <dt class="text-sm text-slate-500">Sudah Dibayar</dt>
                    <dd class="mt-1 text-base font-semibold text-slate-900">Rp{{ number_format($tagihan->paid_amount, 0, ',', '.') }}</dd>
                </div>
                <div class="rounded-xl bg-amber-50 p-4">
                    <dt class="text-sm text-amber-800">Sisa Tagihan</dt>
                    <dd class="mt-1 text-base font-semibold text-amber-900">Rp{{ number_format($tagihan->outstanding(), 0, ',', '.') }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <dt class="text-sm text-slate-500">Jatuh Tempo</dt>
                    <dd class="mt-1 text-base font-semibold text-slate-900">{{ $tagihan->due_date->translatedFormat('d F Y') }}</dd>
                </div>
            </dl>
        </div>

        @if ($pending)
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 shadow-sm">
                <p class="text-base font-semibold text-amber-900">Bukti pembayaran sedang diperiksa</p>
                <p class="mt-2 text-sm leading-6 text-amber-800">Nominal: Rp{{ number_format($pending->paid_amount, 0, ',', '.') }} · Tanggal bayar {{ $pending->paid_at->translatedFormat('d M Y') }}. Anda akan melihat status berubah setelah pengurus memverifikasi.</p>
                <a href="{{ route('iuran.proof', $pending) }}" target="_blank" class="mt-4 inline-flex min-h-[44px] items-center rounded-lg border border-amber-300 bg-white px-4 py-2 text-sm font-medium text-amber-900 hover:bg-amber-100">Lihat bukti pembayaran</a>
            </div>
        @elseif (! $tagihan->status->isPaid())
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-base font-semibold text-slate-900">Kirim Bukti Pembayaran</h3>
                <p class="mt-1 text-sm text-slate-600">Isi nominal sesuai yang dibayar, lalu unggah foto bukti transfer/kwitansi.</p>
                <form method="POST" action="{{ route('iuran.pay', $tagihan) }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="paid_amount" class="block text-sm font-medium text-slate-700">Nominal (Rp)</label>
                            <input id="paid_amount" name="paid_amount" type="number" min="1" max="{{ $tagihan->outstanding() }}"
                                   value="{{ old('paid_amount', $tagihan->outstanding()) }}"
                                   class="mt-1 block min-h-[44px] w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                            <p class="mt-1 text-xs text-slate-500">Maksimal Rp{{ number_format($tagihan->outstanding(), 0, ',', '.') }}.</p>
                        </div>
                        <div>
                            <label for="paid_at" class="block text-sm font-medium text-slate-700">Tanggal Bayar</label>
                            <input id="paid_at" name="paid_at" type="date" value="{{ old('paid_at', now()->toDateString()) }}"
                                   class="mt-1 block min-h-[44px] w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                        </div>
                    </div>
                    <div>
                        <label for="proof" class="block text-sm font-medium text-slate-700">Bukti Pembayaran</label>
                        <input id="proof" name="proof" type="file" accept="image/jpeg,image/png,application/pdf"
                               data-compress-image data-max-dimension="1600" data-target-bytes="1536000" data-quality="0.82"
                               class="mt-1 block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-4 file:py-2.5 file:text-sm file:font-medium file:text-emerald-800">
                        <p class="mt-1 text-xs text-slate-500">Format JPG/PNG/PDF, maks 5 MB. Foto akan disiapkan otomatis; PDF tidak diubah.</p>
                        <p data-upload-status class="mt-1 text-xs text-slate-500" aria-live="polite"></p>
                    </div>
                    <button class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-emerald-800 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700">Kirim Bukti Pembayaran</button>
                </form>
            </div>
        @else
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5 text-sm text-emerald-800">
                <p class="font-semibold">Tagihan ini sudah lunas.</p>
                <p class="mt-1">Terima kasih, pembayaran Anda sudah tercatat.</p>
            </div>
        @endif

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="text-base font-semibold text-slate-900">Riwayat Pembayaran</h3>
            <div class="mt-4 space-y-3">
                @forelse ($tagihan->payments->sortByDesc('paid_at') as $payment)
                    <div class="rounded-xl border border-slate-100 p-4">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">Rp{{ number_format($payment->paid_amount, 0, ',', '.') }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ $payment->paid_at->translatedFormat('d M Y') }}</p>
                            </div>
                            <x-status :status="$payment->status" />
                        </div>
                        @if ($payment->admin_notes)
                            <p class="mt-2 text-sm text-slate-600">Catatan: {{ $payment->admin_notes }}</p>
                        @endif
                        <a href="{{ route('iuran.proof', $payment) }}" target="_blank" class="mt-3 inline-flex min-h-[44px] items-center text-sm font-medium text-emerald-800 hover:underline">Lihat bukti</a>
                    </div>
                @empty
                    <p class="rounded-xl bg-slate-50 px-4 py-4 text-sm text-slate-600">Belum ada riwayat pembayaran.</p>
                @endforelse
            </div>
        </div>

        <a href="{{ route('iuran.index') }}" class="inline-flex min-h-[44px] items-center text-sm font-medium text-slate-600 hover:text-slate-900">Kembali ke daftar iuran</a>
    </div>
@endsection

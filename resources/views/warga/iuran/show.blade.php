@extends('layouts.srt')

@section('title', 'Detail Tagihan Iuran')

@section('content')
    <div class="max-w-3xl space-y-5">
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">{{ $tagihan->type->label() }}</h2>
                    <p class="text-sm text-slate-500">{{ $tagihan->periodLabel() }} Â· {{ $tagihan->frequency->label() }}</p>
                </div>
                <x-status :status="$tagihan->status" />
            </div>

            <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-slate-500">Nominal</dt>
                    <dd class="font-medium text-slate-800">Rp{{ number_format($tagihan->amount, 0, ',', '.') }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Terbayar</dt>
                    <dd class="font-medium text-slate-800">Rp{{ number_format($tagihan->paid_amount, 0, ',', '.') }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Sisa</dt>
                    <dd class="font-medium text-red-700">Rp{{ number_format($tagihan->outstanding(), 0, ',', '.') }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Jatuh Tempo</dt>
                    <dd class="text-slate-800">{{ $tagihan->due_date->translatedFormat('d F Y') }}</dd>
                </div>
            </dl>
        </div>

        @if ($pending)
            <div class="rounded-xl bg-amber-50 p-5 text-sm text-amber-800 ring-1 ring-amber-200">
                <p class="font-medium">Bukti pembayaran menunggu verifikasi pengurus.</p>
                <p class="mt-1">Nominal: Rp{{ number_format($pending->paid_amount, 0, ',', '.') }} Â· {{ $pending->paid_at->translatedFormat('d M Y') }}</p>
                <a href="{{ route('iuran.proof', $pending) }}" target="_blank" class="mt-2 inline-block text-amber-900 underline">Lihat bukti</a>
            </div>
        @elseif (! $tagihan->status->isPaid())
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <h3 class="font-semibold text-slate-900">Unggah Bukti Pembayaran</h3>
                <form method="POST" action="{{ route('iuran.pay', $tagihan) }}" enctype="multipart/form-data" class="mt-3 space-y-3">
                    @csrf
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label for="paid_amount" class="block text-sm font-medium text-slate-700">Nominal (Rp)</label>
                            <input id="paid_amount" name="paid_amount" type="number" min="1" max="{{ $tagihan->outstanding() }}"
                                   value="{{ old('paid_amount', $tagihan->outstanding()) }}"
                                   class="mt-1 w-full rounded-md border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                            <p class="mt-1 text-xs text-slate-500">Maksimal Rp{{ number_format($tagihan->outstanding(), 0, ',', '.') }}.</p>
                        </div>
                        <div>
                            <label for="paid_at" class="block text-sm font-medium text-slate-700">Tanggal Bayar</label>
                            <input id="paid_at" name="paid_at" type="date" value="{{ old('paid_at', now()->toDateString()) }}"
                                   class="mt-1 w-full rounded-md border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        </div>
                    </div>
                    <div>
                        <label for="proof" class="block text-sm font-medium text-slate-700">Bukti</label>
                        <input id="proof" name="proof" type="file" accept="image/jpeg,image/png,application/pdf"
                               data-compress-image data-max-dimension="1600" data-target-bytes="1536000" data-quality="0.82"
                               class="mt-1 w-full text-sm text-slate-600">
                        <p class="mt-1 text-xs text-slate-500">jpg/jpeg/png/pdf, maks 5 MB. Foto akan disiapkan otomatis; PDF tidak diubah.</p>
                        <p data-upload-status class="mt-1 text-xs text-slate-500" aria-live="polite"></p>
                    </div>
                    <button class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">Kirim Bukti</button>
                </form>
            </div>
        @endif

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <h3 class="font-semibold text-slate-900">Riwayat Pembayaran</h3>
            <div class="mt-3 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="text-left text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-2 py-2">Tanggal</th>
                            <th class="px-2 py-2">Nominal</th>
                            <th class="px-2 py-2">Status</th>
                            <th class="px-2 py-2">Catatan</th>
                            <th class="px-2 py-2"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($tagihan->payments->sortByDesc('paid_at') as $payment)
                            <tr>
                                <td class="px-2 py-2 text-slate-600">{{ $payment->paid_at->translatedFormat('d M Y') }}</td>
                                <td class="px-2 py-2 text-slate-700">Rp{{ number_format($payment->paid_amount, 0, ',', '.') }}</td>
                                <td class="px-2 py-2"><x-status :status="$payment->status" /></td>
                                <td class="px-2 py-2 text-slate-600">{{ $payment->admin_notes ?? 'â€”' }}</td>
                                <td class="px-2 py-2 text-right">
                                    <a href="{{ route('iuran.proof', $payment) }}" target="_blank" class="text-emerald-700 hover:underline">Bukti</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-2 py-4 text-center text-slate-500">Belum ada pembayaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <a href="{{ route('iuran.index') }}" class="text-sm text-slate-600 hover:underline">Kembali</a>
    </div>
@endsection

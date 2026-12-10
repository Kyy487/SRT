@extends('layouts.srt')

@section('title', 'Detail Tagihan Iuran')

@section('content')
    <div class="max-w-3xl space-y-5">
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">{{ $tagihan->type->label() }} â€” {{ $tagihan->periodLabel() }}</h2>
                    <p class="text-sm text-slate-500">
                        {{ $tagihan->family?->head_of_family_name }} Â· KK {{ $tagihan->family?->maskedNoKk() }} Â· {{ $tagihan->frequency->label() }}
                    </p>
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

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <h3 class="font-semibold text-slate-900">Pembayaran</h3>
            <div class="mt-3 space-y-3">
                @forelse ($tagihan->payments->sortByDesc('paid_at') as $payment)
                    <div class="rounded-lg border border-slate-200 p-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <p class="font-medium text-slate-800">Rp{{ number_format($payment->paid_amount, 0, ',', '.') }}</p>
                                <p class="text-xs text-slate-500">{{ $payment->paid_at->translatedFormat('d M Y') }}
                                    @if ($payment->verifier) Â· oleh {{ $payment->verifier->name }} @endif</p>
                            </div>
                            <x-status :status="$payment->status" />
                        </div>

                        @if ($payment->admin_notes)
                            <p class="mt-2 text-sm text-slate-600">Catatan: {{ $payment->admin_notes }}</p>
                        @endif

                        <div class="mt-2 flex flex-wrap items-center gap-3">
                            <a href="{{ route('admin.iuran.proof', $payment) }}" target="_blank" class="text-sm text-emerald-700 hover:underline">Lihat Bukti</a>

                            @if ($payment->status->value === 'pending')
                                <form method="POST" action="{{ route('admin.iuran.verify', $payment) }}">
                                    @csrf
                                    <button class="rounded-lg bg-emerald-700 px-3 py-1.5 text-sm font-medium text-white hover:bg-emerald-600">Verifikasi</button>
                                </form>
                                <form method="POST" action="{{ route('admin.iuran.reject', $payment) }}" class="flex flex-1 items-end gap-2">
                                    @csrf
                                    <input name="admin_notes" placeholder="Alasan penolakan"
                                           class="w-full rounded-md border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                                    <button class="whitespace-nowrap rounded-lg bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-500">Tolak</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada pembayaran.</p>
                @endforelse
            </div>
        </div>

        <a href="{{ route('admin.iuran.index') }}" class="text-sm text-slate-600 hover:underline">Kembali</a>
    </div>
@endsection


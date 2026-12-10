@extends('layouts.srt')

@section('title', 'Iuran Sampah & Kas')

@section('content')
    <div class="space-y-4">
        <div class="grid gap-3 sm:grid-cols-3">
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 shadow-sm">
                <p class="text-sm font-medium text-amber-900">Total Tunggakan</p>
                <p class="mt-2 text-2xl font-semibold text-amber-800">Rp{{ number_format($totalOutstanding, 0, ',', '.') }}</p>
                <p class="mt-1 text-sm text-amber-800/80">jumlah yang belum lunas</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-sm text-slate-500">Jumlah Tagihan</p>
                <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $bills->total() }}</p>
                <p class="mt-1 text-sm text-slate-500">tagihan tercatat</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-sm text-slate-500">Catatan</p>
                <p class="mt-2 text-sm leading-6 text-slate-700">Pembayaran bisa dilakukan sebagian. Sisa tagihan dihitung otomatis.</p>
            </div>
        </div>

        <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm md:block">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Periode</th>
                        <th class="px-4 py-3">Jenis</th>
                        <th class="px-4 py-3">Nominal</th>
                        <th class="px-4 py-3">Terbayar</th>
                        <th class="px-4 py-3">Sisa</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($bills as $bill)
                        <tr>
                            <td class="px-4 py-3 text-slate-700">
                                <span class="font-medium">{{ $bill->periodLabel() }}</span>
                                <span class="block text-xs text-slate-500">{{ $bill->frequency->label() }}</span>
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $bill->type->label() }}</td>
                            <td class="px-4 py-3 text-slate-700">Rp{{ number_format($bill->amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-slate-700">Rp{{ number_format($bill->paid_amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">Rp{{ number_format($bill->outstanding(), 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                <x-status :status="$bill->status" />
                                @if ($bill->pendingPayment)
                                    <span class="mt-1 block"><x-status :status="\App\Enums\DuesPaymentStatus::Pending" /></span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('iuran.show', $bill) }}" class="inline-flex min-h-[44px] items-center text-sm font-medium text-emerald-800 hover:underline">Lihat detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-sm text-slate-500">Belum ada tagihan iuran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="space-y-3 md:hidden">
            @forelse ($bills as $bill)
                <a href="{{ route('iuran.show', $bill) }}" class="block rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">{{ $bill->type->label() }}</p>
                            <p class="mt-1 text-sm text-slate-500">{{ $bill->periodLabel() }} · {{ $bill->frequency->label() }}</p>
                        </div>
                        <div class="text-right">
                            <x-status :status="$bill->status" />
                            @if ($bill->pendingPayment)
                                <span class="mt-1 block"><x-status :status="\App\Enums\DuesPaymentStatus::Pending" /></span>
                            @endif
                        </div>
                    </div>
                    <dl class="mt-4 grid grid-cols-2 gap-3 text-sm">
                        <div><dt class="text-slate-500">Nominal</dt><dd class="mt-1 font-medium text-slate-800">Rp{{ number_format($bill->amount, 0, ',', '.') }}</dd></div>
                        <div><dt class="text-slate-500">Terbayar</dt><dd class="mt-1 font-medium text-slate-800">Rp{{ number_format($bill->paid_amount, 0, ',', '.') }}</dd></div>
                        <div class="col-span-2"><dt class="text-slate-500">Sisa</dt><dd class="mt-1 text-base font-semibold text-slate-900">Rp{{ number_format($bill->outstanding(), 0, ',', '.') }}</dd></div>
                    </dl>
                    <p class="mt-3 text-sm font-medium text-emerald-800">Lihat detail</p>
                </a>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-8 text-center text-sm text-slate-500">Belum ada tagihan iuran.</div>
            @endforelse
        </div>
    </div>

    <div class="mt-4">{{ $bills->links() }}</div>
@endsection

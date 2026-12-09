@extends('layouts.srt')

@section('title', 'Iuran Sampah & Kas')

@section('content')
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Total Tunggakan</p>
            <p class="mt-2 text-2xl font-semibold text-red-700">Rp{{ number_format($totalOutstanding, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Jumlah Tagihan</p>
            <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $bills->total() }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Catatan</p>
            <p class="mt-2 text-sm text-slate-600">Pembayaran boleh sebagian; sisa tagihan dihitung otomatis.</p>
        </div>
    </div>

    <div class="mt-6 overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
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
                        <td class="px-4 py-3 text-slate-600">
                            {{ $bill->periodLabel() }}
                            <span class="block text-xs text-slate-400">{{ $bill->frequency->label() }}</span>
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
                            <a href="{{ route('iuran.show', $bill) }}" class="text-sm text-emerald-700 hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-slate-500">Belum ada tagihan iuran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $bills->links() }}</div>
@endsection

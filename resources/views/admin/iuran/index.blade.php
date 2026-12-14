@extends('layouts.srt')

@section('title', 'Iuran Sampah & Kas')

@section('actions')
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.iuran.export', request()->query()) }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm hover:bg-slate-50">Export CSV</a>
        <a href="{{ route('admin.iuran.create') }}" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">Generate Tagihan</a>
    </div>
@endsection

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Total Tagihan</p>
            <p class="mt-2 text-xl font-semibold text-slate-900">Rp{{ number_format((int) ($summary->total ?? 0), 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Total Terbayar</p>
            <p class="mt-2 text-xl font-semibold text-emerald-700">Rp{{ number_format((int) ($summary->paid ?? 0), 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Total Tunggakan</p>
            <p class="mt-2 text-xl font-semibold text-red-700">Rp{{ number_format((int) ($summary->outstanding ?? 0), 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Jumlah Tagihan</p>
            <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $summary->bills ?? 0 }}</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.iuran.index') }}" class="mt-6 flex flex-wrap items-end gap-3 rounded-xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
        <div>
            <label for="q" class="block text-xs font-medium text-slate-500">Cari KK / Nama</label>
            <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="mt-1 rounded-md border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
        </div>
        <div>
            <label for="type" class="block text-xs font-medium text-slate-500">Jenis</label>
            <select id="type" name="type" class="mt-1 rounded-md border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                <option value="">Semua</option>
                @foreach ($typeOptions as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['type'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="frequency" class="block text-xs font-medium text-slate-500">Frekuensi</label>
            <select id="frequency" name="frequency" class="mt-1 rounded-md border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                <option value="">Semua</option>
                @foreach ($frequencyOptions as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['frequency'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="status" class="block text-xs font-medium text-slate-500">Status</label>
            <select id="status" name="status" class="mt-1 rounded-md border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                <option value="">Semua</option>
                @foreach ($statusOptions as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="period" class="block text-xs font-medium text-slate-500">Periode</label>
            <input id="period" name="period" type="month" value="{{ $filters['period'] ?? '' }}" class="mt-1 rounded-md border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
        </div>
        <button class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">Filter</button>
        <a href="{{ route('admin.iuran.index') }}" class="text-sm text-slate-600 hover:underline">Reset</a>
    </form>

    <div class="mt-4 overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Periode</th>
                    <th class="px-4 py-3">KK / Kepala</th>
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
                        <td class="px-4 py-3">
                            <span class="font-medium text-slate-800">{{ $bill->family?->head_of_family_name }}</span>
                            <span class="block text-xs text-slate-500">{{ $bill->family?->maskedNoKk() }}</span>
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
                            <a href="{{ route('admin.iuran.show', $bill) }}" class="text-sm text-emerald-700 hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-4 py-6 text-center text-slate-500">Belum ada tagihan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $bills->links() }}</div>

    <div class="mt-8 rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
        <h2 class="font-semibold text-slate-900">Tunggakan per KK</h2>
        <div class="mt-3 overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-2 py-2">No KK</th>
                        <th class="px-2 py-2">Kepala Keluarga</th>
                        <th class="px-2 py-2">Blok</th>
                        <th class="px-2 py-2">Tagihan Terbuka</th>
                        <th class="px-2 py-2">Tunggakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($arrears as $row)
                        <tr>
                            <td class="px-2 py-2 font-mono text-xs">{{ $row->no_kk_last4 ? str_repeat('*', 12).$row->no_kk_last4 : '-' }}</td>
                            <td class="px-2 py-2 text-slate-700">{{ $row->head_of_family_name }}</td>
                            <td class="px-2 py-2 text-slate-600">{{ $row->address_block }}</td>
                            <td class="px-2 py-2 text-slate-600">{{ $row->open_bills }}</td>
                            <td class="px-2 py-2 font-medium text-red-700">Rp{{ number_format((int) $row->outstanding, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-2 py-4 text-center text-slate-500">Tidak ada tunggakan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection


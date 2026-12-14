@extends('layouts.srt')

@section('title', 'Iuran Sampah & Kas')

@section('content')
<div class="space-y-4">
    <!-- 1. RINGKASAN TAGIHAN & STATUS PEMBAYARAN -->
    <div class="grid gap-3 sm:grid-cols-3">
        <div class="rounded-lg border {{ $totalOutstanding > 0 ? 'border-[#D97706]/40 bg-[#D97706]/5' : 'border-[#059669]/30 bg-[#059669]/5' }} p-4 shadow-2xs">
            <span class="block text-[10px] font-semibold uppercase tracking-wider {{ $totalOutstanding > 0 ? 'text-[#D97706]' : 'text-[#059669]' }}">
                {{ $totalOutstanding > 0 ? 'TOTAL TUNGGAKAN IURAN' : 'STATUS IURAN KELUARGA' }}
            </span>
            <p class="mt-2 text-2xl font-bold {{ $totalOutstanding > 0 ? 'text-[#D97706]' : 'text-[#059669]' }}">
                Rp{{ number_format($totalOutstanding, 0, ',', '.') }}
            </p>
            <p class="mt-1 text-[11px] text-[#4c0519]/75">
                {{ $totalOutstanding > 0 ? 'Total tagihan yang belum lunas' : 'Seluruh tagihan sudah lunas' }}
            </p>
        </div>

        <div class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs">
            <span class="block text-[10px] font-semibold uppercase tracking-wider text-[#831843]">JUMLAH TAGIHAN</span>
            <p class="mt-2 text-2xl font-bold text-[#4c0519]">{{ $bills->total() }}</p>
            <p class="mt-1 text-[11px] text-[#4c0519]/70">Tagihan iuran tercatat di KK ini</p>
        </div>

        <div class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs">
            <span class="block text-[10px] font-semibold uppercase tracking-wider text-[#831843]">KETENTUAN PEMBAYARAN</span>
            <p class="mt-2 text-xs leading-5 text-[#4c0519]/85">
                Pembayaran dapat dilakukan penuh atau dicicil bertahap. Sisa tagihan dihitung otomatis setelah diverifikasi pengurus.
            </p>
        </div>
    </div>

    <!-- 2. TAMPILAN DESKTOP: Tabel Terstruktur -->
    <div class="hidden overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs md:block">
        <table class="min-w-full divide-y divide-[#9f1239]/15 text-xs">
            <thead class="bg-[#fff1f2] text-left text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                <tr>
                    <th class="px-4 py-3">Periode</th>
                    <th class="px-4 py-3">Jenis Iuran</th>
                    <th class="px-4 py-3">Nominal</th>
                    <th class="px-4 py-3">Terbayar</th>
                    <th class="px-4 py-3">Sisa Tagihan</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#9f1239]/10">
                @forelse ($bills as $bill)
                    <tr class="transition hover:bg-[#fff1f2]/50">
                        <td class="px-4 py-3 text-[#4c0519]">
                            <span class="font-bold">{{ $bill->periodLabel() }}</span>
                            <span class="block text-[11px] text-[#831843]/80">{{ $bill->frequency->label() }}</span>
                        </td>
                        <td class="px-4 py-3 font-semibold text-[#4c0519]">{{ $bill->type->label() }}</td>
                        <td class="px-4 py-3 text-[#4c0519]/85">Rp{{ number_format($bill->amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-[#059669] font-semibold">Rp{{ number_format($bill->paid_amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 font-bold {{ $bill->outstanding() > 0 ? 'text-[#e11d48]' : 'text-[#4c0519]' }}">
                            Rp{{ number_format($bill->outstanding(), 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-col items-start gap-1">
                                <x-status :status="$bill->status" />
                                @if ($bill->pendingPayment)
                                    <x-status :status="\App\Enums\DuesPaymentStatus::Pending" />
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('iuran.show', $bill) }}" class="inline-flex items-center rounded-lg border border-[#9f1239]/25 bg-[#fff1f2] px-3 py-1.5 text-xs font-semibold text-[#e11d48] transition hover:bg-[#fecdd3]/60">
                                {{ $bill->outstanding() > 0 ? 'Bayar / Detail →' : 'Detail →' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-xs text-[#4c0519]/70">Belum ada tagihan iuran tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- 3. TAMPILAN MOBILE: Kartu Tagihan Ramah Jempol -->
    <div class="space-y-2.5 md:hidden">
        @forelse ($bills as $bill)
            <a href="{{ route('iuran.show', $bill) }}" class="block rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs transition hover:border-[#e11d48] hover:bg-[#fff1f2]/40">
                <div class="flex items-start justify-between gap-2 border-b border-[#9f1239]/15 pb-3">
                    <div>
                        <span class="text-[11px] font-semibold text-[#831843]">{{ $bill->periodLabel() }} · {{ $bill->frequency->label() }}</span>
                        <h2 class="mt-0.5 text-sm font-bold text-[#4c0519]">{{ $bill->type->label() }}</h2>
                    </div>
                    <div class="flex flex-col items-end gap-1">
                        <x-status :status="$bill->status" />
                        @if ($bill->pendingPayment)
                            <x-status :status="\App\Enums\DuesPaymentStatus::Pending" />
                        @endif
                    </div>
                </div>

                <dl class="mt-3 grid grid-cols-3 gap-2 rounded-lg border border-[#9f1239]/15 bg-[#fff1f2]/50 p-2.5 text-xs">
                    <div>
                        <dt class="text-[10px] uppercase text-[#4c0519]/60">Nominal</dt>
                        <dd class="mt-0.5 font-semibold text-[#4c0519]">Rp{{ number_format($bill->amount, 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] uppercase text-[#4c0519]/60">Terbayar</dt>
                        <dd class="mt-0.5 font-semibold text-[#059669]">Rp{{ number_format($bill->paid_amount, 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] uppercase text-[#4c0519]/60">Sisa</dt>
                        <dd class="mt-0.5 font-bold {{ $bill->outstanding() > 0 ? 'text-[#e11d48]' : 'text-[#4c0519]' }}">
                            Rp{{ number_format($bill->outstanding(), 0, ',', '.') }}
                        </dd>
                    </div>
                </dl>

                <div class="mt-3 flex items-center justify-end text-xs font-bold text-[#e11d48]">
                    <span>{{ $bill->outstanding() > 0 ? 'Bayar / Lihat Detail →' : 'Lihat Detail →' }}</span>
                </div>
            </a>
        @empty
            <div class="flex flex-col items-center justify-center rounded-lg border border-dashed border-[#9f1239]/30 bg-white px-4 py-10 text-center">
                <p class="text-sm font-bold text-[#4c0519]">Belum Ada Tagihan Iuran</p>
                <p class="mt-1 max-w-xs text-xs text-[#4c0519]/70">Daftar tagihan iuran sampah dan kas lingkungan akan muncul di sini.</p>
            </div>
        @endforelse
    </div>

    @if ($bills->hasPages())
        <div class="pt-2">{{ $bills->links() }}</div>
    @endif
</div>
@endsection
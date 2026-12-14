@extends('layouts.srt')

@section('title', 'Iuran Sampah & Kas')

@section('actions')
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.iuran.export', request()->query()) }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-3.5 py-2 text-xs font-semibold uppercase tracking-wider text-[#831843] transition hover:bg-[#fecdd3]/40">
            Export CSV
        </a>
        <a href="{{ route('admin.iuran.create') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c]">
            + Generate Tagihan
        </a>
    </div>
@endsection

@section('content')
<div class="space-y-4">
    <!-- 1. KPI RINGKASAN KEUANGAN IURAN -->
    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs">
            <span class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Total Tagihan</span>
            <p class="mt-1.5 text-lg font-bold text-[#4c0519]">Rp{{ number_format((int) ($summary->total ?? 0), 0, ',', '.') }}</p>
        </div>

        <div class="rounded-lg border border-[#059669]/30 bg-[#059669]/5 p-4 shadow-2xs">
            <span class="text-[10px] font-semibold uppercase tracking-wider text-[#059669]">Total Terbayar</span>
            <p class="mt-1.5 text-lg font-bold text-[#059669]">Rp{{ number_format((int) ($summary->paid ?? 0), 0, ',', '.') }}</p>
        </div>

        <div class="rounded-lg border border-[#e11d48]/35 bg-[#fecdd3]/30 p-4 shadow-2xs">
            <span class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Total Tunggakan</span>
            <p class="mt-1.5 text-lg font-bold text-[#e11d48]">Rp{{ number_format((int) ($summary->outstanding ?? 0), 0, ',', '.') }}</p>
        </div>

        <div class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs">
            <span class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Jumlah Tagihan</span>
            <p class="mt-1.5 text-2xl font-bold text-[#4c0519]">{{ $summary->bills ?? 0 }}</p>
        </div>
    </div>

    <!-- 2. BAR FILTER TAGIHAN -->
    <form method="GET" action="{{ route('admin.iuran.index') }}" class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-6 lg:items-end">
            <div>
                <label for="q" class="block text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Cari KK / Nama</label>
                <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nama kepala / No KK..."
                       class="mt-1 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
            </div>

            <div>
                <label for="type" class="block text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Jenis Iuran</label>
                <select id="type" name="type" class="mt-1 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                    <option value="">Semua Jenis</option>
                    @foreach ($typeOptions as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['type'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="frequency" class="block text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Frekuensi</label>
                <select id="frequency" name="frequency" class="mt-1 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                    <option value="">Semua Frekuensi</option>
                    @foreach ($frequencyOptions as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['frequency'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="status" class="block text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Status</label>
                <select id="status" name="status" class="mt-1 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                    <option value="">Semua Status</option>
                    @foreach ($statusOptions as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="period" class="block text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Bulan Periode</label>
                <input id="period" name="period" type="month" value="{{ $filters['period'] ?? '' }}"
                       class="mt-1 block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="inline-flex min-h-[40px] flex-1 items-center justify-center rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c]">
                    Filter
                </button>
                <a href="{{ route('admin.iuran.index') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-3 py-2 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/40">
                    Reset
                </a>
            </div>
        </div>
    </form>

    <!-- 3. TAMPILAN MOBILE: KARTU TAGIHAN -->
    <div class="space-y-2.5 md:hidden">
        @forelse ($bills as $bill)
            <a href="{{ route('admin.iuran.show', $bill) }}" class="block rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs transition hover:border-[#e11d48] hover:bg-[#fff1f2]/40">
                <div class="flex items-start justify-between gap-2 border-b border-[#9f1239]/15 pb-2.5">
                    <div class="min-w-0">
                        <span class="text-[11px] font-semibold text-[#831843]">
                            {{ $bill->periodLabel() }} · {{ $bill->frequency->label() }}
                        </span>
                        <h3 class="mt-0.5 truncate text-sm font-bold text-[#4c0519]">{{ $bill->family?->head_of_family_name }}</h3>
                        <p class="text-[11px] text-[#831843]/80">{{ $bill->family?->maskedNoKk() }} · {{ $bill->type->label() }}</p>
                    </div>
                    <div class="flex flex-col items-end gap-1">
                        <x-status :status="$bill->status" />
                        @if ($bill->pendingPayment)
                            <x-status :status="\App\Enums\DuesPaymentStatus::Pending" />
                        @endif
                    </div>
                </div>

                <div class="mt-2.5 grid grid-cols-3 gap-2 text-xs">
                    <div>
                        <span class="block text-[10px] uppercase text-[#831843]/75">Nominal</span>
                        <span class="font-semibold text-[#4c0519]">Rp{{ number_format($bill->amount, 0, ',', '.') }}</span>
                    </div>
                    <div>
                        <span class="block text-[10px] uppercase text-[#059669]">Terbayar</span>
                        <span class="font-semibold text-[#059669]">Rp{{ number_format($bill->paid_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="text-right">
                        <span class="block text-[10px] uppercase text-[#e11d48]">Sisa</span>
                        <span class="font-bold text-[#e11d48]">Rp{{ number_format($bill->outstanding(), 0, ',', '.') }}</span>
                    </div>
                </div>
            </a>
        @empty
            <div class="rounded-lg border border-dashed border-[#9f1239]/30 bg-white px-4 py-10 text-center">
                <p class="text-sm font-bold text-[#4c0519]">Belum Ada Tagihan Iuran</p>
                <p class="mt-1 text-xs text-[#4c0519]/70">Gunakan tombol Generate Tagihan di atas untuk membuat tagihan massal.</p>
            </div>
        @endforelse
    </div>

    <!-- 4. TAMPILAN DESKTOP: TABEL TAGIHAN -->
    <div class="hidden overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs md:block">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#9f1239]/15 text-xs">
                <thead class="bg-[#fff1f2] text-left text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                    <tr>
                        <th class="px-4 py-3">Periode</th>
                        <th class="px-4 py-3">KK / Kepala Keluarga</th>
                        <th class="px-4 py-3">Jenis</th>
                        <th class="px-4 py-3 text-right">Nominal</th>
                        <th class="px-4 py-3 text-right">Terbayar</th>
                        <th class="px-4 py-3 text-right">Sisa</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#9f1239]/10">
                    @forelse ($bills as $bill)
                        <tr class="transition hover:bg-[#fff1f2]/50">
                            <td class="px-4 py-3 text-[#4c0519]/85">
                                <span class="font-semibold">{{ $bill->periodLabel() }}</span>
                                <span class="block text-[10px] text-[#831843]/75">{{ $bill->frequency->label() }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="font-bold text-[#4c0519]">{{ $bill->family?->head_of_family_name }}</span>
                                <span class="block text-[11px] text-[#831843]/80">{{ $bill->family?->maskedNoKk() }}</span>
                            </td>
                            <td class="px-4 py-3 font-semibold text-[#4c0519]">{{ $bill->type->label() }}</td>
                            <td class="px-4 py-3 text-right text-[#4c0519]/85">Rp{{ number_format($bill->amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right font-semibold text-[#059669]">Rp{{ number_format($bill->paid_amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right font-bold text-[#e11d48]">Rp{{ number_format($bill->outstanding(), 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                <x-status :status="$bill->status" />
                                @if ($bill->pendingPayment)
                                    <span class="mt-1 block"><x-status :status="\App\Enums\DuesPaymentStatus::Pending" /></span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.iuran.show', $bill) }}" class="inline-flex items-center rounded-lg border border-[#9f1239]/25 bg-[#fff1f2] px-3 py-1.5 text-xs font-semibold text-[#e11d48] transition hover:bg-[#fecdd3]/60">
                                    Detail &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-xs text-[#4c0519]/70">Belum ada tagihan iuran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($bills->hasPages())
        <div class="pt-1">{{ $bills->links() }}</div>
    @endif

    <!-- 5. REKAP TUNGGAKAN PER KK -->
    <section class="overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs">
        <div class="border-b border-[#9f1239]/15 bg-[#fff1f2] px-4 py-3 sm:px-5">
            <h2 class="text-xs font-bold uppercase tracking-wider text-[#831843]">Rekap Tunggakan per Kartu Keluarga (KK)</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#9f1239]/15 text-xs">
                <thead class="bg-[#fff1f2]/50 text-left text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                    <tr>
                        <th class="px-4 py-3">No KK</th>
                        <th class="px-4 py-3">Kepala Keluarga</th>
                        <th class="px-4 py-3">Blok / Alamat</th>
                        <th class="px-4 py-3 text-center">Tagihan Terbuka</th>
                        <th class="px-4 py-3 text-right">Total Tunggakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#9f1239]/10">
                    @forelse ($arrears as $row)
                        <tr class="transition hover:bg-[#fff1f2]/40">
                            <td class="whitespace-nowrap px-4 py-3 font-semibold text-[#831843]">{{ $row->no_kk_last4 ? str_repeat('*', 12).$row->no_kk_last4 : '-' }}</td>
                            <td class="px-4 py-3 font-bold text-[#4c0519]">{{ $row->head_of_family_name }}</td>
                            <td class="px-4 py-3 text-[#4c0519]/80">{{ $row->address_block }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-block rounded bg-[#fecdd3]/80 px-2 py-0.5 text-[10px] font-bold text-[#831843]">
                                    {{ $row->open_bills }} Tagihan
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-right font-bold text-[#e11d48]">Rp{{ number_format((int) $row->outstanding, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-xs text-[#4c0519]/70">Tidak ada tunggakan aktif saat ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
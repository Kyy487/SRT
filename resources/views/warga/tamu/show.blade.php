@extends('layouts.srt')

@section('title', 'Detail Tamu')

@section('actions')
    <a href="{{ route('tamu.index') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-3.5 py-2 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/40">
        ← Kembali
    </a>
@endsection

@section('content')
<div class="mx-auto max-w-3xl space-y-4">
    <!-- 1. KARTU DETAIL LAPORAN TAMU -->
    <section class="overflow-hidden rounded-lg border border-[#9f1239]/30 bg-white shadow-2xs">
        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-[#9f1239]/15 bg-[#831843] px-4 py-4 text-white sm:px-5">
            <div>
                <span class="block text-[10px] font-semibold uppercase tracking-wider text-[#fecdd3]">
                    KUNJUNGAN {{ $tamu->visit_at->translatedFormat('d F Y, H:i') }} WIB
                </span>
                <h2 class="mt-0.5 text-base font-bold sm:text-lg">{{ $tamu->guest_name }}</h2>
            </div>
            <x-status :status="$tamu->status" />
        </div>

        <div class="space-y-4 p-4 sm:p-5">
            <!-- Informasi Tamu & Kunjungan -->
            <dl class="grid gap-3 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2]/40 p-3.5 text-xs sm:grid-cols-2">
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Jumlah Tamu</dt>
                    <dd class="mt-1 font-bold text-[#4c0519]">{{ $tamu->guest_count }} Orang</dd>
                </div>
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Nomor WhatsApp</dt>
                    <dd class="mt-1 font-bold text-[#4c0519]">{{ $tamu->guest_phone }}</dd>
                </div>
                <div class="border-t border-[#9f1239]/15 pt-2.5 sm:col-span-2">
                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Alamat / Kota Asal</dt>
                    <dd class="mt-1 font-semibold text-[#4c0519]">{{ $tamu->guest_address }}</dd>
                </div>
                <div class="border-t border-[#9f1239]/15 pt-2.5 sm:col-span-2">
                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Tujuan Kunjungan</dt>
                    <dd class="mt-1 font-semibold text-[#4c0519]">{{ $tamu->purpose }}</dd>
                </div>
                <div class="border-t border-[#9f1239]/15 pt-2.5">
                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Rencana Pulang</dt>
                    <dd class="mt-1 font-bold text-[#4c0519]">{{ $tamu->leave_at?->translatedFormat('d F Y, H:i') ? $tamu->leave_at->translatedFormat('d F Y, H:i') . ' WIB' : '—' }}</dd>
                </div>
                <div class="border-t border-[#9f1239]/15 pt-2.5">
                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Plat Kendaraan</dt>
                    <dd class="mt-1 font-bold uppercase text-[#4c0519]">{{ $tamu->vehicle_plate ?: '—' }}</dd>
                </div>
                <div class="border-t border-[#9f1239]/15 pt-2.5">
                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Pelapor</dt>
                    <dd class="mt-1 font-semibold text-[#4c0519]">{{ $tamu->reporter?->name ?? '—' }}</dd>
                </div>
                <div class="border-t border-[#9f1239]/15 pt-2.5">
                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Kartu Keluarga</dt>
                    <dd class="mt-1 font-semibold text-[#831843]">{{ $tamu->family?->maskedNoKk() ?? '—' }}</dd>
                </div>
                @if ($tamu->notes)
                    <div class="border-t border-[#9f1239]/15 pt-2.5 sm:col-span-2">
                        <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Catatan Tambahan</dt>
                        <dd class="mt-1 whitespace-pre-line leading-relaxed text-[#4c0519]">{{ $tamu->notes }}</dd>
                    </div>
                @endif
            </dl>
        </div>
    </section>

    <!-- 2. FORM PEMBATALAN LAPORAN -->
    @can('cancel', $tamu)
        <section class="overflow-hidden rounded-lg border border-[#e11d48]/40 bg-white shadow-2xs">
            <div class="border-b border-[#e11d48]/20 bg-[#fecdd3]/40 px-4 py-3 sm:px-5">
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#831843]">Batalkan Laporan Tamu</h3>
                <p class="mt-0.5 text-[11px] text-[#831843]/85">Gunakan opsi ini jika rencana kunjungan dibatalkan.</p>
            </div>

            <form method="POST" action="{{ route('tamu.cancel', $tamu) }}" class="space-y-3 p-4 sm:p-5">
                @csrf
                <div>
                    <label for="note" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Alasan Pembatalan</label>
                    <textarea id="note" name="note" rows="3" maxlength="1000"
                              placeholder="Tuliskan alasan pembatalan kunjungan tamu..."
                              class="mt-1.5 block w-full rounded-lg border-[#9f1239]/30 bg-white text-xs leading-relaxed text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">{{ old('note') }}</textarea>
                    <x-input-error :messages="$errors->get('note')" class="mt-1" />
                </div>
                <button type="submit" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-[#e11d48] px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c] sm:w-auto">
                    Batalkan Laporan Tamu
                </button>
            </form>
        </section>
    @endcan
</div>
@endsection
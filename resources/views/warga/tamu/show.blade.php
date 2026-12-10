@extends('layouts.srt')

@section('title', 'Detail Tamu')

@section('content')
    <div class="max-w-3xl space-y-5">
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">{{ $tamu->guest_name }}</h2>
                    <p class="text-sm text-slate-500">{{ $tamu->visit_at->translatedFormat('d F Y, H:i') }}</p>
                </div>
                <x-status :status="$tamu->status" />
            </div>

            <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-slate-500">Jumlah Tamu</dt>
                    <dd class="text-slate-800">{{ $tamu->guest_count }} orang</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Nomor WhatsApp</dt>
                    <dd class="text-slate-800">{{ $tamu->guest_phone }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-slate-500">Alamat/Asal</dt>
                    <dd class="text-slate-800">{{ $tamu->guest_address }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-slate-500">Tujuan Kunjungan</dt>
                    <dd class="text-slate-800">{{ $tamu->purpose }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Rencana Pulang</dt>
                    <dd class="text-slate-800">{{ $tamu->leave_at?->translatedFormat('d F Y, H:i') ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Plat Kendaraan</dt>
                    <dd class="text-slate-800">{{ $tamu->vehicle_plate ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Pelapor</dt>
                    <dd class="text-slate-800">{{ $tamu->reporter?->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">KK</dt>
                    <dd class="text-slate-800">{{ $tamu->family?->maskedNoKk() ?? '-' }}</dd>
                </div>
                @if ($tamu->notes)
                    <div class="sm:col-span-2">
                        <dt class="text-slate-500">Catatan</dt>
                        <dd class="whitespace-pre-line text-slate-800">{{ $tamu->notes }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        @can('cancel', $tamu)
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <h3 class="font-semibold text-slate-900">Batalkan Laporan</h3>
                <form method="POST" action="{{ route('tamu.cancel', $tamu) }}" class="mt-3 space-y-3">
                    @csrf
                    <div>
                        <label for="note" class="block text-sm font-medium text-slate-700">Alasan pembatalan</label>
                        <textarea id="note" name="note" rows="3" maxlength="1000"
                                  class="mt-1 w-full rounded-md border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('note') }}</textarea>
                    </div>
                    <button class="rounded-lg bg-red-700 px-4 py-2 text-sm font-medium text-white hover:bg-red-600">Batalkan Laporan</button>
                </form>
            </div>
        @endcan

        <a href="{{ route('tamu.index') }}" class="text-sm text-slate-600 hover:underline">Kembali</a>
    </div>
@endsection


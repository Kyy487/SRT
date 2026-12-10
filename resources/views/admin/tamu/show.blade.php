@extends('layouts.srt')

@section('title', 'Tinjau Laporan Tamu')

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
                <div>
                    <dt class="text-slate-500">Kepala Keluarga</dt>
                    <dd class="text-slate-800">{{ $tamu->family?->head_of_family_name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Dilaporkan</dt>
                    <dd class="text-slate-800">{{ $tamu->created_at->translatedFormat('d F Y, H:i') }}</dd>
                </div>
                @if ($tamu->notes)
                    <div class="sm:col-span-2">
                        <dt class="text-slate-500">Catatan</dt>
                        <dd class="whitespace-pre-line text-slate-800">{{ $tamu->notes }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        @if (! empty($actionOptions))
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <h3 class="font-semibold text-slate-900">Ubah Status</h3>
                <form method="POST" action="{{ route('admin.tamu.status', $tamu) }}" class="mt-3 space-y-3">
                    @csrf
                    <div>
                        <label for="status" class="block text-sm font-medium text-slate-700">Status baru</label>
                        <select id="status" name="status" class="mt-1 w-full rounded-md border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                            @foreach ($actionOptions as $value => $label)
                                <option value="{{ $value }}" @selected(old('status') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="note" class="block text-sm font-medium text-slate-700">Catatan (wajib saat membatalkan)</label>
                        <textarea id="note" name="note" rows="3" maxlength="1000"
                                  class="mt-1 w-full rounded-md border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('note') }}</textarea>
                    </div>
                    <button class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">Simpan Status</button>
                </form>
            </div>
        @endif

        <a href="{{ route('admin.tamu.index') }}" class="text-sm text-slate-600 hover:underline">Kembali</a>
    </div>
@endsection


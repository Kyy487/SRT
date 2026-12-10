@extends('layouts.srt')

@section('title', 'Lapor Tamu')

@section('content')
    <form method="POST" action="{{ route('tamu.store') }}" class="max-w-2xl space-y-4 rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
        @csrf

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="guest_name" class="block text-sm font-medium text-slate-700">Nama Tamu</label>
                <input id="guest_name" name="guest_name" value="{{ old('guest_name') }}" maxlength="150"
                       class="mt-1 w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
            </div>
            <div>
                <label for="guest_phone" class="block text-sm font-medium text-slate-700">Nomor WhatsApp</label>
                <input id="guest_phone" name="guest_phone" value="{{ old('guest_phone') }}" maxlength="20"
                       placeholder="6281234567890"
                       class="mt-1 w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                <p class="mt-1 text-xs text-slate-500">Diawali 628.</p>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="guest_count" class="block text-sm font-medium text-slate-700">Jumlah Tamu</label>
                <input id="guest_count" name="guest_count" type="number" min="1" max="20" value="{{ old('guest_count', 1) }}"
                       class="mt-1 w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
            </div>
            <div>
                <label for="vehicle_plate" class="block text-sm font-medium text-slate-700">Plat Kendaraan (opsional)</label>
                <input id="vehicle_plate" name="vehicle_plate" value="{{ old('vehicle_plate') }}" maxlength="15"
                       placeholder="B 1234 XYZ"
                       class="mt-1 w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
            </div>
        </div>

        <div>
            <label for="guest_address" class="block text-sm font-medium text-slate-700">Alamat/Asal Tamu</label>
            <input id="guest_address" name="guest_address" value="{{ old('guest_address') }}" maxlength="255"
                   class="mt-1 w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
        </div>

        <div>
            <label for="purpose" class="block text-sm font-medium text-slate-700">Tujuan Kunjungan</label>
            <input id="purpose" name="purpose" value="{{ old('purpose') }}" maxlength="150"
                   class="mt-1 w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="visit_at" class="block text-sm font-medium text-slate-700">Waktu Kunjungan</label>
                <input id="visit_at" name="visit_at" type="datetime-local"
                       value="{{ old('visit_at', now()->addHour()->format('Y-m-d\TH:i')) }}"
                       class="mt-1 w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
            </div>
            <div>
                <label for="leave_at" class="block text-sm font-medium text-slate-700">Rencana Pulang (opsional)</label>
                <input id="leave_at" name="leave_at" type="datetime-local" value="{{ old('leave_at') }}"
                       class="mt-1 w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
            </div>
        </div>

        <div>
            <label for="notes" class="block text-sm font-medium text-slate-700">Catatan (opsional)</label>
            <textarea id="notes" name="notes" rows="3" maxlength="1000"
                      class="mt-1 w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">{{ old('notes') }}</textarea>
        </div>

        <div class="flex items-center gap-3">
            <button class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">Kirim Laporan</button>
            <a href="{{ route('tamu.index') }}" class="text-sm text-slate-600 hover:underline">Batal</a>
        </div>
    </form>
@endsection

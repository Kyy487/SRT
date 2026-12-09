@extends('layouts.srt')

@section('title', 'Generate Tagihan Iuran')

@section('content')
    <form method="POST" action="{{ route('admin.iuran.store') }}" class="max-w-2xl space-y-4 rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200"
          x-data='{
              defaults: @json($defaults),
              type: "{{ old('type', 'sampah') }}",
              frequency: "{{ old('frequency', 'mingguan') }}",
              hint() { return ((this.defaults[this.type] ?? {})[this.frequency] ?? 0); }
          }'>
        @csrf

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="type" class="block text-sm font-medium text-slate-700">Jenis Iuran</label>
                <select id="type" name="type" x-model="type" class="mt-1 w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                    @foreach ($typeOptions as $value => $label)
                        <option value="{{ $value }}" @selected(old('type', 'sampah') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="frequency" class="block text-sm font-medium text-slate-700">Frekuensi</label>
                <select id="frequency" name="frequency" x-model="frequency" class="mt-1 w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                    @foreach ($frequencyOptions as $value => $label)
                        <option value="{{ $value }}" @selected(old('frequency', 'mingguan') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="period_start" class="block text-sm font-medium text-slate-700">Tanggal Mulai Periode</label>
                <input id="period_start" name="period_start" type="date" value="{{ old('period_start', now()->toDateString()) }}"
                       class="mt-1 w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                <p class="mt-1 text-xs text-slate-500">Mingguan otomatis Senin–Minggu; bulanan otomatis 1–akhir bulan.</p>
            </div>
            <div>
                <label for="due_date" class="block text-sm font-medium text-slate-700">Jatuh Tempo (opsional)</label>
                <input id="due_date" name="due_date" type="date" value="{{ old('due_date') }}"
                       class="mt-1 w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                <p class="mt-1 text-xs text-slate-500">Kosongkan untuk memakai akhir periode.</p>
            </div>
        </div>

        <div>
            <label for="amount" class="block text-sm font-medium text-slate-700">Nominal (opsional)</label>
            <input id="amount" name="amount" type="number" min="1" value="{{ old('amount') }}"
                   :placeholder="'Default: Rp ' + hint().toLocaleString('id-ID')"
                   class="mt-1 w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
            <p class="mt-1 text-xs text-slate-500">Kosongkan untuk memakai nominal default <span x-text="'Rp ' + hint().toLocaleString('id-ID')"></span>.</p>
        </div>

        <div class="rounded-lg bg-slate-50 p-3 text-sm text-slate-600">
            Tagihan dibuat untuk semua KK. Periode yang sudah ada dilewati; periode tumpang-tindih untuk jenis yang sama dilewati dan dihitung sebagai bentrok.
        </div>

        <div class="flex items-center gap-3">
            <button class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">Generate</button>
            <a href="{{ route('admin.iuran.index') }}" class="text-sm text-slate-600 hover:underline">Batal</a>
        </div>
    </form>
@endsection

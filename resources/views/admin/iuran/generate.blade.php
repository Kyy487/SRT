@extends('layouts.srt')

@section('title', 'Generate Tagihan Iuran')

@section('actions')
    <a href="{{ route('admin.iuran.index') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-3.5 py-2 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/40">
        ← Kembali
    </a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.iuran.store') }}" class="mx-auto max-w-3xl space-y-4"
      x-data='{
          defaults: @json($defaults),
          type: "{{ old('type', 'sampah') }}",
          frequency: "{{ old('frequency', 'mingguan') }}",
          hint() { return ((this.defaults[this.type] ?? {})[this.frequency] ?? 0); }
      }'>
    @csrf

    <div class="overflow-hidden rounded-lg border border-[#9f1239]/30 bg-white shadow-2xs">
        <!-- Header Form -->
        <div class="border-b border-[#9f1239]/15 bg-[#831843] px-4 py-3.5 text-white sm:px-5">
            <span class="block text-[10px] font-semibold uppercase tracking-wider text-[#fecdd3]">KEUANGAN &amp; KAS RT</span>
            <h2 class="mt-0.5 text-sm font-bold">Generate Tagihan Iuran Massal</h2>
        </div>

        <div class="space-y-4 p-4 sm:p-5">
            <!-- Jenis Iuran & Frekuensi -->
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="type" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Jenis Iuran</label>
                    <select id="type" name="type" x-model="type"
                            class="mt-1.5 block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-semibold text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                        @foreach ($typeOptions as $value => $label)
                            <option value="{{ $value }}" @selected(old('type', 'sampah') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('type')" class="mt-1" />
                </div>

                <div>
                    <label for="frequency" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Frekuensi Tagihan</label>
                    <select id="frequency" name="frequency" x-model="frequency"
                            class="mt-1.5 block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-semibold text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                        @foreach ($frequencyOptions as $value => $label)
                            <option value="{{ $value }}" @selected(old('frequency', 'mingguan') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('frequency')" class="mt-1" />
                </div>
            </div>

            <!-- Periode & Jatuh Tempo -->
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="period_start" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Tanggal Mulai Periode</label>
                    <input id="period_start" name="period_start" type="date" value="{{ old('period_start', now()->toDateString()) }}"
                           class="mt-1.5 block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                    <p class="mt-1 text-[11px] leading-relaxed text-[#831843]/80">Mingguan otomatis Senin–Minggu; bulanan otomatis tanggal 1–akhir bulan.</p>
                    <x-input-error :messages="$errors->get('period_start')" class="mt-1" />
                </div>

                <div>
                    <label for="due_date" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Jatuh Tempo (Opsional)</label>
                    <input id="due_date" name="due_date" type="date" value="{{ old('due_date') }}"
                           class="mt-1.5 block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                    <p class="mt-1 text-[11px] leading-relaxed text-[#831843]/80">Kosongkan untuk otomatis memakai tanggal akhir periode.</p>
                    <x-input-error :messages="$errors->get('due_date')" class="mt-1" />
                </div>
            </div>

            <!-- Nominal -->
            <div>
                <label for="amount" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Nominal Tagihan (Opsional)</label>
                <input id="amount" name="amount" type="number" min="1" value="{{ old('amount') }}"
                       :placeholder="'Default: Rp ' + hint().toLocaleString('id-ID')"
                       class="mt-1.5 block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-bold text-[#4c0519] placeholder:font-normal placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
                <p class="mt-1 text-[11px] text-[#831843]/85">
                    Kosongkan untuk memakai tarif default:
                    <span class="rounded bg-[#fecdd3] px-1.5 py-0.5 font-bold text-[#831843]" x-text="'Rp ' + hint().toLocaleString('id-ID')"></span>
                </p>
                <x-input-error :messages="$errors->get('amount')" class="mt-1" />
            </div>

            <!-- Catatan Sistem -->
            <div class="rounded-lg border border-[#9f1239]/25 bg-[#fff1f2]/60 p-3.5 text-xs leading-relaxed text-[#831843]">
                <p class="font-bold uppercase tracking-wider text-[11px]">Aturan Pembuatan Tagihan</p>
                <p class="mt-1 text-[#4c0519]/85">
                    Tagihan akan dibuat serentak untuk seluruh Kartu Keluarga (KK) aktif. Periode yang sudah ada akan dilewati otomatis, dan periode yang tumpang-tindih untuk jenis iuran yang sama akan dihitung sebagai bentrok.
                </p>
            </div>
        </div>
    </div>

    <!-- Baris Tombol Aksi -->
    <div class="flex flex-col-reverse gap-2.5 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('admin.iuran.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-[#831843] transition hover:bg-[#fecdd3]/40">
            Batal
        </a>
        <button type="submit" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-[#e11d48] px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c] sm:w-auto">
            Generate Tagihan Sekarang →
        </button>
    </div>
</form>
@endsection
@extends('layouts.srt')

@section('title', 'Data Kependudukan')

@section('actions')
    <a href="{{ route('admin.kependudukan.export', request()->only(['q', 'occupancy', 'category'])) }}"
       class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">Ekspor CSV</a>
@endsection

@section('content')
    <form method="GET" class="mb-5 grid gap-3 rounded-xl bg-white p-4 shadow-sm ring-1 ring-slate-200 sm:grid-cols-4">
        <input name="q" value="{{ request('q') }}" placeholder="Cari nama / KK / blok"
               class="rounded-md border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
        <select name="occupancy" class="rounded-md border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            <option value="">Semua status huni</option>
            @foreach ($occupancyOptions as $value => $label)
                <option value="{{ $value }}" @selected(request('occupancy') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="category" class="rounded-md border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            <option value="">Semua kategori</option>
            <option value="balita" @selected(request('category') === 'balita')>Ada Balita</option>
            <option value="lansia" @selected(request('category') === 'lansia')>Ada Lansia</option>
            <option value="bansos" @selected(request('category') === 'bansos')>Penerima Bansos</option>
        </select>
        <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Terapkan</button>
    </form>

    <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">No. KK</th>
                    <th class="px-4 py-3">Kepala Keluarga</th>
                    <th class="px-4 py-3">Blok</th>
                    <th class="px-4 py-3">Status Huni</th>
                    <th class="px-4 py-3">Anggota</th>
                    <th class="px-4 py-3">Akun</th>
                    <th class="px-4 py-3">Bansos</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($families as $family)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs">{{ $family->maskedNoKk() }}</td>
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $family->head_of_family_name }}</td>
                        <td class="px-4 py-3">{{ $family->address_block }}</td>
                        <td class="px-4 py-3">{{ $family->occupancy_status->label() }}</td>
                        <td class="px-4 py-3">{{ $family->members_count }}</td>
                        <td class="px-4 py-3">{{ $family->users_count }}</td>
                        <td class="px-4 py-3">{{ $family->is_bansos_recipient ? 'Ya' : 'Tidak' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center">
                            <p class="font-medium text-slate-700">Tidak ada KK yang cocok.</p>
                            <p class="mt-1 text-xs text-slate-500">Ubah atau hapus filter untuk melihat data lain.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $families->links() }}</div>
@endsection


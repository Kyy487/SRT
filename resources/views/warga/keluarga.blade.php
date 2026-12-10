@extends('layouts.srt')

@section('title', 'Data Keluarga')

@section('actions')
    <a href="{{ route('perubahan.create') }}" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">
        Ajukan Perubahan
    </a>
@endsection

@section('content')
    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Nomor KK</p>
            <p class="mt-1 font-semibold text-slate-900">{{ $family->maskedNoKk() }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Kepala Keluarga</p>
            <p class="mt-1 font-semibold text-slate-900">{{ $family->head_of_family_name }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Blok / Alamat</p>
            <p class="mt-1 font-semibold text-slate-900">{{ $family->address_block }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Status Huni</p>
            <p class="mt-1 font-semibold text-slate-900">{{ $family->occupancy_status->label() }}</p>
        </div>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">NIK</th>
                    <th class="px-4 py-3">Hubungan</th>
                    <th class="px-4 py-3">L/P</th>
                    <th class="px-4 py-3">Usia</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($members as $member)
                    <tr class="{{ $member->is_alive ? '' : 'text-slate-400' }}">
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $member->full_name }}</td>
                        <td class="px-4 py-3 font-mono text-xs">{{ $member->maskedNik() }}</td>
                        <td class="px-4 py-3">{{ $member->relationship->label() }}</td>
                        <td class="px-4 py-3">{{ $member->gender->value }}</td>
                        <td class="px-4 py-3">{{ $member->age() }} th</td>
                        <td class="px-4 py-3">{{ $ageCategory->label($ageCategory->of($member->birth_date)) }}</td>
                        <td class="px-4 py-3">
                            <x-status :status="$member->is_alive ? 'approved' : 'rejected'" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-slate-500">Data anggota belum tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection


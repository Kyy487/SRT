@extends('layouts.srt')

@section('title', 'Pengaduan Warga')

@section('content')
    <form method="GET" action="{{ route('admin.pengaduan.index') }}" class="mb-4 flex flex-wrap items-end gap-3 rounded-xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
        <div>
            <label for="status" class="block text-xs font-medium text-slate-500">Status</label>
            <select id="status" name="status" class="mt-1 rounded-md border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                <option value="">Semua</option>
                @foreach ($statusOptions as $value => $label)
                    <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="category" class="block text-xs font-medium text-slate-500">Kategori</label>
            <select id="category" name="category" class="mt-1 rounded-md border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                <option value="">Semua</option>
                @foreach ($categoryOptions as $value => $label)
                    <option value="{{ $value }}" @selected($category === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">Filter</button>
        <a href="{{ route('admin.pengaduan.index') }}" class="text-sm text-slate-600 hover:underline">Reset</a>
    </form>

    <div class="space-y-4">
        @forelse ($complaints as $item)
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="font-semibold text-slate-900">{{ $item->title }}</p>
                        <p class="text-xs text-slate-500">
                            {{ $item->category->label() }} Â· {{ $item->reporter?->name }} Â· KK {{ $item->family?->maskedNoKk() }}
                            Â· {{ $item->created_at->translatedFormat('d M Y, H:i') }}
                        </p>
                    </div>
                    <x-status :status="$item->status" />
                </div>
                <p class="mt-3 text-sm text-slate-700">{{ Str::limit($item->description, 180) }}</p>
                <a href="{{ route('admin.pengaduan.show', $item) }}" class="mt-3 inline-block text-sm text-emerald-700 hover:underline">Tinjau</a>
            </div>
        @empty
            <p class="text-sm text-slate-500">Tidak ada pengaduan.</p>
        @endforelse
    </div>

    <div class="mt-4">{{ $complaints->links() }}</div>
@endsection


@extends('layouts.srt')

@section('title', 'Permohonan Surat')

@section('content')
    <div class="mb-4 flex flex-wrap gap-2 text-sm">
        <a href="{{ route('admin.surat.index') }}"
           class="rounded-full px-3 py-1 {{ $status === '' ? 'bg-emerald-700 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200' }}">Semua</a>
        @foreach (\App\Enums\LetterStatus::cases() as $case)
            <a href="{{ route('admin.surat.index', ['status' => $case->value]) }}"
               class="rounded-full px-3 py-1 {{ $status === $case->value ? 'bg-emerald-700 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200' }}">
                {{ $case->label() }}
            </a>
        @endforeach
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Pemohon</th>
                    <th class="px-4 py-3">Jenis</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($letters as $letter)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-medium text-slate-800">{{ $letter->user->name }}</p>
                            <p class="text-xs text-slate-500">{{ $letter->user->family->maskedNoKk() }}</p>
                        </td>
                        <td class="px-4 py-3">{{ $letter->letter_type->label() }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $letter->created_at->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3"><x-status :status="$letter->status" /></td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.surat.show', $letter) }}" class="text-sm text-emerald-700 hover:underline">Proses</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-slate-500">Tidak ada permohonan surat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $letters->links() }}</div>
@endsection


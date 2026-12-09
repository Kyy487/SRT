@extends('layouts.srt')

@section('title', 'Ubah Agenda')

@section('content')
    <form method="POST" action="{{ route('admin.kalender.update', $event) }}" class="max-w-2xl space-y-4 rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
        @csrf @method('PUT')
        @include('admin.kalender._form', ['event' => $event])
        <div class="flex gap-3">
            <x-primary-button>Perbarui</x-primary-button>
            <a href="{{ route('admin.kalender.index') }}" class="rounded-md px-4 py-2 text-sm text-slate-600 hover:underline">Batal</a>
        </div>
    </form>
@endsection

@extends('layouts.srt')

@section('title', 'Buat Pengumuman')

@section('content')
    <form method="POST" action="{{ route('admin.pengumuman.store') }}" class="max-w-2xl space-y-4 rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
        @csrf
        @include('admin.pengumuman._form', ['announcement' => null])
        <div class="flex gap-3">
            <x-primary-button>Publikasikan</x-primary-button>
            <a href="{{ route('admin.pengumuman.index') }}" class="rounded-md px-4 py-2 text-sm text-slate-600 hover:underline">Batal</a>
        </div>
    </form>
@endsection

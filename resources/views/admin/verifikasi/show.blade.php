@extends('layouts.srt')

@section('title', 'Tinjau Verifikasi')

@section('content')
    <div class="max-w-3xl space-y-5">
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <div class="flex items-start justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">{{ $request->requester->name }}</h2>
                    <p class="text-sm text-slate-500">{{ $request->requester->email }} Â· {{ $request->requester->phone_whatsapp }}</p>
                </div>
                <x-status :status="$request->status" />
            </div>

            <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-slate-500">NIK</dt>
                    <dd class="font-mono text-slate-800">{{ \App\Support\IdentityNumber::mask($request->payload['nik'] ?? null) ?? (($request->payload['nik_last4'] ?? null) ? '************'.$request->payload['nik_last4'] : '-') }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">No. KK</dt>
                    <dd class="font-mono text-slate-800">{{ $request->requester->family->maskedNoKk() }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Akun di KK</dt>
                    <dd class="text-slate-800">{{ $request->requester->family->users()->count() }} akun</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Jenis Kelamin</dt>
                    <dd class="text-slate-800">{{ ucfirst($request->payload['gender'] ?? '-') }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Tanggal Lahir</dt>
                    <dd class="text-slate-800">{{ $request->payload['birth_date'] ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Hubungan</dt>
                    <dd class="text-slate-800">{{ str_replace('_', ' ', $request->payload['relationship'] ?? '-') }}</dd>
                </div>
            </dl>

            <div class="mt-4 flex flex-wrap gap-3 text-sm">
                <a href="{{ route('admin.verifikasi.file', [$request, 'kk']) }}" target="_blank"
                   class="rounded-lg border border-slate-300 px-3 py-1.5 hover:bg-slate-50">Lihat Foto KK</a>
                <a href="{{ route('admin.verifikasi.file', [$request, 'ktp']) }}" target="_blank"
                   class="rounded-lg border border-slate-300 px-3 py-1.5 hover:bg-slate-50">Lihat Foto KTP</a>
            </div>

            @if ($request->admin_notes)
                <p class="mt-4 rounded-lg bg-slate-50 p-3 text-sm text-slate-600">Catatan: {{ $request->admin_notes }}</p>
            @endif
        </div>

        @if ($request->status->value === 'pending')
            <div class="grid gap-4 sm:grid-cols-2">
                <form method="POST" action="{{ route('admin.verifikasi.approve', $request) }}">
                    @csrf
                    <button class="w-full rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">
                        Setujui Verifikasi
                    </button>
                </form>

                <form method="POST" action="{{ route('admin.verifikasi.reject', $request) }}" class="space-y-2">
                    @csrf
                    <textarea name="admin_notes" rows="2" placeholder="Alasan penolakan (wajib)"
                              class="block w-full rounded-md border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('admin_notes') }}</textarea>
                    <button class="w-full rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-500">
                        Tolak Verifikasi
                    </button>
                </form>
            </div>
        @endif

        <a href="{{ route('admin.verifikasi.index') }}" class="text-sm text-slate-600 hover:underline">Kembali</a>
    </div>
@endsection


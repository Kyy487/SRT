@extends('layouts.srt')

@section('title', 'Permohonan Surat')

@section('content')
<div class="space-y-4">
    <!-- 1. BANNER PERMOHONAN SURAT -->
    <div class="flex items-center justify-between rounded-lg border border-[#9f1239]/25 bg-white px-4 py-3 shadow-2xs">
        <div>
            <span class="inline-block rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
                LAYANAN ADMINISTRASI &amp; SURAT PENGANTAR
            </span>
            <p class="mt-1 text-xs text-[#4c0519]/80">
                Verifikasi permohonan surat pengantar RT, surat domisili, dan dokumen keterangan warga.
            </p>
        </div>
        <span class="hidden shrink-0 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2] px-3 py-1.5 text-xs font-bold text-[#831843] sm:inline-block">
            {{ $letters->total() }} Permohonan
        </span>
    </div>

    <!-- 2. FILTER PILL STATUS SURAT -->
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.surat.index') }}"
           class="inline-flex min-h-[36px] items-center rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $status === '' ? 'bg-[#831843] text-white shadow-2xs' : 'border border-[#9f1239]/25 bg-white text-[#831843] hover:bg-[#fecdd3]/40' }}">
            Semua
        </a>
        @foreach (\App\Enums\LetterStatus::cases() as $case)
            <a href="{{ route('admin.surat.index', ['status' => $case->value]) }}"
               class="inline-flex min-h-[36px] items-center rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $status === $case->value ? 'bg-[#831843] text-white shadow-2xs' : 'border border-[#9f1239]/25 bg-white text-[#831843] hover:bg-[#fecdd3]/40' }}">
                {{ $case->label() }}
            </a>
        @endforeach
    </div>

    <!-- 3. TAMPILAN MOBILE: KARTU PERMOHONAN SURAT -->
    <div class="space-y-2.5 md:hidden">
        @forelse ($letters as $letter)
            <article class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs">
                <div class="flex items-start justify-between gap-2 border-b border-[#9f1239]/15 pb-2.5">
                    <div class="min-w-0">
                        <span class="inline-block rounded bg-[#fecdd3]/80 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#831843]">
                            {{ $letter->letter_type->label() }}
                        </span>
                        <h3 class="mt-1.5 truncate text-sm font-bold text-[#4c0519]">{{ $letter->user->name }}</h3>
                        <p class="mt-0.5 text-[11px] text-[#831843]/80">
                            KK {{ $letter->user->family?->maskedNoKk() ?? '—' }} · {{ $letter->created_at->translatedFormat('d M Y') }}
                        </p>
                    </div>
                    <x-status :status="$letter->status" />
                </div>

                <div class="mt-3">
                    <a href="{{ route('admin.surat.show', $letter) }}"
                       class="inline-flex min-h-[38px] w-full items-center justify-center rounded-lg border border-[#9f1239]/30 bg-[#fff1f2] px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-[#e11d48] transition hover:bg-[#fecdd3]/60">
                        Proses Surat →
                    </a>
                </div>
            </article>
        @empty
            <div class="rounded-lg border border-dashed border-[#9f1239]/30 bg-white px-4 py-10 text-center">
                <p class="text-sm font-bold text-[#4c0519]">Tidak Ada Permohonan Surat</p>
                <p class="mt-1 text-xs text-[#4c0519]/70">Belum ada pengajuan surat masuk atau tidak ada data pada status ini.</p>
            </div>
        @endforelse
    </div>

    <!-- 4. TAMPILAN DESKTOP: TABEL PERMOHONAN SURAT -->
    <div class="hidden overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs md:block">
        <table class="min-w-full divide-y divide-[#9f1239]/15 text-xs">
            <thead class="bg-[#fff1f2] text-left text-[11px] font-semibold uppercase tracking-wider text-[#831843]">
                <tr>
                    <th class="px-4 py-3">Pemohon</th>
                    <th class="px-4 py-3">Jenis Surat</th>
                    <th class="px-4 py-3">Tanggal Pengajuan</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#9f1239]/10">
                @forelse ($letters as $letter)
                    <tr class="transition hover:bg-[#fff1f2]/50">
                        <td class="px-4 py-3">
                            <p class="font-bold text-[#4c0519]">{{ $letter->user->name }}</p>
                            <p class="mt-0.5 text-[11px] font-semibold text-[#831843]/80">KK {{ $letter->user->family?->maskedNoKk() ?? '—' }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-block rounded bg-[#fecdd3]/80 px-2 py-0.5 text-[10px] font-bold text-[#831843]">
                                {{ $letter->letter_type->label() }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-[#4c0519]/85">{{ $letter->created_at->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3"><x-status :status="$letter->status" /></td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('admin.surat.show', $letter) }}"
                               class="inline-flex items-center rounded-lg border border-[#9f1239]/25 bg-[#fff1f2] px-3 py-1.5 text-xs font-semibold text-[#e11d48] transition hover:bg-[#fecdd3]/60">
                                Proses →
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-xs text-[#4c0519]/70">
                            Tidak ada permohonan surat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($letters->hasPages())
        <div class="pt-1">{{ $letters->links() }}</div>
    @endif
</div>
@endsection
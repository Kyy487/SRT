@extends('layouts.srt')

@section('title', 'Perubahan Data Warga')

@section('content')
<div class="space-y-4">
    <!-- 1. BANNER PERUBAHAN DATA WARGA -->
    <div class="flex items-center justify-between rounded-lg border border-[#9f1239]/25 bg-white px-4 py-3 shadow-2xs">
        <div>
            <span class="inline-block rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
                ADMINISTRASI &amp; PEMBARUAN DATA KK
            </span>
            <p class="mt-1 text-xs text-[#4c0519]/80">
                Verifikasi permohonan perubahan data kependudukan, penambahan anggota keluarga, atau pindah domisili warga.
            </p>
        </div>
        <span class="hidden shrink-0 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2] px-3 py-1.5 text-xs font-bold text-[#831843] sm:inline-block">
            {{ $requests->total() }} Pengajuan
        </span>
    </div>

    <!-- 2. DAFTAR KARTU PENGAJUAN PERUBAHAN -->
    <div class="space-y-3">
        @forelse ($requests as $item)
            <article class="overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs">
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-[#9f1239]/15 bg-[#fff1f2]/50 px-4 py-3 sm:px-5">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#831843]">
                                {{ $item->change_type->label() }}
                            </span>
                            <span class="text-[11px] font-semibold text-[#831843]/85">
                                {{ $item->created_at->translatedFormat('d M Y, H:i') }}
                            </span>
                        </div>
                        <h3 class="mt-1.5 text-sm font-bold text-[#4c0519]">
                            {{ $item->requester->name }}
                        </h3>
                        <p class="mt-0.5 text-[11px] text-[#831843]/80">
                            No. KK: <span class="font-semibold text-[#4c0519]">{{ $item->requester->family?->maskedNoKk() ?? '—' }}</span>
                        </p>
                    </div>
                    <x-status :status="$item->status" />
                </div>

                <div class="p-4 sm:px-5">
                    <div class="rounded-lg border border-[#9f1239]/15 bg-[#fff1f2]/30 p-3 text-xs leading-relaxed text-[#4c0519]/90">
                        {{ $item->payload['description'] ?? '-' }}
                    </div>

                    @if ($item->supporting_doc_path)
                        <p class="mt-2.5 inline-flex items-center gap-1.5 rounded bg-[#fff1f2] px-2.5 py-1 text-[11px] font-semibold text-[#831843]">
                            Dokumen pendukung terlampir &amp; tersimpan privat.
                        </p>
                    @endif

                    @if ($item->status->value === 'pending')
                        <div class="mt-4 flex flex-col gap-2.5 border-t border-[#9f1239]/15 pt-3.5 sm:flex-row sm:items-center">
                            <form method="POST" action="{{ route('admin.perubahan.approve', $item) }}">
                                @csrf
                                <button type="submit" class="inline-flex min-h-[40px] w-full items-center justify-center rounded-lg bg-[#059669] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#047857] sm:w-auto">
                                    Setujui
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.perubahan.reject', $item) }}" class="flex flex-1 flex-col gap-2 sm:flex-row sm:items-center">
                                @csrf
                                <input name="admin_notes" placeholder="Alasan penolakan (wajib jika ditolak)..."
                                       class="block min-h-[40px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">
                                <button type="submit" class="inline-flex min-h-[40px] shrink-0 items-center justify-center rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c]">
                                    Tolak
                                </button>
                            </form>
                        </div>
                    @elseif ($item->admin_notes)
                        <div class="mt-3.5 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2] px-3.5 py-2.5 text-xs text-[#4c0519]">
                            <span class="font-bold uppercase tracking-wider text-[#831843]">Catatan Pengurus:</span>
                            <span class="ml-1">{{ $item->admin_notes }}</span>
                        </div>
                    @endif
                </div>
            </article>
        @empty
            <div class="rounded-lg border border-dashed border-[#9f1239]/30 bg-white px-4 py-10 text-center">
                <p class="text-sm font-bold text-[#4c0519]">Tidak Ada Pengajuan Perubahan Data</p>
                <p class="mt-1 text-xs text-[#4c0519]/70">Belum ada warga yang mengajukan pembaruan data keluarga saat ini.</p>
            </div>
        @endforelse
    </div>

    @if ($requests->hasPages())
        <div class="pt-1">{{ $requests->links() }}</div>
    @endif
</div>
@endsection
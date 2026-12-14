@extends('layouts.srt')

@section('title', 'Tinjau Pengaduan')

@section('actions')
    <a href="{{ route('admin.pengaduan.index') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-3.5 py-2 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/40">
        ← Kembali
    </a>
@endsection

@section('content')
<div class="mx-auto max-w-3xl space-y-4">
    <!-- 1. KARTU DETAIL PENGADUAN -->
    <section class="overflow-hidden rounded-lg border border-[#9f1239]/30 bg-white shadow-2xs">
        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-[#9f1239]/15 bg-[#831843] px-4 py-4 text-white sm:px-5">
            <div>
                <span class="block text-[10px] font-semibold uppercase tracking-wider text-[#fecdd3]">
                    {{ $pengaduan->category->label() }} · {{ $pengaduan->created_at->translatedFormat('d F Y, H:i') }}
                </span>
                <h2 class="mt-0.5 text-base font-bold sm:text-lg">{{ $pengaduan->title }}</h2>
            </div>
            <x-status :status="$pengaduan->status" />
        </div>

        <div class="p-4 sm:p-5">
            <dl class="grid gap-3 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2]/40 p-3.5 text-xs sm:grid-cols-2">
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Pelapor</dt>
                    <dd class="mt-0.5 font-bold text-[#4c0519]">{{ $pengaduan->reporter?->name ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Nomor KK</dt>
                    <dd class="mt-0.5 font-semibold text-[#4c0519]">{{ $pengaduan->family?->maskedNoKk() ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Lokasi Kejadian</dt>
                    <dd class="mt-0.5 font-semibold text-[#4c0519]">{{ $pengaduan->location_text ?: '—' }}</dd>
                </div>
                @if ($pengaduan->hasCoordinates())
                    <div>
                        <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Koordinat GPS</dt>
                        <dd class="mt-0.5 font-semibold text-[#831843]">{{ $pengaduan->latitude }}, {{ $pengaduan->longitude }}</dd>
                    </div>
                @endif
                <div class="border-t border-[#9f1239]/15 pt-2.5 sm:col-span-2">
                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#831843]">Deskripsi Pengaduan</dt>
                    <dd class="mt-1 whitespace-pre-line leading-relaxed text-[#4c0519]/90">{{ $pengaduan->description }}</dd>
                </div>
            </dl>

            @if ($pengaduan->photo_path)
                <div class="mt-3.5">
                    <a href="{{ route('admin.pengaduan.photo', $pengaduan) }}" target="_blank"
                       class="inline-flex min-h-[38px] items-center justify-center rounded-lg border border-[#9f1239]/30 bg-white px-4 py-1.5 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/50">
                        Lihat Foto Lampiran ↗
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- 2. FORM TINDAK LANJUT PENGURUS -->
    @if (! empty($actionOptions))
        <section class="overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs">
            <div class="border-b border-[#9f1239]/15 bg-[#fff1f2] px-4 py-3 sm:px-5">
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#831843]">Tindak Lanjut &amp; Ubah Status</h3>
            </div>

            <form method="POST" action="{{ route('admin.pengaduan.status', $pengaduan) }}" class="space-y-4 p-4 sm:p-5">
                @csrf

                <div>
                    <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Status Baru</label>
                    <select id="status" name="status"
                            class="mt-1.5 block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-semibold text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                        @foreach ($actionOptions as $value => $label)
                            <option value="{{ $value }}" @selected(old('status') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('status')" class="mt-1" />
                </div>

                <div>
                    <label for="note" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Catatan Tindak Lanjut (Wajib Saat Menolak)</label>
                    <textarea id="note" name="note" rows="3" maxlength="1000"
                              placeholder="Tuliskan keterangan penanganan atau alasan penolakan laporan..."
                              class="mt-1.5 block w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">{{ old('note') }}</textarea>
                    <x-input-error :messages="$errors->get('note')" class="mt-1" />
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="inline-flex min-h-[42px] w-full items-center justify-center rounded-lg bg-[#e11d48] px-5 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c] sm:w-auto">
                        Simpan Perubahan Status →
                    </button>
                </div>
            </form>
        </section>
    @endif

    <!-- 3. TIMELINE RIWAYAT PENANGANAN -->
    <section class="overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs">
        <div class="border-b border-[#9f1239]/15 bg-[#fff1f2] px-4 py-3 sm:px-5">
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#831843]">Riwayat Penanganan</h3>
        </div>

        <div class="p-4 sm:p-5">
            <ol class="space-y-3">
                @forelse ($pengaduan->updates as $update)
                    <li class="border-l-2 border-[#e11d48]/40 pl-3.5">
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($update->status_after)
                                <x-status :status="$update->status_after" />
                            @endif
                            <span class="text-[11px] font-semibold text-[#831843]">{{ $update->created_at->translatedFormat('d M Y, H:i') }}</span>
                            @if ($update->actor)
                                <span class="text-[11px] text-[#4c0519]/70">· oleh <span class="font-semibold">{{ $update->actor->name }}</span></span>
                            @endif
                        </div>
                        @if ($update->note)
                            <p class="mt-1.5 text-xs leading-relaxed text-[#4c0519]/90">{{ $update->note }}</p>
                        @endif
                    </li>
                @empty
                    <li class="text-xs text-[#4c0519]/70">Belum ada riwayat pembaruan status.</li>
                @endforelse
            </ol>
        </div>
    </section>
</div>
@endsection
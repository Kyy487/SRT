@extends('layouts.srt')

@section('title', 'Dashboard Pengurus')

@section('actions')
    <a href="{{ route('admin.pengumuman.index') }}" class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-lg border border-[#9f1239]/30 bg-white px-3.5 py-2 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]/40">
        <span>+ Pengumuman</span>
    </a>
    <a href="{{ route('admin.verifikasi.index') }}" class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-lg bg-[#e11d48] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-2xs transition hover:bg-[#be123c]">
        <span>Verifikasi</span>
        @if($pendingVerifications > 0)
            <span class="rounded bg-white px-1.5 py-0.5 text-[10px] font-bold text-[#e11d48]">{{ $pendingVerifications }}</span>
        @endif
    </a>
@endsection

@section('content')
@php
    $totalUrgent = $pendingVerifications + $pendingDataUpdates + $pendingLetters + $pendingComplaints + $pendingDuesPayments;
    $totalLetters = collect($lettersByStatus)->sum();
@endphp

<div class="space-y-4">
    <!-- 1. ACTION CENTER: Prioritas Tugas Hari Ini (Hierarki Tertinggi) -->
    <section class="overflow-hidden rounded-lg border border-[#9f1239]/30 bg-white shadow-2xs">
        <div class="flex items-center justify-between border-b border-[#9f1239]/15 bg-[#831843] px-4 py-3 text-white">
            <div class="flex items-center gap-2">
                <span class="inline-block h-2.5 w-2.5 rounded-full {{ $totalUrgent > 0 ? 'bg-[#fecdd3] animate-pulse' : 'bg-[#059669]' }}"></span>
                <h2 class="text-xs font-semibold uppercase tracking-wider">Pusat Tindak Lanjut</h2>
            </div>
            <span class="rounded bg-[#e11d48] px-2 py-0.5 text-[10px] font-bold text-white">
                {{ $totalUrgent }} ANTREAN
            </span>
        </div>

        <div class="p-4">
            @if ($totalUrgent > 0)
                <p class="mb-3 text-xs text-[#4c0519]/80">
                    Terdapat <strong class="font-bold text-[#e11d48]">{{ $totalUrgent }} layanan warga</strong> yang menunggu persetujuan atau pengecekan pengurus:
                </p>
                <div class="space-y-2">
                    @if ($pendingLetters > 0)
                        <a href="{{ route('admin.surat.index') }}" class="flex items-center justify-between rounded-lg border border-[#e11d48]/30 bg-[#fff1f2] px-3.5 py-2.5 transition hover:bg-[#fecdd3]/60">
                            <div>
                                <p class="text-xs font-semibold text-[#4c0519]">Pengajuan Surat Warga</p>
                                <p class="text-[11px] text-[#831843]">Menunggu proses &amp; pengesahan</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="rounded bg-[#e11d48] px-2 py-0.5 text-xs font-bold text-white">{{ $pendingLetters }}</span>
                                <span class="text-xs font-bold text-[#e11d48]">→</span>
                            </div>
                        </a>
                    @endif

                    @if ($pendingDuesPayments > 0)
                        <a href="{{ route('admin.iuran.index') }}" class="flex items-center justify-between rounded-lg border border-[#D97706]/30 bg-[#D97706]/5 px-3.5 py-2.5 transition hover:bg-[#D97706]/10">
                            <div>
                                <p class="text-xs font-semibold text-[#4c0519]">Bukti Pembayaran Iuran</p>
                                <p class="text-[11px] text-[#D97706]">Menunggu verifikasi bendahara</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="rounded bg-[#D97706] px-2 py-0.5 text-xs font-bold text-white">{{ $pendingDuesPayments }}</span>
                                <span class="text-xs font-bold text-[#D97706]">→</span>
                            </div>
                        </a>
                    @endif

                    @if ($pendingVerifications > 0)
                        <a href="{{ route('admin.verifikasi.index') }}" class="flex items-center justify-between rounded-lg border border-[#9f1239]/25 bg-white px-3.5 py-2.5 transition hover:bg-[#fff1f2]">
                            <div>
                                <p class="text-xs font-semibold text-[#4c0519]">Verifikasi Akun Warga Baru</p>
                                <p class="text-[11px] text-[#4c0519]/70">Pendaftaran KK / NIK baru</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="rounded bg-[#831843] px-2 py-0.5 text-xs font-bold text-white">{{ $pendingVerifications }}</span>
                                <span class="text-xs font-bold text-[#831843]">→</span>
                            </div>
                        </a>
                    @endif

                    @if ($pendingDataUpdates > 0)
                        <a href="{{ route('admin.perubahan.index') }}" class="flex items-center justify-between rounded-lg border border-[#2563EB]/30 bg-[#2563EB]/5 px-3.5 py-2.5 transition hover:bg-[#2563EB]/10">
                            <div>
                                <p class="text-xs font-semibold text-[#4c0519]">Pengajuan Perubahan Data</p>
                                <p class="text-[11px] text-[#2563EB]">Pembaruan profil / anggota keluarga</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="rounded bg-[#2563EB] px-2 py-0.5 text-xs font-bold text-white">{{ $pendingDataUpdates }}</span>
                                <span class="text-xs font-bold text-[#2563EB]">→</span>
                            </div>
                        </a>
                    @endif

                    @if ($pendingComplaints > 0)
                        <a href="{{ route('admin.pengaduan.index', ['status' => 'baru']) }}" class="flex items-center justify-between rounded-lg border border-[#DC2626]/30 bg-[#DC2626]/5 px-3.5 py-2.5 transition hover:bg-[#DC2626]/10">
                            <div>
                                <p class="text-xs font-semibold text-[#4c0519]">Laporan Pengaduan Baru</p>
                                <p class="text-[11px] text-[#DC2626]">Perlu segera ditindaklanjuti</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="rounded bg-[#DC2626] px-2 py-0.5 text-xs font-bold text-white">{{ $pendingComplaints }}</span>
                                <span class="text-xs font-bold text-[#DC2626]">→</span>
                            </div>
                        </a>
                    @endif
                </div>
            @else
                <!-- Empty State Terstruktur -->
                <div class="flex items-center gap-3 rounded-lg border border-[#059669]/25 bg-[#059669]/5 p-3.5">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#059669] text-sm font-bold text-white">✓</div>
                    <div>
                        <p class="text-xs font-semibold text-[#059669]">Semua Antrean Selesai</p>
                        <p class="text-[11px] text-[#4c0519]/75">Tidak ada surat, verifikasi, atau aduan yang tertunda saat ini.</p>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- 2. QUICK ACTIONS: Pintasan Jempol 1-Klik -->
    <section>
        <p class="mb-2 px-0.5 text-[11px] font-semibold uppercase tracking-wider text-[#831843]">Akses Cepat Layanan</p>
        <div class="grid grid-cols-4 gap-2">
            <a href="{{ route('admin.surat.index') }}" class="flex flex-col items-center justify-center gap-1.5 rounded-lg border border-[#9f1239]/25 bg-white p-3 text-center shadow-2xs transition hover:border-[#e11d48] hover:bg-[#fecdd3]/30">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#fecdd3] text-[#e11d48]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg>
                </span>
                <span class="text-[11px] font-semibold text-[#4c0519]">Surat</span>
            </a>

            <a href="{{ route('admin.iuran.index') }}" class="flex flex-col items-center justify-center gap-1.5 rounded-lg border border-[#9f1239]/25 bg-white p-3 text-center shadow-2xs transition hover:border-[#e11d48] hover:bg-[#fecdd3]/30">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#fecdd3] text-[#e11d48]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 00-2.25-2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 003 12m18 0v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 9m18 0V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v3" /></svg>
                </span>
                <span class="text-[11px] font-semibold text-[#4c0519]">Iuran</span>
            </a>

            <a href="{{ route('admin.kependudukan.index') }}" class="flex flex-col items-center justify-center gap-1.5 rounded-lg border border-[#9f1239]/25 bg-white p-3 text-center shadow-2xs transition hover:border-[#e11d48] hover:bg-[#fecdd3]/30">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#fecdd3] text-[#e11d48]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
                </span>
                <span class="text-[11px] font-semibold text-[#4c0519]">Warga</span>
            </a>

            <a href="{{ route('admin.tamu.index') }}" class="flex flex-col items-center justify-center gap-1.5 rounded-lg border border-[#9f1239]/25 bg-white p-3 text-center shadow-2xs transition hover:border-[#e11d48] hover:bg-[#fecdd3]/30">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#fecdd3] text-[#e11d48]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                </span>
                <span class="text-[11px] font-semibold text-[#4c0519]">Tamu</span>
            </a>
        </div>
    </section>

    <!-- 3. DATA KEPENDUDUKAN & KEUANGAN (Terstruktur dalam 2 Blok Kontras) -->
    <div class="grid gap-4 lg:grid-cols-3">
        <!-- Blok Statistik Kependudukan (1 Kartu Terpadu) -->
        <section class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs lg:col-span-2">
            <div class="flex items-center justify-between border-b border-[#9f1239]/15 pb-2.5">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-[#831843]">Data Kependudukan &amp; Aktivitas</h2>
                <a href="{{ route('admin.analitik.index') }}" class="text-[11px] font-semibold text-[#e11d48] hover:underline">Analitik →</a>
            </div>
            <div class="mt-3 grid grid-cols-2 divide-x divide-y divide-[#9f1239]/15 rounded-lg border border-[#9f1239]/20 bg-[#fff1f2]/40 sm:grid-cols-4 sm:divide-y-0">
                <div class="p-3">
                    <p class="text-[10px] font-semibold uppercase text-[#831843]">Keluarga (KK)</p>
                    <p class="mt-1 text-xl font-bold text-[#4c0519]">{{ $families }}</p>
                </div>
                <div class="p-3">
                    <p class="text-[10px] font-semibold uppercase text-[#831843]">Anggota</p>
                    <p class="mt-1 text-xl font-bold text-[#4c0519]">{{ $members }}</p>
                </div>
                <div class="p-3">
                    <p class="text-[10px] font-semibold uppercase text-[#831843]">Akun Aktif</p>
                    <p class="mt-1 text-xl font-bold text-[#4c0519]">{{ $citizens }}</p>
                </div>
                <div class="p-3">
                    <p class="text-[10px] font-semibold uppercase text-[#831843]">Tamu Hari Ini</p>
                    <p class="mt-1 text-xl font-bold text-[#059669]">{{ $todayGuests }}</p>
                </div>
            </div>
        </section>

        <!-- Blok Sorotan Tunggakan Iuran -->
        <a href="{{ route('admin.iuran.index') }}" class="flex flex-col justify-between rounded-lg border border-[#DC2626]/30 bg-white p-4 shadow-2xs transition hover:border-[#DC2626]">
            <div class="flex items-center justify-between">
                <span class="rounded bg-[#DC2626]/15 px-2 py-0.5 text-[10px] font-semibold uppercase text-[#DC2626]">Tunggakan Kas RT</span>
                <span class="text-xs font-bold text-[#DC2626]">Rincian →</span>
            </div>
            <div class="my-2">
                <p class="text-2xl font-bold tracking-tight text-[#DC2626]">Rp{{ number_format($unpaidTotal, 0, ',', '.') }}</p>
                <p class="mt-0.5 text-[11px] text-[#4c0519]/75">
                    {{ $pendingDuesPayments > 0 ? $pendingDuesPayments.' bukti transfer menunggu pengecekan' : 'Semua bukti bayar sudah diperiksa' }}
                </p>
            </div>
        </a>
    </div>

    <!-- 4. REKAP SURAT DENGAN PROGRESS BAR VISUAL -->
    <section class="rounded-lg border border-[#9f1239]/25 bg-white p-4 shadow-2xs">
        <div class="flex items-center justify-between gap-3 border-b border-[#9f1239]/15 pb-3">
            <div>
                <h2 class="text-xs font-semibold uppercase tracking-wider text-[#831843]">Distribusi Status Surat</h2>
                <p class="text-[11px] text-[#4c0519]/70">Total {{ $totalLetters }} permohonan surat tercatat</p>
            </div>
            <a href="{{ route('admin.surat.index') }}" class="inline-flex min-h-[36px] items-center rounded-lg bg-[#fecdd3]/60 px-3 text-xs font-semibold text-[#831843] transition hover:bg-[#fecdd3]">
                Kelola Surat →
            </a>
        </div>

        <div class="mt-3.5 space-y-3">
            @foreach (\App\Enums\LetterStatus::cases() as $status)
                @php
                    $count = $lettersByStatus[$status->value] ?? 0;
                    $percent = $totalLetters > 0 ? round(($count / $totalLetters) * 100) : 0;
                @endphp
                <div>
                    <div class="mb-1 flex items-center justify-between text-xs">
                        <span class="font-medium text-[#4c0519]">{{ $status->label() }}</span>
                        <span class="font-bold text-[#831843]">{{ $count }} <span class="font-normal text-[#4c0519]/60">({{ $percent }}%)</span></span>
                    </div>
                    <div class="h-2 w-full overflow-hidden rounded-full bg-[#fff1f2] border border-[#9f1239]/15">
                        <div class="h-full rounded-full bg-[#e11d48] transition-all duration-300" style="width: {{ $percent }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
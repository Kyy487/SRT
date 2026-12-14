@extends('layouts.srt')

@section('title', 'Pengaturan Profil')

@section('content')
<div class="space-y-4">
    <!-- Banner Info Akun -->
    <div class="rounded-lg border border-[#9f1239]/25 bg-white px-4 py-3 shadow-2xs">
        <span class="inline-block rounded bg-[#fecdd3] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#831843]">
            {{ auth()->user()->isPengurus() ? 'PENGATURAN AKUN PENGURUS' : 'PENGATURAN AKUN WARGA' }}
        </span>
        <p class="mt-1 text-xs text-[#4c0519]/80">
            Kelola informasi identitas akun serta perbarui kata sandi Anda secara berkala untuk menjaga keamanan akses.
        </p>
    </div>

    <div class="grid gap-4 lg:grid-cols-2 lg:items-start">
        <!-- 1. FORM INFORMASI PROFIL -->
        <section class="overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs">
            <div class="border-b border-[#9f1239]/15 bg-[#fff1f2] px-4 py-3 sm:px-5">
                <h2 class="text-xs font-bold uppercase tracking-wider text-[#831843]">Informasi Profil</h2>
                <p class="mt-0.5 text-[11px] text-[#4c0519]/75">Perbarui nama tampilan dan alamat email akun SRT Anda.</p>
            </div>
            <div class="p-4 sm:p-5">
                @include('profile.partials.update-profile-information-form')
            </div>
        </section>

        <!-- 2. FORM UBAH KATA SANDI -->
        <section class="overflow-hidden rounded-lg border border-[#9f1239]/25 bg-white shadow-2xs">
            <div class="border-b border-[#9f1239]/15 bg-[#fff1f2] px-4 py-3 sm:px-5">
                <h2 class="text-xs font-bold uppercase tracking-wider text-[#831843]">Keamanan &amp; Kata Sandi</h2>
                <p class="mt-0.5 text-[11px] text-[#4c0519]/75">Gunakan kombinasi kata sandi yang panjang dan unik agar akun tetap aman.</p>
            </div>
            <div class="p-4 sm:p-5">
                @include('profile.partials.update-password-form')
            </div>
        </section>
    </div>
</div>
@endsection
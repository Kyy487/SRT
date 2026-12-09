# 00 — Ikhtisar & Ruang Lingkup

Sistem Rukun Tetangga (SRT) Digital — Fase 1 (Core MVP).

## Tujuan
Digitalisasi administrasi tingkat RT: kependudukan (KK digital), surat pengantar
digital (PDF + QR), serta kalender kegiatan & pengumuman.

## Stack
- PHP 8.4, Laravel 12
- Blade + Breeze (auth) + Tailwind
- Livewire 3 (selektif: form/filter dinamis)
- MySQL 8

## Ruang Lingkup MVP (Fase 1)
- Autentikasi + RBAC (2 peran: `warga`, `pengurus`).
- Verifikasi identitas akun (NIK + foto KK/KTP, ditinjau pengurus).
- Master data kependudukan + pengajuan pembaruan data.
- Pengajuan surat pengantar: PDF dinamis, nomor berurut, QR validasi publik.
- Kalender agenda + pengumuman (broadcast).

## Di Luar Cakupan (Fase 3)
Lapor tamu, UMKM, dashboard analitik lanjutan, enkripsi AES, offline cache,
push FCM/APNs, REST API/JWT terpisah.

## Tambahan Fase 2 (CR-02)
- Pengaduan warga: kategori, foto/GPS opsional, timeline, status `baru -> diproses -> selesai|ditolak`.
- Iuran sampah & kas: frekuensi mingguan/bulanan, pembayaran sebagian,
  verifikasi bukti oleh pengurus, tunggakan otomatis.
- Hardening operasional: security headers, HTTPS produksi, audit log aktivitas,
  perintah backup harian + retensi, rate limit form publik.

## Prinsip
- 2 peran; `jabatan`: `ketua_rt` | `sekretaris` (tanpa bendahara).
- Alur utama <= 3 langkah; target sentuh >= 48dp; kontras WCAG AA.
- Berkas sensitif di disk privat.
- 1 akun per KK di MVP (multi-akun di Fase 2 tanpa migrasi ulang skema).

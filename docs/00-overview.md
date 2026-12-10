# 00 - Ikhtisar & Ruang Lingkup

Sistem Rukun Tetangga (SRT) Digital - Fase 1, 2 & 3.

## Tujuan
Digitalisasi administrasi tingkat RT: kependudukan (KK digital), surat pengantar
digital (PDF + QR), pengaduan warga, iuran, lapor tamu, serta kalender kegiatan & pengumuman.

## Stack
- PHP 8.4, Laravel 12
- Blade + Breeze (auth) + Tailwind
- Alpine.js (interaksi ringan via Vite)
- MySQL 8

## Ruang Lingkup MVP (Fase 1)
- Autentikasi + RBAC (2 peran: `warga`, `pengurus`).
- Verifikasi identitas akun (NIK + foto KK/KTP, ditinjau pengurus).
- Master data kependudukan + pengajuan pembaruan data.
- Pengajuan surat pengantar: PDF dinamis, nomor berurut, QR validasi publik.
- Kalender agenda + pengumuman (broadcast).

## Tambahan Fase 2 (CR-02)
- Pengaduan warga: kategori, foto/GPS opsional, timeline, status `baru -> diproses -> selesai|ditolak`.
- Iuran sampah & kas: frekuensi mingguan/bulanan, pembayaran sebagian,
  verifikasi bukti oleh pengurus, tunggakan otomatis.
- Hardening operasional: security headers, HTTPS produksi, audit log aktivitas,
  perintah backup harian + retensi, rate limit form publik.

## Tambahan Fase 3 (CR-04)
- Lapor tamu: nama/telepon/alamat tamu, jumlah, tujuan, jadwal kunjungan/pulang,
  kendaraan, catatan, status `dilaporkan|selesai|dibatalkan`, filter + export CSV pengurus.
- Pembatalan oleh warga pemilik KK selama status masih `dilaporkan`; wajib alasan.
- Tanpa QR tamu, scanner, peran keamanan, halaman publik, atau foto tamu.

## Tambahan Fase 3 (CR-05)
- Dashboard analitik pengurus: agregat kependudukan (KK, anggota hidup, bansos,
  hunian, kelompok usia), surat, iuran, pengaduan, dan tamu.
- Filter periode `bulan ini|3 bulan terakhir|tahun ini`; tanpa tabel baru dan tanpa
  library grafik tambahan.
- Data agregat hanya untuk pengurus; warga tidak memiliki akses ke `/admin/analitik`.

## Di Luar Cakupan (Fase Lanjutan)
- UMKM.
- Multi-akun per KK (belum diimplementasikan; saat ini 1 akun per KK).
- Enkripsi AES data sensitif, offline cache, push FCM/APNs.
- REST API/JWT terpisah.

## Prinsip
- 2 peran; `jabatan`: `ketua_rt` | `sekretaris` (tanpa bendahara).
- Alur utama <= 3 langkah; target sentuh >= 48dp; kontras WCAG AA.
- Berkas sensitif di disk privat.
- 1 akun per KK (multi-akun ditunda ke fase lanjutan tanpa perubahan keputusan skema Fase 1).

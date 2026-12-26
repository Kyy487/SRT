# 00 - Ikhtisar & Ruang Lingkup

Sistem Rukun Tetangga (SRT) Digital - Fase 1, 2 & 3.

## Tujuan
Digitalisasi administrasi tingkat RT: kependudukan (KK digital), surat pengantar
digital (PDF + QR), pengaduan warga, iuran, lapor tamu, serta kalender kegiatan & pengumuman.

## Stack
- PHP 8.4, Laravel 12 (API-only `/api/v1` + Laravel Sanctum token auth)
- Klien utama: aplikasi mobile Flutter (`mobile/`)
- Blade minimal hanya untuk render PDF surat (DomPDF) dan halaman publik verifikasi QR (`/verify/{token}`)
- MySQL 8 (SQLite `:memory:` untuk testing)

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

## Tambahan Fase 3 (CR-06)
- Multi-akun per KK: registrasi dengan `no_kk` existing otomatis bergabung ke KK lama
  tanpa membuat atau mengubah baris `families`.
- Setiap akun tetap terhubung ke satu `family_members` berbeda saat verifikasi;
  `users.member_id` UNIQUE menjadi pengaman akhir.
- Verifikasi menolak NIK ganda, anggota yang sudah punya akun, dan kepala keluarga ganda.
- Semua akun dalam satu KK berbagi akses fitur family-scoped; audit tetap mencatat aktor.

## Tambahan Fase 3 (CR-07)
- PWA installable: manifest, ikon, dan service worker root scope.
- Offline fallback: navigasi gagal jaringan menampilkan `offline.html`; tidak ada cache
  HTML terautentikasi, data sensitif, atau payload API pribadi.
- Cache service worker dibatasi ke aset statis publik (`/build/`, ikon, manifest, favicon).
- Tanpa offline mutation, background sync, atau push notification.

## Tambahan Fase 3 (CR-08B)
- Kompresi foto sisi klien untuk upload verifikasi, pengaduan, bukti iuran, lampiran surat,
  dan dokumen pendukung perubahan data.
- Default: maks 1600px, JPEG 0.82, target ~1,5 MB; PDF tidak diubah.
- Jika kompresi gagal, file asli tetap dipakai; validasi server-side tetap berlaku.

## Tambahan Fase 3 (CR-09A/B)
- CR-09A (additive): kolom `*_hash`/`*_encrypted`/`*_last4` untuk `families.no_kk` dan `family_members.nik`, dual-write, command `srt:backfill-identity-hashes`; plaintext belum dihapus.
- CR-09B: read-path login/register/verifikasi/search memakai hash (fallback plaintext transisi); tampilan/export sensitif menampilkan KK/NIK termask.
- CR-09C (menyusul, setelah verifikasi data): drop plaintext bertahap.

## Di Luar Cakupan (Fase Lanjutan)
- UMKM.
- Antarmuka Web UI penuh (telah dibersihkan; backend kini berfokus sebagai Laravel REST API `/api/v1` untuk aplikasi mobile, dengan 1 halaman publik verifikasi QR dan template PDF surat).
- Cache data offline sensitif, push FCM/APNs.

## Prinsip
- 2 peran; `jabatan`: `ketua_rt` | `sekretaris` (tanpa bendahara).
- Alur utama <= 3 langkah; target sentuh >= 48dp; kontras WCAG AA.
- Berkas sensitif di disk privat.
- 1 akun per anggota/NIK; satu KK dapat memiliki banyak akun.

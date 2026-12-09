# 13 — Changelog

## 2026-12-09 — v1.0 Rancangan dikunci
- Tambah verifikasi identitas akun (NIK + foto KK/KTP, gate `verified`).
- Hapus peran jabatan `bendahara`.
- Arsitektur final: Laravel Blade + MySQL, auth sesi.
- Kontrak HTTP/API + Kontrak AI.

## 2026-12-09 — v1.1 Amandemen verifikasi
- Verifikasi boleh oleh anggota KK mana pun yang dewasa (>=17 th / menikah).
- Approve membuat `family_members` dari data verifikasi (bukan menimpa kepala_keluarga).
- Register tidak lagi mengumpulkan identitas diri (pindah ke verifikasi).

## 2026-12-09 — v1.2 Payload pending + member_id + login
- Pending verifikasi disimpan di `data_update_requests.payload_json` (`change_type=verifikasi`).
- `users.member_id` (UNIQUE, NULLABLE) ditautkan saat approve dalam 1 DB transaction.
- `families(1)-N users` dipertahankan; 1 akun/KK ditegakkan di FormRequest/Service.
- Kolom `ktp_*` pada `users` dibatalkan; urutan migrasi disesuaikan.
- Login Opsi 1: (A) Email+Password semua status; (B) No.KK+NIK+Password setelah `approved`.
- Derivatif G dikonfirmasi: `ChangeType=verifikasi`, path foto di `payload_json`,
  apply transaksional saat approve (pindah -> `is_alive=false`), tolak register bila `no_kk` ada.

## 2026-12-09 — Implementasi Fase 1
- Scaffold Laravel 12 + Breeze + paket (dompdf, qrcode).
- Migrasi 8 tabel, enum, model, service, policy, controller, view.
- Seeder demo, test, pint.

## 2026-12-09 — Implementasi Fase 1 (selesai)
- Auth: login dua mode (email/KK+NIK), redirect berbasis status verifikasi & peran,
  register KK + anti-duplikat `no_kk`, alur `/verifikasi` (submit + approve/reject).
- FormRequest: verifikasi, perubahan data (bayi vs anggota), surat, agenda, pengumuman.
- Controller Warga (dashboard, keluarga, perubahan, surat, kalender, pengumuman) dan
  Admin (dashboard, verifikasi, perubahan, surat, kependudukan+ekspor, kalender, pengumuman).
- Publik: `/verify/{token}` (HTML) + `/api/v1/verify/{token}` (JSON, nama ter-mask).
- Berkas sensitif di disk `local`; akses foto verifikasi/lampiran lewat route ber-otentikasi.
- PDF surat `pdf/letter.blade.php` (kop RT/RW, nomor, QR SVG data-URI) + QR publik.
- Query `FIELD()` diganti `CASE` agar kompatibel MySQL & SQLite (test).
- `profile.destroy` tidak diekspos; partial verifikasi email Breeze dibersihkan.
- Route: 61 rute (web+api). Uji: 38 test / 97 assertion lulus; Pint bersih; view cache OK.


## 2026-12-09 - CR-02 Fase 2 (Pengaduan, Iuran, Hardening)
- Pengaduan warga: kategori, foto/GPS opsional berpasangan, timeline `complaint_updates`,
  transisi `baru -> diproses -> selesai|ditolak` (tolak wajib catatan), policy KK/pengurus.
- Iuran sampah/kas: tipe + frekuensi (`mingguan|bulanan`), generate massal dengan normalisasi
  periode, skip duplikat, deteksi overlap, nominal default config/override, export CSV.
- Pembayaran parsial: satu `pending` per tagihan, nominal <= sisa, `pending/rejected` tidak
  mengurangi tunggakan, verifikasi menambah `paid_amount` dan recalc status.
- Hardening: `SecurityHeaders`, paksa HTTPS produksi, throttle submit/bayar, audit log
  aktivitas, command `srt:backup` (retensi) + schedule 02:00, `srt:dues:recalculate`, `/up`.
- Data: 5 migrasi baru (complaints, complaint_updates, dues_bills, dues_payments, activity_logs),
  seeder demo fase 2; `database/seeders/DatabaseSeeder.php` dipindah ke lokasi PSR-4.
- Tes: +3 feature test (`ComplaintFlowTest`, `DuesFlowTest`, `HardeningTest`);
  `php artisan test` 54 lulus (176 assertions), `pint` bersih, `view:cache` OK.
- Dokumen: `00-11`, `14-adr` (ADR-11 s.d. 13), `15-operations-hardening.md` diperbarui.

## 2026-12-09 - Dokumentasi README & Akun Demo
- `README.md` root diganti dari template Laravel menjadi dokumentasi bilingual (EN/ID)
  untuk SRT Digital: fitur Fase 1/2, stack, instalasi, konfigurasi, operasional, dokumentasi.
- Tambah `docs/16-demo-accounts.md`: kredensial akun demo, mode login, data demo, dan peringatan.
- README hanya menautkan dokumen akun demo; rincian kredensial tidak ditulis di README.

## 2026-12-09 - CR-03 Stabilisasi & CI
- Sinkronisasi dokumen: Fase 1 & 2, Blade + Alpine.js (tanpa Livewire), 13 tabel,
  layout `layouts/srt`, status multi-akun per KK ditunda ke Fase 3, dan PWA ditandai
  belum diimplementasikan.
- Tambah ADR-14 (Blade + Alpine, supersede ADR-06) dan perbarui indeks ADR.
- `.env.example`: `APP_NAME="SRT Digital"`, locale `id`, default MySQL `srt`,
  serta variabel identitas `SRT_RT`/`SRT_RW`/`SRT_KELURAHAN`/`SRT_KECAMATAN`/`SRT_CITY`.
- Tambah GitHub Actions CI: test, Pint, view cache, dan build asset.
- Tambah test eksekusi `srt:backup` (arsip zip, berkas privat, retensi).

# 13 - Changelog

## 2026-12-18 - Implementasi Evaluasi 3 (API Publik BMKG + Tentang Aplikasi)
- Integrasi API publik BMKG (Gunungmasigit dm4=32.17.07.2008): service/parser defensif + cache 10 menit (mobile/lib/data/public_weather_service.dart) dan kartu cuaca di Beranda/Info warga (mobile/lib/core/widgets/public_weather_card.dart).
- Tambah layar Tentang Aplikasi (warga/pengurus) yang menampilkan versi, tim, URL endpoint API publik (wajib), sumber, status/terakhir muat, dan info teknis; menu ditambah di Profil/Akun Pengurus.
- Konstanta/data demo diperbarui: koordinat acuan -6.786306,106.957556, tim (Moch Riezky Dwi Kuswanto 152024133 + 1 dummy), config .env/.env.example/config/srt.php/mobile/lib/core/config.dart.
- Verifikasi: lutter analyze 1 info (non-blocking), lutter test 13 passed. Tidak ada perubahan skema/route backend.


## 2026-12-18 - Rencana Evaluasi 3 (API Publik + Tentang Aplikasi)
- Tambah dokumen docs/21-evaluasi3-api-publik.md: rencana implementasi Evaluasi 3/SubCPMK 4 (API publik BMKG, layar Tentang Aplikasi wajib menampilkan URL endpoint, widget cuaca, fallback CORS/proxy, test plan, dan DoD).


## 2026-12-18 - Implementasi Evaluasi 2 (Perhitungan Matematis Mobile)
- Tambah util hitung mobile/lib/core/calc.dart + unit test mobile/test/calc_test.dart (sisa/validasi bayar, tunggakan, collection rate, usia, countdown jatuh tempo, durasi/SLA, durasi tamu >24 jam, jarak Haversine, rasio).
- Tampilkan hasil hitung di UI mobile: Beranda/Iuran (tunggakan, sisa, countdown, progres), form bayar (batas nominal), Keluarga (ringkasan usia/jiwa), Surat/Pengaduan (durasi/SLA), Tamu (durasi + badge >24 jam), Pengaduan (jarak GPS ke Balai RT), Dashboard/Analitik pengurus (collection rate, sisa, jiwa/KK, % bansos).
- Verifikasi: lutter analyze 0 issue; lutter test 12 passed.


## 2026-12-18 - Rencana Evaluasi 2 (Perhitungan Matematis)
- Tambah dokumen docs/20-evaluasi2-perhitungan-matematis.md: rencana implementasi Evaluasi 2/SubCPMK 3 (tanpa API publik). Berisi 10 perhitungan matematis yang akan ditampilkan di UI, rumus, sumber field API existing, mapping layar, file target, aturan UI, test plan, dan urutan eksekusi.


## 2026-12-18 - Kesiapan Endpoint untuk Redesign Mobile
- Tambah dokumen docs/19-endpoint-readiness.md: daftar endpoint /api/v1 yang dipakai redesign, kebutuhan API publik (BMKG) + URL yang wajib tampil di layar Tentang, konstanta/config yang harus disiapkan, gap kontrak field yang perlu dicek, template dokumentasi perubahan endpoint, dan checklist uji.
- Persiapan endpoint/config (non-breaking): GET /api/v1/meta mengembalikan pp/public_api/geo/sla; tambah config/env (config/srt.php, .env.example), konstanta mobile (mobile/lib/core/config.dart), parsing Meta mobile, import fix DuesPayment di DuesController, dan regression test API meta lulus.


## 2026-12-18 - Rancangan Redesign Mobile + Roadmap 1 Minggu
- Tambah dokumen docs/18-redesign-mobile-roadmap.md: brief redesign mobile (warga/pengurus), inventaris 31 layar, mapping 10 perhitungan matematis untuk kepatuhan SubCPMK 3, dan rencana integrasi API publik + layar Tentang untuk SubCPMK 4.
- Dokumen mencakup roadmap 7 hari (H1-H7), timeline eksekusi, backlog P1/P2, checklist kepatuhan submit, risiko, dan DoD.


## 2026-12-14 - Sinkronisasi Kontrak API Mobile
- Perbaikan kontrak `/api/v1/admin/queue`: `type/counts` diselaraskan ke key mobile (`verifikasi/surat/pengaduan/iuran`) agar antrean pengurus tampil dan bisa dibuka.
- Payload API diselaraskan ke mobile: payment (`paid_amount`, `admin_notes`, `has_proof`, `created_at` + alias kompatibilitas), bill (`family.head_of_family_name/address_block`), letter (`applicant`), complaint update (`actor`), verification requester (`email/phone_whatsapp`).
- Diagnosa data: bukti iuran masuk DB (payment id 5 pending); pengajuan surat dari HP belum tersimpan. Reproduksi API menunjukkan submit surat gagal 422 bila lampiran bukan format gambar/PDF (contoh `.txt`); submit dengan lampiran gambar valid berhasil (ditutup oleh regression test).
- Regression test API ditambah; `php artisan test --compact tests/Feature/Api/V1/MobileApiTest.php` lulus (10 passed).

## 2026-12-13 - Audit Backend, Fix Data, dan Hardening Kecil
- Audit runtime: MySQL lokal dinyalakan; srt:backup dibuat sebelum migrasi; migrasi Phase B index (2026_12_13_000001) dijalankan.
- Hasil verifikasi: php artisan test --compact 89 lulus (350 assertions), Pint lulus, smoke test web admin/warga dan endpoint verify publik lulus.
- Data integrity: backfill letter_sequences untuk 2026 agar nomor surat berikutnya tidak bentrok dengan data selesai yang sudah ada; generate PDF surat selesai yang belum memiliki generated_pdf_path.
- Data demo: isi 3 guest_reports demo karena tabel tamu kosong setelah migrasi diterapkan pada DB existing.
- Fix kecil: emember login tidak lagi gagal validasi saat checkbox mengirim on; timezone default aplikasi diubah ke Asia/Jakarta (override via APP_TIMEZONE).
- API mobile /api/v1 diimplementasikan (Sanctum token): auth/login-register-me-logout, meta, verification, dashboard/family/letters/complaints/guests/dues/announcements/events, admin queue/dashboard/detail+aksi, endpoint file privat; test API ditambah dan suite penuh 95 lulus.
- Upload gambar dinormalisasi server-side: foto resize/kompres ke JPEG (max 1600px, q82), HEIC/HEIF ditolak dengan pesan jelas; PDF tetap disimpan apa adanya.

## 2026-12-09 ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â v1.0 Rancangan dikunci
- Tambah verifikasi identitas akun (NIK + foto KK/KTP, gate `verified`).
- Hapus peran jabatan `bendahara`.
- Arsitektur final: Laravel Blade + MySQL, auth sesi.
- Kontrak HTTP/API + Kontrak AI.

## 2026-12-09 ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â v1.1 Amandemen verifikasi
- Verifikasi boleh oleh anggota KK mana pun yang dewasa (>=17 th / menikah).
- Approve membuat `family_members` dari data verifikasi (bukan menimpa kepala_keluarga).
- Register tidak lagi mengumpulkan identitas diri (pindah ke verifikasi).

## 2026-12-09 ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â v1.2 Payload pending + member_id + login
- Pending verifikasi disimpan di `data_update_requests.payload_json` (`change_type=verifikasi`).
- `users.member_id` (UNIQUE, NULLABLE) ditautkan saat approve dalam 1 DB transaction.
- `families(1)-N users` dipertahankan; 1 akun/KK ditegakkan di FormRequest/Service.
- Kolom `ktp_*` pada `users` dibatalkan; urutan migrasi disesuaikan.
- Login Opsi 1: (A) Email+Password semua status; (B) No.KK+NIK+Password setelah `approved`.
- Derivatif G dikonfirmasi: `ChangeType=verifikasi`, path foto di `payload_json`,
  apply transaksional saat approve (pindah -> `is_alive=false`), tolak register bila `no_kk` ada.

## 2026-12-09 ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â Implementasi Fase 1
- Scaffold Laravel 12 + Breeze + paket (dompdf, qrcode).
- Migrasi 8 tabel, enum, model, service, policy, controller, view.
- Seeder demo, test, pint.

## 2026-12-09 ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â Implementasi Fase 1 (selesai)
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

## 2026-12-09 - CR-04 Lapor Tamu (Fase 3)
- Tambah tabel `guest_reports`, enum `GuestReportStatus`, model/factory, relasi `Family`/`User`.
- Warga dapat membuat laporan tamu (nama, telepon `628...`, jumlah, alamat/asal, tujuan,
  jadwal kunjungan/pulang, kendaraan, catatan) dan membatalkan selama `dilaporkan` dengan alasan.
- Pengurus dapat melihat semua laporan, filter status/tanggal/kata kunci, mengubah status
  `selesai|dibatalkan`, dan mengekspor CSV.
- Tambah `GuestReportService` (transaksi + `lockForUpdate`), `GuestReportExportService`,
  `GuestReportPolicy`, FormRequest, controller warga/admin, route, navigasi, dan view.
- Dashboard warga/pengurus menampilkan kartu ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¦ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã¢â‚¬Å“Tamu Hari IniÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â; badge status diperluas.
- Data demo: laporan tamu hari ini, besok, dan dibatalkan; dokumentasi `00-06`, `09`, `11`,
  `13`, `14`, `15`, `16`, README, dan ADR-15 diperbarui.
- Tes: +11 feature test (`GuestReportFlowTest`); `php artisan test` 66 lulus
  (226 assertions), `pint` bersih, `view:cache`/`view:clear` OK, `npm run build` OK.

## 2026-12-09 - CR-05 Dashboard Analitik (Fase 3)
- Tambah `/admin/analitik` untuk pengurus dengan filter `bulan ini|3 bulan terakhir|tahun ini`.
- Ringkasan kependudukan: KK, anggota hidup, penerima bansos, sebaran hunian, kelompok usia.
- Rekap surat per status/jenis, iuran (tagihan/terbayar/tunggakan/tingkat koleksi),
  pengaduan per status/kategori, serta tamu per status dan tren per hari/bulan.
- Tambah `AnalyticsService`, `Admin\AnalyticsController`, view, route, navigasi, dan
  `AnalyticsTest`. Tidak ada tabel baru; agregasi read-only memakai data existing.
- Data demo tidak berubah; dokumentasi `00-06`, `09`, `11`, `13`, `14`, README,
  dan ADR-16 diperbarui.
- Tes: +4 feature test; `php artisan test` 70 lulus (244 assertions), `pint` bersih,
  `view:cache` OK, `npm run build` OK.

## 2026-12-10 - CR-06 Multi-Akun per KK (Fase 3)
- Registrasi dengan `no_kk` existing bergabung ke KK lama tanpa membuat/mengubah
  `families`; data KK wajib hanya untuk KK baru.
- Approve verifikasi dapat membuat anggota baru atau menautkan `family_members` existing
  yang belum punya akun; `users.member_id` tetap UNIQUE.
- Lock `users` saat submit dan lock `families` saat approve; tolak NIK pending, NIK
  lintas KK, anggota yang sudah punya akun, dan kepala keluarga ganda.
- Tampilkan jumlah akun per KK di kependudukan dan detail verifikasi; perbarui copy
  register/login menjadi ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¦ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã¢â‚¬Å“Daftar / Gabung KKÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â.
- Tanpa tabel/kolom baru. Dokumen `00-06`, `09`, `11`, `13`, `14`, `16`, README,
  dan ADR-17 diperbarui.
- Tes: +8 feature test; `php artisan test` 78 lulus (272 assertions), `pint` bersih,
  `view:cache` OK, `npm run build` OK.

## 2026-12-10 - CR-07 PWA Installable + Offline Fallback
- Tambah `public/manifest.webmanifest`, ikon PWA (`public/icons/`), service worker
  `public/sw.js`, dan halaman fallback `public/offline.html`.
- Service worker hanya cache aset statis same-origin (`/build/`, ikon, manifest, favicon);
  request navigasi gagal jaringan fallback ke offline page; request non-GET/HTML/API
  terautentikasi tidak di-cache.
- Registrasi SW dari `resources/js/app.js` hanya pada secure context dan non-Vite-dev.
- `public/.htaccess` menambah MIME manifest dan header no-cache untuk `sw.js`.
- Metadata PWA dipasang pada layout `srt`, `guest`, dan `app`.
- Tanpa dependency baru, tanpa migrasi/tabel/route API baru.
- Dokumen `00`, `01`, `07`, `09`, `10`, `11`, `13`, `14-adr`, README, dan ADR-18 diperbarui.
- Tes: +4 feature test; `php artisan test` 82 lulus (317 assertions), `pint` bersih,
  `view:cache`/`view:clear` OK, `npm run build` OK.

## 2026-12-10 - CR-08B Kompresi Upload Foto Sisi Klien
- Tambah `resources/js/image-upload-compressor.js` (Canvas API) dan integrasi ke input
  upload verifikasi, pengaduan, bukti iuran, lampiran surat, dan dokumen pendukung.
- Default kompresi: sisi terpanjang 1600px, JPEG 0.82, target ~1,5 MB; nama file hasil
  normalisasi `.jpg`; PDF/non-gambar tidak diubah.
- Fallback aman: jika kompresi gagal/tidak didukung, file asli tetap dipakai; validasi
  server-side (`mimes`, `max:5120`) tetap final.
- Tambah `tests/Feature/UploadCompressionMarkupTest.php`; dokumen `00`, `05`, `09`,
  `10`, `11`, `13`, `14-adr`, README, dan ADR-19 diperbarui.
- Tes: +2 feature test; `php artisan test` 84 lulus (324 assertions), `pint` bersih,
  `view:cache`/`view:clear` OK, `npm run build` OK.

## 2026-12-10 - Runbook & CR-09A (Additive Identity Hash)
- Tambah `docs/17-runbook.md`: preflight wajib sebelum jalan, langkah run lokal/dev,
  smoke check, verifikasi sebelum commit/push, dan troubleshooting (termasuk migration pending).
- Update `README.md` dan `docs/15-operations-hardening.md` untuk merujuk runbook dan
  urutan CI build-before-test.
- CR-09A (additive, tanpa drop plaintext): migration kolom `*_hash/*_encrypted/*_last4`
  untuk `families.no_kk` dan `family_members.nik`, dual-write model, util `IdentityNumber`,
  command `srt:backfill-identity-hashes`, dan payload verifikasi menyimpan `nik_hash/nik_last4`.
- Tes: +2 feature test; `php artisan test` 86 lulus (338 assertions), `pint` bersih,
  `view:cache`/`view:clear` OK, `npm run build` OK.

## 2026-12-10 - CR-09B (Read Path Hash + Masking)
- Lookup/login/register/verifikasi/perubahan-data/admin search memakai `no_kk_hash`/`nik_hash`
  (fallback plaintext untuk kompatibilitas transisi; plaintext belum di-drop).
- Tampilan KK/NIK di dashboard/admin/PDF/export sensitif dimask (`************1234`);
  payload verifikasi menampilkan NIK termask.
- `Family::maskedNoKk()/plainNoKk()` dan `FamilyMember::maskedNik()/plainNik()` ditambah.
- Search KK admin pakai hash exact-match saat input 16 digit (bukan partial plaintext).
- Test matrix CR-09B: login KK+NIK, register gabung KK, dan approve verifikasi tetap berhasil
  saat plaintext NIK/No.KK berbeda tapi hash cocok (simulasi kondisi pasca-switch).
- Tes: `php artisan test` 89 lulus (350 assertions), Pint bersih, `view:cache` OK.

## 2026-12-13 - Phase A (Optimalisasi Query P0)
- `AnalyticsService`: agregasi berbasis SQL (`groupBy`/`selectRaw`/`sum`) menggantikan load tabel penuh; key output dan default 0 dipertahankan.
- `RecalculateDuesCommand`: `SUM(paid_amount)` per bill (status Verified) + `chunkById` update; tagihan tanpa payment ter-reset 0 dengan aturan status identik.
- `DuesBillingService`: prefetch bill existing per keluarga+tipe+frekuensi+range (skip duplikat/overlap) untuk hilangkan N+1 generate.
- `DuesExportService::arrearsByFamily()`: tambah `?int $limit = 100` (null = tanpa batas).
- Filter tanggal sargable: dashboard admin/warga `visit_at` via `whereBetween(startOfDay,endOfDay)`; filter periode iuran admin via `whereBetween(period_start, awal-akhir bulan DATE)`.
- Tes: `php artisan test` 89 lulus (350 assertions), Pint bersih, `view:cache` OK, `npm run build` OK.

## 2026-12-13 - Phase B (Index Performa + Sargable)
- Migrasi additive `2026_12_13_000001_add_phase_b_performance_indexes.php`: 12 index untuk `letter_requests`, `data_update_requests`, `complaints`, `guest_reports`, `dues_bills`, `activity_logs` (sesuai klausa WHERE/ORDER BY aktif).
- Sargable: `Admin\GuestReportController` filter tanggal tamu via `whereBetween(startOfDay,endOfDay)`; `DuesBillingService` range periode iuran via perbandingan DATE langsung (`where('period_start','<=',...)` / `where('period_end','>=',...)`).

## 2026-12-13 - Phase C (Frontend Dependency & Bundle Cleanup)
- Hapus esources/js/bootstrap.js (axios tidak terpakai) dan import bootstrap dari esources/js/app.js.
- Hapus dependency xios dan @tailwindcss/vite dari package.json; regenerasi lockfile via 
pm install/
pm uninstall.
- Hapus referensi font Figtree dari 	ailwind.config.js (tanpa webfont dimuat; fallback system sans).
- Build: JS 58.27 kB (gzip 20.86 kB), CSS 50.19 kB (gzip 8.84 kB).








# 15 - Operasional & Hardening (CR-02)

## Security Headers
- Middleware `App\Http\Middleware\SecurityHeaders` (grup `web`):
  - `X-Content-Type-Options: nosniff`
  - `X-Frame-Options: SAMEORIGIN`
  - `Referrer-Policy: strict-origin-when-cross-origin`
  - `Permissions-Policy: geolocation=(self)`
  - `Strict-Transport-Security` hanya saat request HTTPS.
- `AppServiceProvider` memaksa HTTPS pada environment `production`.

## Rate Limit
- `POST /pengaduan`, `POST /iuran/{tagihan}/bayar`, dan `POST /tamu`: `throttle:20,1`.
- Login/register sudah memakai limiter bawaan Breeze/Laravel.

## Audit Log
- Tabel `activity_logs`: actor, action, subject morph, description, properties JSON, ip, `created_at`.
- Dicatat oleh `ActivityLogger` untuk: submit/approve/reject verifikasi, apply/reject perubahan data,
  proses/approve/reject surat, buat/transisi pengaduan, generate/verifikasi/tolak/kirim bayar iuran,
  serta buat/transisi laporan tamu.
- Halaman admin: `/admin/aktivitas` (filter action/kata kunci).

## Backup
- Command: `php artisan srt:backup [--keep=7]`.
- Isi arsip: dump DB + `storage/app/private` (kecuali `storage/app/private/backups`).
- MySQL: memakai `mysqldump` (`SRT_MYSQLDUMP_PATH`) dengan kredensial dari koneksi aktif.
- SQLite: menyalin file database (kecuali `:memory:`).
- Lokasi: `storage/app/private/backups/backup-YYYYMMDD-HHMMSS.zip`.
- Retensi: simpan N arsip terbaru (`SRT_BACKUP_KEEP`, default 7).
- Jadwal: `routes/console.php` menjalankan `srt:backup` harian pukul 02:00.

## Pemeliharaan Iuran
- `php artisan srt:dues:recalculate` menghitung ulang `paid_amount` dan status tagihan
  dari pembayaran berstatus `verified` (idempoten).

## CI
- GitHub Actions `.github/workflows/ci.yml` berjalan pada push/PR ke `main`.
- Langkah: `composer install`, `php artisan test`, `vendor/bin/pint --test`,
  `php artisan view:cache`, `npm ci`, dan `npm run build`.
- Test memakai SQLite `:memory:` dari `phpunit.xml`; tidak membutuhkan service MySQL.

## Monitoring
- Health endpoint Laravel: `GET /up`.
- Scheduler butuh satu cron di server: `* * * * * php artisan schedule:run`.

## Checklist Produksi
- Set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://...`.
- Pastikan `mysqldump` tersedia dan path benar.
- Pastikan storage privat tidak dipublikasikan; jalankan `php artisan storage:link` untuk aset publik saja.
- Pastikan cron scheduler aktif dan folder backup punya permission tulis.

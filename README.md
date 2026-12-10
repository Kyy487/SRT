# SRT Digital

Digital administration for neighborhood units (RT/RW) — keluarga, surat pengantar, pengaduan, dan iuran dalam satu aplikasi.
Digital administration for neighborhood units (RT/RW) — family data, letters, complaints, and dues in one application.

Built with Laravel 12, Blade, Tailwind CSS, and MySQL.
Dibangun dengan Laravel 12, Blade, Tailwind CSS, dan MySQL.

## About / Tentang

### English
SRT Digital replaces paper-based RT administration. Residents can view their family data, request letters, submit complaints, and pay dues with proof uploads. Administrators (Ketua RT / Sekretaris) verify accounts, manage population data, process letters, handle complaints, and verify dues payments.

### Bahasa Indonesia
SRT Digital menggantikan administrasi RT berbasis kertas. Warga dapat melihat data keluarga, mengajukan surat, menyampaikan pengaduan, dan membayar iuran dengan unggah bukti. Pengurus (Ketua RT / Sekretaris) memverifikasi akun, mengelola data kependudukan, memproses surat, menangani pengaduan, dan memverifikasi pembayaran iuran.

## Features / Fitur

### English
- Authentication with two roles: `warga` (resident) and `pengurus` (administrator).
- Account verification with NIK and KK/KTP upload, reviewed by administrators.
- Multiple accounts per family card (KK), with one account per member/NIK.
- Digital family card (KK) and household member data.
- Data update requests (birth, death, member changes) applied transactionally on approval.
- Letter requests with sequential numbers, generated PDF, QR code, and public verification.
- Community calendar and announcements.
- Complaints with category, optional photo/GPS, status timeline, and admin responses.
- Dues for waste (`sampah`) and RT cash (`kas`), weekly or monthly, with partial payments and proof verification.
- Guest reports with visit schedule, guest details, cancellation reason, admin status updates, and CSV export.
- Administrator analytics dashboard with month/quarter/year summaries.
- Installable PWA with offline fallback (no sensitive data cached).
- Client-side photo compression before upload (PDF unchanged).
- Activity audit log, security headers, rate limiting, HTTPS enforcement in production, and scheduled backups.

### Bahasa Indonesia
- Autentikasi dengan dua peran: `warga` dan `pengurus`.
- Verifikasi akun dengan NIK serta unggahan KK/KTP yang ditinjau pengurus.
- Multi-akun per Kartu Keluarga (KK), dengan satu akun per anggota/NIK.
- Kartu Keluarga (KK) digital dan data anggota keluarga.
- Pengajuan perubahan data (kelahiran, kematian, perubahan anggota) yang diterapkan secara transaksional saat disetujui.
- Pengajuan surat dengan nomor berurut, PDF, QR code, dan validasi publik.
- Kalender kegiatan dan pengumuman.
- Pengaduan dengan kategori, foto/GPS opsional, timeline status, dan tanggapan pengurus.
- Iuran sampah dan kas RT, mingguan atau bulanan, dengan pembayaran sebagian dan verifikasi bukti.
- Lapor tamu dengan jadwal kunjungan, data tamu, alasan pembatalan, perubahan status oleh pengurus, dan ekspor CSV.
- Dashboard analitik pengurus dengan ringkasan bulan/3 bulan/tahun.
- PWA yang dapat dipasang dengan fallback offline (tanpa cache data sensitif).
- Kompresi foto di sisi klien sebelum upload (PDF tidak diubah).
- Audit log aktivitas, security headers, rate limit, paksa HTTPS di produksi, dan backup terjadwal.

## Tech Stack / Teknologi

- PHP >= 8.2, Laravel 12
- Blade + Tailwind CSS + Alpine.js (via Vite)
- MySQL 8 (SQLite supported for tests)
- Dompdf + Simple QrCode

## Requirements / Kebutuhan

### English
- PHP 8.2 or newer with required extensions
- Composer
- Node.js 18+ and npm
- MySQL 8 (or SQLite for local testing)

### Bahasa Indonesia
- PHP 8.2 atau lebih baru beserta ekstensi yang dibutuhkan
- Composer
- Node.js 18+ dan npm
- MySQL 8 (atau SQLite untuk pengujian lokal)

## Installation / Instalasi

> Before running, check the preflight checklist in [`docs/17-runbook.md`](docs/17-runbook.md).
> Sebelum menjalankan, cek daftar preflight di [`docs/17-runbook.md`](docs/17-runbook.md).

### English
1. Install PHP dependencies and create the environment file.
2. Generate the application key.
3. Create a MySQL database named `srt`, then set `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`.
4. Run migrations and seed demo data (for a fresh local DB only).
5. Install frontend dependencies and build assets.
6. Create the public storage link.
7. Start the development server.

### Bahasa Indonesia
1. Pasang dependensi PHP dan buat file environment.
2. Generate application key.
3. Buat database MySQL bernama `srt`, lalu atur `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`.
4. Jalankan migrasi dan seeder data demo (hanya untuk DB lokal baru/reset).
5. Pasang dependensi frontend dan build asset.
6. Buat symlink storage publik.
7. Jalankan server pengembangan.

```bash
composer install
cp .env.example .env
php artisan key:generate

# Create database `srt` first, then configure DB_* in .env

php artisan migrate:fresh --seed
npm install
npm run build
php artisan storage:link
php artisan serve
```

For an existing local DB (do not wipe data), use:
```bash
php artisan migrate:status
php artisan migrate
php artisan srt:backfill-identity-hashes
```

On Windows, use `copy .env.example .env` instead of `cp`.
Di Windows, gunakan `copy .env.example .env` sebagai ganti `cp`.

Application URL: `http://127.0.0.1:8000`.
URL aplikasi: `http://127.0.0.1:8000`.

## Demo Accounts / Akun Demo

Demo accounts are documented separately in [`docs/16-demo-accounts.md`](docs/16-demo-accounts.md).
Akun demo didokumentasikan terpisah di [`docs/16-demo-accounts.md`](docs/16-demo-accounts.md).

> Demo data is for local development only. Change passwords before using the application outside a local environment.
> Data demo hanya untuk pengembangan lokal. Ganti password sebelum aplikasi digunakan di luar lingkungan lokal.

## Configuration / Konfigurasi

### English
Important environment variables:

- `SRT_DUES_SAMPAH_MINGGUAN`, `SRT_DUES_SAMPAH_BULANAN`
- `SRT_DUES_KAS_MINGGUAN`, `SRT_DUES_KAS_BULANAN`
- `SRT_BACKUP_KEEP` (default `7`)
- `SRT_MYSQLDUMP_PATH` (default `mysqldump`)

Sensitive files are stored on the private `local` disk (`storage/app/private`). Only public assets are exposed through `storage:link`.

### Bahasa Indonesia
Variabel environment penting:

- `SRT_DUES_SAMPAH_MINGGUAN`, `SRT_DUES_SAMPAH_BULANAN`
- `SRT_DUES_KAS_MINGGUAN`, `SRT_DUES_KAS_BULANAN`
- `SRT_BACKUP_KEEP` (default `7`)
- `SRT_MYSQLDUMP_PATH` (default `mysqldump`)

Berkas sensitif disimpan pada disk privat `local` (`storage/app/private`). Hanya aset publik yang diekspos melalui `storage:link`.

## Operations / Operasional

### English
```bash
php artisan test                 # run the test suite
vendor/bin/pint                  # format PHP code
php artisan view:cache           # compile Blade views
php artisan view:clear           # clear compiled views

php artisan srt:backup           # create a database + private files backup
php artisan srt:dues:recalculate # rebuild dues totals from verified payments
```

CI runs on every push and pull request to `main` via `.github/workflows/ci.yml`.
CI menjalankan test, Pint, view cache, dan build asset pada setiap push/PR ke `main`.

Run the scheduler in production with cron:
Jalankan scheduler di produksi dengan cron:

```bash
* * * * * php artisan schedule:run
```

### Bahasa Indonesia
```bash
php artisan test                 # jalankan seluruh test
vendor/bin/pint                  # rapikan format kode PHP
php artisan view:cache           # kompilasi view Blade
php artisan view:clear           # hapus cache view

php artisan srt:backup           # buat backup database + berkas privat
php artisan srt:dues:recalculate # hitung ulang total iuran dari pembayaran terverifikasi
```

## Documentation / Dokumentasi

Project documentation lives in `docs/`.
Dokumentasi proyek tersedia di `docs/`.

- [`docs/00-overview.md`](docs/00-overview.md) — scope and principles
- [`docs/01-architecture.md`](docs/01-architecture.md) — architecture
- [`docs/02-database-schema.md`](docs/02-database-schema.md) — database schema
- [`docs/04-http-api-contract.md`](docs/04-http-api-contract.md) — routes and HTTP contract
- [`docs/11-acceptance.md`](docs/11-acceptance.md) — acceptance criteria
- [`docs/13-changelog.md`](docs/13-changelog.md) — changelog
- [`docs/15-operations-hardening.md`](docs/15-operations-hardening.md) — operations and hardening
- [`docs/16-demo-accounts.md`](docs/16-demo-accounts.md) — demo accounts
- [`docs/17-runbook.md`](docs/17-runbook.md) — run/preflight checklist

## License / Lisensi

MIT.

# 17 - Runbook Menjalankan Aplikasi

Dokumen ini untuk menjalankan SRT Digital di lokal/dev dan mengecek hal yang wajib
aman sebelum aplikasi dijalankan.

## 1. Preflight (Wajib Sebelum Jalan)

Jalankan cek ini dari root project (`C:\laragon\www\SRT`).

### 1.1 Kode dan worktree
- Cek branch/status:
  ```powershell
  git status --short --branch
  ```
- Pastikan Anda paham perubahan lokal yang belum di-commit. Jangan deploy/commit
  perubahan yang belum diuji.

### 1.2 Toolchain
- PHP 8.2+ (proyek ini diuji dengan PHP 8.4).
- Composer.
- Node.js + npm.
- MySQL 8 untuk mode normal; SQLite dipakai otomatis oleh test (`phpunit.xml`).

Cek cepat:
```powershell
php -v
composer -V
node -v
npm -v
```

### 1.3 Environment (`.env`)
- Pastikan `.env` ada. Jika belum:
  ```powershell
  copy .env.example .env
  php artisan key:generate
  ```
- Wajib cek nilai berikut:
  - `APP_ENV`, `APP_DEBUG`, `APP_URL`
  - `APP_KEY` (tidak boleh kosong)
  - `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- Pastikan DB target benar. Jangan arahkan `.env` lokal ke database produksi.
- Untuk MySQL normal proyek ini: `DB_CONNECTION=mysql`, `DB_DATABASE=srt`.

### 1.4 Dependency
```powershell
composer install
npm install
```

### 1.5 Database dan migration (cek sebelum menjalankan)
Cek status migration dulu:
```powershell
php artisan migrate:status
```

Aturan aman:
- Jika ada migration `Pending`, pahami dulu dampaknya.
- **Backup DB** sebelum migrate jika data lokal/staging penting.
- Jalankan migration hanya setelah backup/konfirmasi:
  ```powershell
  php artisan migrate
  ```
- **Jangan jalankan `php artisan migrate:fresh`** pada DB yang berisi data penting.
  `migrate:fresh` menghapus semua tabel/data.

### 1.6 Frontend asset (Vite)
Aplikasi memakai `@vite(...)`, jadi asset harus siap:
- Mode dev (HMR):
  ```powershell
  npm run dev
  ```
- Mode tanpa Vite dev server:
  ```powershell
  npm run build
  ```

Jika `npm run dev` tidak jalan dan `public/build/manifest.json` belum ada, halaman
bisa error manifest Vite.

### 1.7 Khusus CR-09A (hash/enkripsi identitas, additive)
CR-09A menambah kolom hash/encrypted/last4 untuk `families.no_kk` dan
`family_members.nik` serta command backfill. Ini masih mode aman (plaintext lama
belum dihapus).

Setelah migration CR-09A:
```powershell
php artisan srt:backfill-identity-hashes
```

Opsi cek tanpa menulis:
```powershell
php artisan srt:backfill-identity-hashes --dry-run
```

Pastikan output menampilkan jumlah baris yang diproses. Jika data lama ada,
`Families updated` / `Family members updated` bisa > 0 pada run pertama.

## 2. Menjalankan Aplikasi

```powershell
composer install
copy .env.example .env   # hanya jika .env belum ada
php artisan key:generate # hanya jika APP_KEY kosong
php artisan migrate
php artisan srt:backfill-identity-hashes
npm install
npm run build            # atau npm run dev
php artisan storage:link # jika butuh akses file public storage
php artisan serve
```

Buka: `http://127.0.0.1:8000`

## 3. Smoke Check Setelah Jalan

- [ ] Halaman login terbuka.
- [ ] Login admin/warga berhasil.
- [ ] Dashboard admin tidak error.
- [ ] `php artisan migrate:status` tidak ada migration penting yang Pending.
- [ ] Tabel/fitur baru ada (contoh: `guest_reports`).
- [ ] Login Mode B (No.KK + NIK) masih berfungsi.
- [ ] Register KK existing, verifikasi, upload, export, PDF tidak error.

Sampling data CR-09A (opsional, via tinker/DB client):
- `families.no_kk_hash`, `no_kk_encrypted`, `no_kk_last4` terisi.
- `family_members.nik_hash`, `nik_encrypted`, `nik_last4` terisi.

## 4. Verifikasi Sebelum Commit/Push

```powershell
php artisan test
vendor/bin/pint --test
php artisan view:cache
php artisan view:clear
npm run build
```

Catatan CI:
- Workflow CI membangun asset frontend sebelum test.
- Jika test lokal lolos tapi CI gagal, cek log step yang merah di GitHub Actions.

## 5. Troubleshooting Cepat

### `SQLSTATE[42S02]: Base table or view not found: ... guest_reports`
Penyebab: migration belum dijalankan.
```powershell
php artisan migrate:status
php artisan migrate
```

### Error Vite manifest / halaman blank asset
Penyebab: asset frontend belum dibangun atau dev server tidak aktif.
```powershell
npm run build
# atau
npm run dev
```

### Error setelah tambah kolom identitas hash
Penyebab: migration/backfill belum jalan.
```powershell
php artisan migrate
php artisan srt:backfill-identity-hashes
```

### Login/fitur gagal setelah ubah `.env`
- Cek `APP_KEY`, koneksi DB, dan cache config:
  ```powershell
  php artisan config:clear
  php artisan cache:clear
  ```

### Jangan pakai di DB penting
- `php artisan migrate:fresh` / `migrate:fresh --seed`: menghapus semua data.
- Gunakan hanya untuk DB lokal yang memang boleh di-reset.

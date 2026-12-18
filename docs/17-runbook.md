# 17 - Runbook Menjalankan Aplikasi (Web + API + Mobile)

Dokumen ini menjelaskan cara menjalankan backend Laravel SRT dan mobile Flutter (termasuk mode Chrome), serta apa yang harus dilakukan jika Wi-Fi/IP berbeda.

## 1. Ringkas (paling sering dipakai)

### Backend (Laravel)
```powershell
cd C:\laragon\www\SRT
# pastikan MySQL aktif dulu
php artisan serve --host=0.0.0.0 --port=8000
```

### Mobile (Chrome, pakai backend lokal)
```powershell
cd C:\laragon\www\SRT\mobile
flutter run -d chrome --dart-define=USE_MOCK=false --dart-define=API_BASE_URL=http://127.0.0.1:8000/api/v1
```

### Akun demo
- Ketua/pengurus: `ketua@srt.test` / `password`
- Sekretaris: `sekretaris@srt.test` / `password`
- Warga: `warga1@srt.test` s.d. `warga5@srt.test` / `password`
- Pending: `pending@srt.test` / `password`

## 2. Prasyarat

- PHP 8.2+ (project ini jalan di PHP 8.4)
- Composer
- MySQL 8 (Laragon)
- Node.js + npm (untuk web/Vite build saat perlu)
- Flutter SDK + Chrome (untuk menjalankan mobile di browser)

Cek cepat:
```powershell
php -v
composer -V
node -v
npm -v
flutter --version
```

## 3. Menjalankan Backend (detail)

### 3.1 Nyalakan MySQL
Jika pakai Laragon, nyalakan MySQL dari Laragon. Jika manual:
```powershell
Start-Process -FilePath 'C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin\mysqld.exe' `
  -ArgumentList '--defaults-file=C:\laragon\bin\mysql\mysql-8.0.30-winx64\my.ini' `
  -WindowStyle Hidden
```

Cek port MySQL:
```powershell
Get-NetTCPConnection -LocalPort 3306 -State Listen
```

### 3.2 Pastikan .env benar
Minimal cek:
- `APP_URL=http://localhost`
- `DB_CONNECTION=mysql`
- `DB_HOST=127.0.0.1`
- `DB_PORT=3306`
- `DB_DATABASE=srt`
- `DB_USERNAME` / `DB_PASSWORD` sesuai MySQL lokal

Jika `.env` belum ada:
```powershell
cd C:\laragon\www\SRT
copy .env.example .env
php artisan key:generate
```

### 3.3 Install/migrasi (jika pertama kali)
```powershell
cd C:\laragon\www\SRT
composer install
php artisan migrate
npm install
npm run build
```

> Jangan jalankan `php artisan migrate:fresh` pada DB yang berisi data penting.

### 3.4 Jalankan server Laravel
Untuk akses dari PC saja:
```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

Untuk akses dari HP/device lain di Wi-Fi yang sama (disarankan):
```powershell
php artisan serve --host=0.0.0.0 --port=8000
```

### 3.5 Cek backend hidup
```powershell
# di PC
Invoke-WebRequest -Uri http://127.0.0.1:8000/up -UseBasicParsing
```
Hasil normal: status `200`.

## 4. Menjalankan Mobile

Lokasi project mobile: `C:\laragon\www\SRT\mobile`

### 4.1 Mode mock (tanpa backend)
```powershell
cd C:\laragon\www\SRT\mobile
flutter run -d chrome --dart-define=USE_MOCK=true
```
Catatan: mode mock memakai data demo lokal, bukan data MySQL/backend.

### 4.2 Mode API nyata di Chrome (PC yang sama dengan backend)
```powershell
cd C:\laragon\www\SRT\mobile
flutter run -d chrome --dart-define=USE_MOCK=false --dart-define=API_BASE_URL=http://127.0.0.1:8000/api/v1
```

### 4.3 Mode API nyata di HP Android (Wi-Fi sama)
1. Jalankan backend dengan `--host=0.0.0.0 --port=8000`.
2. Cari IP Wi-Fi PC:
   ```powershell
   ipconfig
   ```
   Ambil IPv4 Wi-Fi, contoh: `192.168.100.68`.
3. Jalankan Flutter:
   ```powershell
   cd C:\laragon\www\SRT\mobile
   flutter run --dart-define=USE_MOCK=false --dart-define=API_BASE_URL=http://192.168.100.68:8000/api/v1
   ```
4. Di browser HP cek dulu: `http://192.168.100.68:8000/up` harus tampil 200/OK.

### 4.4 Build APK debug (uji di HP)
```powershell
cd C:\laragon\www\SRT\mobile
flutter build apk --debug --dart-define=USE_MOCK=false --dart-define=API_BASE_URL=http://192.168.100.68:8000/api/v1
```

## 5. Jika Wi-Fi/IP Berbeda (penting)

### Kasus A: PC dan HP beda Wi-Fi / beda jaringan
IP lokal (`192.168.x.x`) **tidak bisa** saling akses antar jaringan berbeda.
Pilihan:
1. **Samakan Wi-Fi** (paling mudah).
2. **Pakai hotspot HP** lalu sambungkan PC ke hotspot itu, kemudian pakai IP PC di jaringan hotspot.
3. **Pakai URL publik/tunnel** (untuk beda jaringan jauh):
   - Contoh tunnel: ngrok/cloudflared (butuh setup tambahan).
   - Jalankan tunnel ke `http://localhost:8000`, lalu set:
     `--dart-define=API_BASE_URL=https://<url-tunnel>/api/v1`

### Kasus B: Wi-Fi sama tapi IP PC berubah
IP lokal bisa berubah (DHCP). Gejalanya: app tiba-tiba timeout / tidak konek.

Yang harus dilakukan:
1. Cek IP baru:
   ```powershell
   ipconfig
   ```
2. Jalankan ulang Flutter dengan `API_BASE_URL` IP baru.
3. (Opsional) set IP statis di router/Windows agar tidak berubah.

### Kasus C: IP yang dipakai salah (contoh lama `192.168.20.72`, sekarang `192.168.100.68`)
Gunakan IP aktif saat ini dari `ipconfig`. IP lama tidak akan bisa dipakai setelah pindah jaringan/rumah.

### Kasus D: Pakai emulator Android
- Emulator Android: gunakan `http://10.0.2.2:8000/api/v1` (bukan `127.0.0.1`).
- Chrome di PC yang sama: gunakan `http://127.0.0.1:8000/api/v1`.

## 6. Firewall / Port

- Backend Laravel: port `8000`
- MySQL: port `3306` (hanya lokal, tidak perlu dibuka ke HP)
- Port `5555` adalah ADB, **bukan** port API.

Jika HP tidak bisa akses `http://<IP-PC>:8000/up`, izinkan inbound TCP 8000 di Windows Firewall (Private network).

Contoh (PowerShell Admin):
```powershell
New-NetFirewallRule -DisplayName "SRT Laravel 8000" -Direction Inbound -Protocol TCP -LocalPort 8000 -Action Allow
```

## 7. Checklist Diagnosa Cepat

### "Tidak bisa konek ke server"
1. Backend jalan? `Get-NetTCPConnection -LocalPort 8000 -State Listen`
2. `/up` dari PC OK? `http://127.0.0.1:8000/up`
3. HP dan PC Wi-Fi sama?
4. IP di `API_BASE_URL` sudah IP PC yang aktif?
5. Firewall port 8000 sudah allow?
6. App tidak sedang mode mock (`USE_MOCK=false`)?

### "Login gagal / data tidak muncul"
1. Coba login akun demo (`warga1@srt.test` / `password`).
2. Cek API login:
   ```powershell
   Invoke-RestMethod -Method Post -Uri http://127.0.0.1:8000/api/v1/auth/login -ContentType 'application/json' -Body '{"email":"warga1@srt.test","password":"password","device_name":"test"}'
   ```
3. Cek log: `storage/logs/laravel.log`
4. Pastikan MySQL aktif dan `.env` mengarah ke DB yang benar.

### "Mode mock bikin bingung"
- Gejala: login terasa "masuk" tapi data tidak sama dengan DB.
- Penyebab: app jalan dengan `USE_MOCK=true` (default).
- Solusi: jalankan ulang dengan `--dart-define=USE_MOCK=false --dart-define=API_BASE_URL=...`

## 8. Perintah berguna

```powershell
# status git
git status --short

# cek route API
php artisan route:list --path=api

# test backend
php artisan test --compact

# format check
vendor/bin/pint --test

# flutter analyze + test
cd C:\laragon\www\SRT\mobile
flutter analyze
flutter test
```

## 9. Catatan penting

- `APP_DEBUG=true` hanya untuk lokal/dev. Untuk produksi harus `false`.
- Jangan jalankan `migrate:fresh` di DB berisi data penting.
- File upload private disimpan di storage private dan diakses lewat endpoint terproteksi.
- API mobile butuh token Bearer (Sanctum) setelah login.

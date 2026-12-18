# 19 - Kesiapan Endpoint & Dokumentasi Pengerjaan

Tanggal: 2026-12-18  
Status: draft kerja sprint 1 minggu  
Terkait: `docs/04-http-api-contract.md`, `docs/18-redesign-mobile-roadmap.md`, `docs/17-runbook.md`

## 1. Kesimpulan
- **Backend `/api/v1` existing sudah cukup** untuk mayoritas fitur redesign/P1 (auth, surat, pengaduan, iuran, tamu, dashboard, antrean admin).
- **Tidak wajib tambah endpoint backend baru** untuk 9-10 perhitungan matematis; hitung di client dari field yang sudah ada.
- Yang perlu disiapkan: **konfirmasi API publik**, **konstanta konfigurasi**, **kontrak field yang dipakai mobile**, dan **checklist uji endpoint**.

## 1.1 Status Persiapan (2026-12-18)
- [x] `GET /api/v1/meta` diperluas (non-breaking) dengan `app`, `public_api`, `geo`, `sla`.
- [x] `config/srt.php` + `.env.example` ditambah konstanta `SRT_PUBLIC_WEATHER_*`, `SRT_RT_OFFICE_*`, `SRT_SLA_TARGET_DAYS`, `SRT_GUEST_REPORT_HOURS`.
- [x] `mobile/lib/core/config.dart` ditambah konstanta default (placeholder).
- [x] `mobile/lib/data/models.dart` (`Meta.fromJson`) menerima field baru secara backward-compatible.
- [x] Test kontrak meta ditambah (`tests/Feature/Api/V1/MobileApiTest.php`).
- [ ] Ganti placeholder `adm4` BMKG dan koordinat Balai RT dengan data final.
- [ ] Konfirmasi endpoint API publik final yang akan ditampilkan di layar Tentang.

## 2. Endpoint Backend Existing (dipakai redesign)

| Kebutuhan UI | Endpoint | Field kunci yang dipakai | Catatan |
|---|---|---|---|
| Login/register/sesi | `POST /api/v1/auth/login`, `POST /api/v1/auth/register`, `GET /api/v1/me`, `POST /api/v1/auth/logout` | token, user.status/role, family_id | Sudah ada |
| Meta enum | `GET /api/v1/meta` | letter_types, complaint_categories, genders, relationships | Sudah ada |
| Dashboard warga | `GET /api/v1/dashboard` | summary/cards/tagihan | Pastikan field tagihan cukup untuk tunggakan/countdown |
| Iuran/sisa tagihan | `GET /api/v1/dues`, `GET /api/v1/dues/{tagihan}` | `amount`, `paid_amount`/`total_paid_verified`, `due_date`, `status`, payments[] | Hitung #1,#2,#3,#4,#6 di client |
| Bayar iuran | `POST /api/v1/dues/{tagihan}/pay` | `paid_amount`, `proof` (multipart) | Validasi client: `0 < bayar <= sisa` |
| Surat + SLA | `GET/POST /api/v1/letters`, `GET /api/v1/letters/{surat}` | `status`, `created_at`, `approved_at`/timeline, `letter_number` | Hitung #7 dari timestamp/status |
| Pengaduan + jarak | `GET/POST /api/v1/complaints`, `GET /api/v1/complaints/{pengaduan}` | `latitude`, `longitude`, `created_at`, status updates | Hitung #9 Haversine di client |
| Tamu + durasi | `GET/POST /api/v1/guests`, `POST /api/v1/guests/{tamu}/cancel` | `visit_at`, `leave_at`, `status` | Hitung #8 + flag >24 jam |
| Keluarga/usia | `GET /api/v1/family` | members[].birth_date, relation, gender | Hitung #5 usia |
| Pengumuman/agenda | `GET /api/v1/announcements`, `GET /api/v1/events` | tanggal/waktu | Agenda bisa dikaitkan info cuaca |
| Admin antrean/aksi | `/api/v1/admin/queue`, `/verifications/*`, `/letters/*`, `/complaints/*/status`, `/dues/payments/*/verify|reject` | status, counts, notes | Sudah ada |
| Analitik admin | `GET /api/v1/admin/analytics` | agregat | Pastikan field cukup untuk %/rata-rata/delta; jika kurang, tambah field response (non-breaking) |
| File privat | `/letters/{id}/pdf|attachment`, `/complaints/{id}/photo`, `/dues/payments/{id}/proof`, `/admin/.../file/*` | binary + auth | Jangan expose publik |

## 3. API Publik (wajib SubCPMK 4)

| Item | Nilai yang harus disiapkan |
|---|---|
| Provider | BMKG (utama). Cadangan: MyQuran jadwal sholat / API hari libur nasional. |
| Endpoint final | Contoh: `https://api.bmkg.go.id/publik/prakiraan-cuaca?adm4=KODE_WILAYAH` (**ganti kode wilayah RT**) |
| Method/auth | `GET`, publik, tanpa token. |
| Parameter | `adm4` (kode wilayah administrasi tingkat kelurahan/desa). |
| Field dipakai UI | waktu prakiraan, cuaca, suhu, kelembapan (sesuai response aktual). |
| Timeout/fallback | timeout 8-10 detik; cache 10-30 menit; tampilkan status gagal + retry. |
| Lokasi tampil URL | Layar **Tentang Aplikasi** (wajib) + footer kecil kartu cuaca (opsional). |
| Bukti dokumen | Screenshot response/layar + URL endpoint ditulis di laporan. |

## 4. Konstanta/Konfigurasi yang Harus Disiapkan

```env
# Mobile (dart-define / config)
API_BASE_URL=http://<IP-LAN-PC>:8000/api/v1
USE_MOCK=false

# Konstanta app (mobile/lib/core/config.dart atau file config baru)
PUBLIC_WEATHER_API_URL=https://api.bmkg.go.id/publik/prakiraan-cuaca?adm4=<KODE_WILAYAH>
PUBLIC_WEATHER_API_NAME=BMKG Prakiraan Cuaca
RT_OFFICE_LAT=<lat>
RT_OFFICE_LNG=<lng>
SLA_TARGET_DAYS=2
GUEST_REPORT_HOURS=24
```

Checklist data non-teknis:
- [x] Kode wilayah `adm4` BMKG diisi: `32.17.07.2008` (Gunungmasigit).
- [x] Koordinat acuan diisi: `-6.786306, 106.957556`.
- [ ] Nama RT/RW/kecamatan/kota final.
- [ ] Rekening iuran final.
- [ ] Nama tim/NPM untuk layar Tentang.
- [ ] Nomor kontak pengurus.

## 5. Gap Kontrak yang Perlu Dicek Sebelum Implementasi

| Cek | Endpoint | Aksi jika kurang |
|---|---|---|
| `due_date` selalu ada di bill list/detail | `/dues`, `/dues/{id}` | pastikan format `Y-m-d` |
| `paid_amount`/`total_paid_verified` konsisten | `/dues` | pakai satu field utama + alias kompatibilitas |
| timestamp proses surat | `/letters/{id}` | jika tidak ada `approved_at/processed_at`, pakai timeline event |
| timestamp proses pengaduan | `/complaints/{id}` | pakai status update timestamps |
| koordinat pengaduan | `/complaints*` | pastikan `latitude/longitude` number/null |
| agregat analitik cukup | `/admin/analytics` | tambah field non-breaking (rate, avg, delta) |
| profil RT untuk Tentang | `/me`/config | hardcode config mobile dulu jika belum ada endpoint profil RT |

## 6. Dokumentasi Pengerjaan Endpoint (template)

Gunakan format ini saat ada perubahan/penambahan endpoint:

```md
## [Tanggal] - [Nama perubahan endpoint]
- Tujuan:
- Endpoint: METHOD /api/v1/...
- Auth/Role: publik / auth / verified / pengurus
- Request (query/body/multipart):
- Response 200 (contoh JSON):
- Error (401/403/404/422):
- Dampak mobile screen:
- Test: file test + hasil
- Catatan kompatibilitas: (non-breaking/breaking)
```

## 7. Checklist Uji Endpoint (minimum)

```powershell
# Backend
php artisan route:list --path=api/v1
php artisan test --compact

# Smoke API (setelah serve)
# login -> ambil token -> GET /api/v1/me
# GET /api/v1/dues (cek amount/paid_amount/due_date)
# GET /api/v1/complaints/{id} (cek latitude/longitude)
# GET /api/v1/guests (cek visit_at/leave_at)
# GET /api/v1/admin/analytics (cek field agregat)
```

Kriteria lulus:
- [ ] Semua endpoint P1 mengembalikan 200 untuk role yang benar.
- [ ] 401/403/404/422 sesuai kontrak.
- [ ] Field hitung tersedia (tanpa hitung sensitif di server publik).
- [ ] API publik bisa di-fetch dari mobile; URL tercatat di layar Tentang.
- [ ] `docs/04-http-api-contract.md` diupdate jika ada perubahan response/request.

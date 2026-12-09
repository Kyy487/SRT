# 01 — Arsitektur

## Stack & Versi
| Komponen | Pilihan |
|---|---|
| Bahasa | PHP 8.4.x |
| Framework | Laravel 12 |
| UI | Blade + Tailwind (Breeze) |
| Interaktif | Livewire 3 (selektif) |
| DB | MySQL 8 (`srt`) |
| Asset | Vite + Node |
| TZ / Locale | `Asia/Jakarta` / `id` |

## Layer
```
Route -> [web | auth | verified | role:pengurus] -> Controller / Livewire
      -> FormRequest (validasi) -> Service (domain) -> Model -> MySQL / Storage -> Blade
```

Aturan:
- Controller tipis; logika domain di `app/Services`.
- Mutasi status (verifikasi, surat, perubahan data) hanya lewat Service.
- Otorisasi lewat Policy (`LetterPolicy`, `FamilyPolicy`, `DataUpdateRequestPolicy`).
- Livewire hanya untuk form/filter dinamis; sisanya Blade CRUD.

## Struktur Folder (inti)
```
app/
  Enums/          Role, Jabatan, VerificationStatus, OccupancyStatus, Gender,
                  Relationship, ChangeType, RequestStatus, LetterType, LetterStatus,
                  EventCategory, AnnouncementPriority
  Http/
    Controllers/  Auth, Warga, Admin
    Middleware/   EnsureVerified, EnsureRole
    Requests/
  Models/
  Policies/
  Services/       EligibilityService, VerificationService, LetterNumberService,
                  LetterWorkflowService, LetterPdfService, QrCodeService,
                  AgeCategory, FamilyExportService, DataUpdateApplyService
resources/views/  warga/ admin/ auth/ verification/ layouts/ components/
docs/
```

## Middleware
- `auth` — Laravel default.
- `verified` — `EnsureVerified`: hanya `users.verification_status = approved`.
- `role:pengurus` — `EnsureRole`.

Urutan aplikasi: `web, auth, verified, role:...`.

## Konfigurasi (.env)
```
APP_NAME="SRT Digital"
SRT_RT=01
SRT_RW=10
SRT_KELURAHAN=...
SRT_KECAMATAN=...
SRT_CITY=...
```

## Penyimpanan
- Disk `local` (privat): lampiran surat, bukti perubahan data, foto verifikasi, PDF terbit.
- Disk `public` + `storage:link`: hanya aset statis/PWA.

## Keputusan Arsitektur (ADR)
| ADR | Keputusan |
|---|---|
| ADR-01 | Monolith Laravel Blade (bukan SPA/REST) |
| ADR-02 | MySQL (bukan PostgreSQL) |
| ADR-03 | Auth sesi web (bukan JWT) |
| ADR-04 | 8 tabel inti; verifikasi via `data_update_requests.payload_json` |
| ADR-05 | Berkas sensitif disk privat |
| ADR-06 | Livewire selektif |
| ADR-07 | Nomor surat via `letter_sequences` + `lockForUpdate` |
| ADR-08 | QR = token opaque, validasi publik |
| ADR-09 | Verifikasi akun gate wajib sebelum fitur |
| ADR-10 | `users.member_id` UNIQUE ditautkan saat approve; 1 akun/KK via validasi |

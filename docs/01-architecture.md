# 01 - Arsitektur

## Stack & Versi
| Komponen | Pilihan |
|---|---|
| Bahasa | PHP 8.4.x |
| Framework | Laravel 12 (API-only `/api/v1` + Sanctum) |
| Klien | Aplikasi Mobile Flutter (`mobile/`) |
| View Minimal | Blade mandiri hanya untuk PDF surat (DomPDF) & halaman publik verifikasi QR (`/verify/{token}`) |
| DB | MySQL 8 (`srt`) |
| TZ / Locale | `Asia/Jakarta` / `id` |

## Layer
```
Route (/api/v1/*) -> [api | auth:sanctum | active | verified | role:pengurus] -> ApiController
      -> FormRequest (validasi) -> Service (domain) -> Model -> MySQL / Storage -> JSON
```

Aturan:
- Backend beroperasi sebagai Laravel REST API (`/api/v1`) untuk mobile, ditambah 1 route publik verifikasi QR (`/verify/{token}`) dan template PDF surat (`resources/views/pdf/letter.blade.php`).
- Controller tipis; logika domain di `app/Services`.
- Mutasi status (verifikasi, surat, perubahan data, pengaduan, iuran, laporan tamu) hanya lewat Service dengan transaksi + `lockForUpdate`.
- Otorisasi lewat Policy (`LetterRequestPolicy`, `FamilyPolicy`, `DataUpdateRequestPolicy`, `ComplaintPolicy`, `DuesBillPolicy`, `DuesPaymentPolicy`, `GuestReportPolicy`).

## Struktur Folder (inti)
```
app/
  Console/Commands/ BackupCommand, RecalculateDuesCommand
  Enums/          Role, Jabatan, VerificationStatus, OccupancyStatus, Gender,
                  Relationship, ChangeType, RequestStatus, LetterType, LetterStatus,
                  EventCategory, AnnouncementPriority,
                  ComplaintCategory, ComplaintStatus,
                  DuesType, DuesFrequency, DuesBillStatus, DuesPaymentStatus,
                  GuestReportStatus
  Http/
    Controllers/  Auth, Warga, Admin, PublicVerify, Verification
    Middleware/   EnsureVerified, EnsureRole, SecurityHeaders
    Requests/
  Models/         User, Family, FamilyMember, DataUpdateRequest, LetterRequest,
                  LetterSequence, Event, Announcement,
                  Complaint, ComplaintUpdate, DuesBill, DuesPayment, GuestReport, ActivityLog
  Policies/
  Services/       EligibilityService, VerificationService, LetterNumberService,
                  LetterWorkflowService, LetterPdfService, QrCodeService,
                  AgeCategory, FamilyExportService, DataUpdateApplyService,
                  ComplaintService, DuesBillingService, DuesPaymentService,
                  DuesExportService, GuestReportService, GuestReportExportService,
                  AnalyticsService, ActivityLogger
resources/views/  warga/ admin/ auth/ verification/ layouts/ components/ pdf/ public/
docs/
```

## Middleware
- `auth` - Laravel default.
- `verified` - `EnsureVerified`: hanya `users.verification_status = approved`.
- `role:pengurus` - `EnsureRole`.
- `SecurityHeaders` - header keamanan pada grup `web`.

Urutan aplikasi: `web, auth, verified, role:...`.

## Konfigurasi (.env)
```
APP_NAME="SRT Digital"
SRT_RT=01
SRT_RW=10
SRT_KELURAHAN=...
SRT_KECAMATAN=...
SRT_CITY=...
SRT_DUES_* / SRT_BACKUP_KEEP / SRT_MYSQLDUMP_PATH
```

## Penyimpanan
- Disk `local` (privat): lampiran surat, bukti perubahan data, foto verifikasi, PDF terbit, foto pengaduan, bukti bayar iuran, backup.
- Aset publik/PWA: `public/manifest.webmanifest`, `public/sw.js`, `public/offline.html`, `public/icons/` (tanpa data sensitif).

## Keputusan Arsitektur (ADR)
| ADR | Keputusan |
|---|---|
| ADR-01 | Monolith Laravel Blade (bukan SPA/REST) |
| ADR-02 | MySQL (bukan PostgreSQL) |
| ADR-03 | Auth sesi web (bukan JWT) |
| ADR-04 | 8 tabel Fase 1 + 5 tabel Fase 2; verifikasi via `data_update_requests.payload_json` |
| ADR-05 | Berkas sensitif disk privat |
| ADR-06 | Livewire selektif (superseded oleh ADR-14) |
| ADR-07 | Nomor surat via `letter_sequences` + `lockForUpdate` |
| ADR-08 | QR = token opaque, validasi publik |
| ADR-09 | Verifikasi akun gate wajib sebelum fitur |
| ADR-10 | `users.member_id` UNIQUE ditautkan saat approve; 1 akun/KK (superseded oleh ADR-17) |
| ADR-11 | Pengaduan warga + timeline status |
| ADR-12 | Iuran manual, verifikasi bukti, pembayaran sebagian |
| ADR-13 | Audit log + backup operasional minimal |
| ADR-14 | Blade + Alpine.js, tanpa Livewire |
| ADR-15 | Laporan tamu tanpa QR/scanner/peran keamanan; status sederhana + CSV |
| ADR-16 | Dashboard analitik agregat read-only, tanpa tabel baru |
| ADR-17 | Multi-akun per KK: 1 akun per NIK/anggota, `users.member_id` UNIQUE, lock `families` saat approve |
| ADR-18 | PWA installable + offline fallback; cache hanya aset statis, tanpa cache data sensitif |
| ADR-19 | Kompresi upload foto sisi klien (Canvas) |
| ADR-20 | Hash/encrypt No.KK/NIK + masking; read-path hash (CR-09A/B), drop plaintext menyusul (CR-09C) |

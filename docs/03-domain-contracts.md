# 03 — Kontrak Domain

## Enum (PHP 8.1 backed `string`)
| Enum | Cases |
|---|---|
| `Role` | `warga`, `pengurus` |
| `Jabatan` | `ketua_rt`, `sekretaris` |
| `VerificationStatus` | `unverified`, `pending`, `approved`, `rejected` |
| `OccupancyStatus` | `tetap`, `kontrak`, `kos` |
| `Gender` | `L`, `P` |
| `Relationship` | `kepala_keluarga`, `istri`, `anak`, `famili_lain` |
| `ChangeType` | `verifikasi`, `kelahiran`, `kematian`, `pindah`, `ubah_data` |
| `RequestStatus` | `pending`, `approved`, `rejected` |
| `LetterType` | `domisili`, `ktp_kk`, `skck`, `usaha`, `kematian` |
| `LetterStatus` | `menunggu_verifikasi`, `diproses`, `selesai`, `ditolak` |
| `EventCategory` | `kerja_bakti`, `rapat`, `sampah`, `posyandu`, `bansos` |
| `AnnouncementPriority` | `normal`, `penting`, `darurat` |
| `GuestReportStatus` | `dilaporkan`, `selesai`, `dibatalkan` |

Label UI Bahasa Indonesia dipetakan di tiap enum (`label()`).

## Eligibility Verifikasi
```
(sudah memiliki KTP: umur >= 17 tahun)
 ATAU
(status sudah menikah)  -- proxy MVP: relationship in {kepala_keluarga, istri}
```

## State Machine

### Verifikasi akun
```
unverified --submit-->   pending
pending    --approve-->  approved
pending    --reject-->   rejected
rejected   --resubmit--> pending
```
- Submit (satu transaksi): lock `users`; tolak bila status `pending`/`approved` atau ada
  pengajuan `pending` dengan NIK sama -> buat `data_update_requests`, set status `pending`.
- Approve (satu transaksi): lock `families` -> refresh request -> eligibility + NIK unik
  -> tolak bila anggota sudah punya akun atau kepala keluarga ganda -> buat/link
  `family_members` -> set `users.member_id`, `approved`, `verified_by/at` -> request `approved`.
- Reject: `verification_status=rejected`; request `rejected` + `admin_notes`. Resubmit = baris baru.

### Surat pengantar
```
menunggu_verifikasi --process--> diproses --approve--> selesai
menunggu_verifikasi --approve--> selesai
menunggu_verifikasi --reject-->  ditolak
```
- Approve: generate nomor + qr + pdf; status=selesai; approved_by/at.
- Reject: rejection_reason wajib.

### Perubahan data anggota (Fase 1, apply transaksional saat approve)
| change_type | Efek approve |
|---|---|
| kelahiran | buat `family_members` baru |
| kematian | set `is_alive=false` |
| ubah_data | update field anggota terkait |
| pindah | set `is_alive=false` (disederhanakan) |

## Kontrak Service
```php
EligibilityService::isEligible(?CarbonInterface $birth, Relationship $rel): bool

VerificationService::submit(User $u, array $data, string $kkPath, string $ktpPath): void
VerificationService::approve(DataUpdateRequest $req, User $actor): void
VerificationService::reject(DataUpdateRequest $req, User $actor, string $notes): void

DataUpdateApplyService::apply(DataUpdateRequest $req, User $actor): void

LetterNumberService::next(LetterType $type, ?CarbonImmutable $at = null): string
LetterWorkflowService::process(LetterRequest $l, User $actor): LetterRequest
LetterWorkflowService::approve(LetterRequest $l, User $actor): LetterRequest
LetterWorkflowService::reject(LetterRequest $l, User $actor, string $reason): LetterRequest

LetterPdfService::generate(LetterRequest $l): string
QrCodeService::dataUri(string $url): string

AgeCategory::of(CarbonInterface $birth): string  // balita|<5, anak|<17, produktif|<60, lansia>=60
FamilyExportService::csv(Collection $families): StreamedResponse
```

## Penomoran Surat
Format `{seq:03}/RT{RT}-RW{RW}/{bulanRomawi}/{YYYY}` contoh `014/RT01-RW10/XII/2026`.
Counter per `year` di `letter_sequences`, dibungkus transaksi + `lockForUpdate`, reset tiap tahun.

## Fase 2 - Pengaduan
- Enum `ComplaintCategory`: `kebersihan|keamanan|infrastruktur|sosial|lain`.
- Enum `ComplaintStatus`: `baru|diproses|selesai|ditolak`.
- Transisi: `baru -> diproses|ditolak`; `diproses -> selesai|ditolak`; status final tidak berubah.
- Tolak wajib catatan. Setiap transisi menulis `complaint_updates` + `activity_logs`.

## Fase 2 - Iuran
- Enum `DuesType`: `sampah|kas`. Enum `DuesFrequency`: `mingguan|bulanan`.
- Enum `DuesBillStatus`: `belum_bayar|sebagian|lunas`.
- Enum `DuesPaymentStatus`: `pending|verified|rejected`.
- Periode: mingguan dinormalisasi Senin-Minggu; bulanan tanggal 1-akhir bulan.
  `due_date` default `period_end`, dapat diubah saat generate.
- Nominal default dari `config(srt.dues.amounts.{type}.{frequency})`, dapat override saat generate.
- Generate massal semua KK; periode identik dilewati; rentang tumpang-tindih jenis sama dihitung bentrok.
- Pembayaran sebagian diperbolehkan: `outstanding = amount - paid_amount`.
  Hanya satu pembayaran `pending` per tagihan; nominal `1..outstanding`.
- `pending`/`rejected` tidak mengurangi tunggakan; `verified` menambah `paid_amount` dan
  menghitung ulang status (`>= amount` lunas).

## Kontrak Service Fase 2
- `ComplaintService::create(User,array): Complaint`, `transition(Complaint,User,ComplaintStatus,?string): Complaint`.
- `DuesBillingService::generate(type,frequency,periodStart,amount?,dueDate?,actor): array{created,skipped,conflicts,period_start,period_end,amount}`.
- `DuesPaymentService::submit(bill,user,amount,paidAt,proofPath): DuesPayment` (transaction + lock),
  `verify(payment,actor): void`, `reject(payment,actor,notes): void`.
- `DuesExportService::csv(bills): StreamedResponse`, `arrearsByFamily(): Collection`.
- `ActivityLogger::log(?User,string,?Model,string,array): void` (created_at saja).

## Fase 3 - Lapor Tamu (CR-04)
- Enum `GuestReportStatus`: `dilaporkan|selesai|dibatalkan`.
- Transisi: `dilaporkan -> selesai|dibatalkan`; status final tidak berubah.
- Pembatalan wajib alasan (disimpan di `activity_logs.properties.note`); transisi lain menulis audit log.
- `GuestReportService::create(User,array): GuestReport` (transaction),
  `transition(GuestReport,User,GuestReportStatus,?string): GuestReport` (transaction + `lockForUpdate`).
- `GuestReportExportService::csv(Collection): StreamedResponse`; filter status/tanggal/kata kunci.
- Policy: `view` = pengurus atau KK pemilik; `manage` = pengurus; `cancel` = KK pemilik saat `dilaporkan`.

## Fase 3 - Dashboard Analitik (CR-05)
- `AnalyticsService::summary(string $period): array`, periode `month|quarter|year`;
  default `month` bila nilai tidak dikenal.
- Kependudukan: total KK, anggota hidup, penerima bansos, sebaran hunian, dan kelompok usia.
- Surat: total + jumlah per status/jenis, difilter `created_at` dalam rentang.
- Iuran: total tagihan, terbayar, tunggakan, tingkat koleksi, status, dan rekap per jenis;
  tagihan difilter `period_start` dalam rentang.
- Pengaduan: total + jumlah per status/kategori, difilter `created_at` dalam rentang.
- Tamu: total laporan, total orang, jumlah per status, dan tren per hari (bulan) atau
  per bulan (3 bulan/tahun), difilter `visit_at` dalam rentang.
- Tidak ada tabel baru; agregasi dilakukan dari data yang sudah ada.

## Fase 3 - Multi-Akun per KK (CR-06)
- Registrasi dengan `no_kk` existing memakai `families` yang ada; data KK tidak diubah.
- Registrasi `no_kk` baru tetap membuat `families` + user `unverified`.
- `family_members` dibuat saat approve verifikasi, atau ditautkan bila NIK sudah tercatat
  pada KK yang sama dan belum memiliki akun.
- Invariant: satu NIK/anggota maksimal satu akun; satu KK boleh banyak akun.
- Semua akun satu KK berbagi data family-scoped; aktor tetap dicatat di audit log.
- Tanpa tabel/kolom baru; `users.member_id` UNIQUE + `family_members.nik` UNIQUE
  menjadi pertahanan terakhir.

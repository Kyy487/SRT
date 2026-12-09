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
- Submit: buat `data_update_requests(change_type=verifikasi, payload, status=pending)`; `users.verification_status=pending`.
- Approve (satu transaksi): eligibility + NIK unik -> buat `family_members` -> set `users.member_id`, `approved`, `verified_by/at` -> request `approved`.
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

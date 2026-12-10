# 14 - Architecture Decision Records (Index)

- ADR-01 Monolith Laravel Blade (bukan SPA/REST)
- ADR-02 MySQL (bukan PostgreSQL)
- ADR-03 Auth sesi web (bukan JWT)
- ADR-04 8 tabel Fase 1 + 5 tabel Fase 2; verifikasi via `data_update_requests.payload_json`
- ADR-05 Berkas sensitif disk privat
- ADR-06 Livewire selektif (superseded oleh ADR-14)
- ADR-07 Nomor surat via `letter_sequences` + `lockForUpdate`
- ADR-08 QR = token opaque, validasi publik
- ADR-09 Verifikasi akun gate wajib sebelum fitur
- ADR-10 `users.member_id` UNIQUE ditautkan saat approve; 1 akun/KK via validasi
  (superseded oleh ADR-17)
- ADR-11 Pengaduan warga + timeline status (`ADR-11-complaints.md`)
- ADR-12 Iuran manual, verifikasi bukti, pembayaran sebagian (`ADR-12-dues.md`)
- ADR-13 Audit log + backup operasional minimal (`ADR-13-audit-backup.md`)
- ADR-14 Blade + Alpine.js, tanpa Livewire (`ADR-14-ui-stack-alpine.md`)
- ADR-15 Laporan tamu tanpa QR/scanner/peran keamanan (ADR-15-guest-reports.md)
- ADR-16 Dashboard analitik agregat read-only, tanpa tabel baru (ADR-16-analytics.md)
- ADR-17 Multi-akun per KK: 1 akun per NIK/anggota (ADR-17-multi-account.md)
- ADR-18 PWA installable + offline fallback aman (ADR-18-pwa.md)
- ADR-19 Kompresi upload foto sisi klien (ADR-19-upload-compression.md)
- ADR-20 Hash/encrypt identitas No.KK/NIK + masking (ADR-20-identity-hash-masking.md)

Detail keputusan tercatat di `01-architecture.md` dan `13-changelog.md`.
Perubahan ADR wajib melalui Change Request (lihat `12-ai-contract.md`).

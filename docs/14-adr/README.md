# 14 - Architecture Decision Records (Index)

- ADR-01 Monolith Laravel Blade (bukan SPA/REST)
- ADR-02 MySQL (bukan PostgreSQL)
- ADR-03 Auth sesi web (bukan JWT)
- ADR-04 8 tabel inti; verifikasi via `data_update_requests.payload_json`
- ADR-05 Berkas sensitif disk privat
- ADR-06 Livewire selektif
- ADR-07 Nomor surat via `letter_sequences` + `lockForUpdate`
- ADR-08 QR = token opaque, validasi publik
- ADR-09 Verifikasi akun gate wajib sebelum fitur
- ADR-10 `users.member_id` UNIQUE ditautkan saat approve; 1 akun/KK via validasi
- ADR-11 Pengaduan warga + timeline status (`ADR-11-complaints.md`)
- ADR-12 Iuran manual, verifikasi bukti, pembayaran sebagian (`ADR-12-dues.md`)
- ADR-13 Audit log + backup operasional minimal (`ADR-13-audit-backup.md`)

Detail keputusan tercatat di `01-architecture.md` dan `13-changelog.md`.
Perubahan ADR wajib melalui Change Request (lihat `12-ai-contract.md`).

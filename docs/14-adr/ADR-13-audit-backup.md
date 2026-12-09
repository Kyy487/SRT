# ADR-13: Audit Log & Backup Operasional Minimal

- Status: Accepted (CR-02)
- Date: 2026-12-09

## Context
Fitur CRUD dan verifikasi finansial perlu jejak aksi dan pemulihan dasar.

## Decision
- `activity_logs` mencatat aksi penting (actor, subject, properties JSON, IP, created_at).
- `srt:backup` membuat arsip zip dump DB + berkas privat; retensi `SRT_BACKUP_KEEP` (default 7).
- Jadwal harian 02:00 via scheduler; command manual tetap tersedia.
- Hardening minimum: security headers, HTTPS produksi, throttle form sensitif.

## Consequences
- Jejak audit tersedia tanpa paket eksternal; backup bergantung pada ketersediaan `mysqldump` untuk MySQL.
- Belum ada offsite storage/enkripsi backup otomatis; perlu SOP operasional hosting.

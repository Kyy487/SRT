# ADR-15 - Laporan Tamu

## Status
Diterima (CR-04, 2026-12-09).

## Konteks
RT membutuhkan pencatatan tamu yang datang ke lingkungan. Fitur harus sederhana,
dapat diaudit, dan tidak menambah peran baru atau alur verifikasi berlapis.

## Keputusan
- Satu tabel `guest_reports` tanpa tabel riwayat terpisah.
- Status `dilaporkan`, `selesai`, `dibatalkan`; transisi hanya
  `dilaporkan -> selesai|dibatalkan`.
- Warga pemilik KK membuat laporan dan dapat membatalkan selama masih `dilaporkan`
  dengan alasan wajib; pengurus melihat semua laporan dan mengubah status.
- Telepon tamu wajib format `628...`; jadwal kunjungan tidak boleh di masa lalu.
- Tanpa QR, scanner, peran keamanan, halaman publik, atau foto tamu.
- Pengurus dapat mengekspor CSV sesuai filter.
- Alasan pembatalan/transisi dicatat pada `activity_logs` beserta pelaku.

## Konsekuensi
- Riwayat transisi tidak tampil sebagai timeline di UI; audit tersedia di log aktivitas.
- Perluasan ke QR/scanner/peran keamanan harus melalui Change Request baru.

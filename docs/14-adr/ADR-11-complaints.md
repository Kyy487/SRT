# ADR-11: Pengaduan Warga dengan Timeline Status

- Status: Accepted (CR-02)
- Date: 2026-12-09

## Context
Warga perlu kanal pelaporan masalah lingkungan yang sederhana tanpa aplikasi terpisah.

## Decision
- Gunakan tabel `complaints` + `complaint_updates` (timeline append-only).
- Kategori tetap (`kebersihan|keamanan|infrastruktur|sosial|lain`); foto/GPS opsional.
- Koordinat harus berpasangan; transisi `baru -> diproses -> selesai|ditolak`, `baru -> ditolak`.
- Penolakan wajib catatan; akses data dibatasi policy pemilik KK/pengurus.

## Consequences
- Riwayat penanganan dapat diaudit; tidak ada assignment/petugas kompleks di Fase 2.
- Tidak ada notifikasi push; pembaruan dilihat lewat dashboard/halaman detail.

# 07 — Kontrak Penyimpanan Berkas

| Jenis | Disk | Path | Akses |
|---|---|---|---|
| Foto verifikasi KK | local (privat) | `verifications/{user_id}/kk.{ext}` | pemilik + pengurus |
| Foto verifikasi KTP | local (privat) | `verifications/{user_id}/ktp.{ext}` | pemilik + pengurus |
| Lampiran surat | local (privat) | `letters/{user_id}/{uuid}.{ext}` | via controller ber-otorisasi |
| Bukti perubahan data | local (privat) | `change-requests/{family_id}/{uuid}.{ext}` | pengurus/pemilik |
| PDF surat terbit | local (privat) | `letters/pdf/{year}/{slug}.pdf` | unduh ber-otorisasi |
| Aset publik/PWA | public (statis) | `public/manifest.webmanifest`, `public/sw.js`, `public/offline.html`, `public/icons/*` | publik |

Aturan:
- Nama file UUID / pola tetap; mimes `jpg/jpeg/png/pdf`; maks 5 MB.
- Tidak ada URL publik langsung untuk lampiran sensitif.
- Hapus file yatim saat record dihapus (observer/cleanup).
- Disk `local` default Laravel mengarah ke `storage/app/private`.

## Endpoint penyajian
- Lampiran/foto: route ber-otorisasi (`LetterPolicy` / `DataUpdateRequestPolicy`).
- PDF surat: `GET /surat/{letter}/pdf` (pemilik) & `GET /admin/surat/{letter}/pdf` (pengurus).

## Path Fase 2
| Jenis | Disk | Path | Akses |
|---|---|---|---|
| Foto pengaduan | local (privat) | `complaints/{family_id}/{uuid}.{ext}` | pemilik KK + pengurus |
| Bukti bayar iuran | local (privat) | `dues/{family_id}/{uuid}.{ext}` | pemilik KK + pengurus |
| Arsip backup | local (privat) | `backups/backup-{Ymd-His}.zip` | operator (CLI) |

Aturan tambahan:
- Foto pengaduan opsional, mimes jpg/jpeg/png, maks 5 MB.
- Bukti bayar wajib, mimes jpg/jpeg/png/pdf, maks 5 MB.
- Backup berisi dump database + isi `storage/app/private` (kecuali folder `backups`).
- Retensi default 7 arsip, diatur `SRT_BACKUP_KEEP`.

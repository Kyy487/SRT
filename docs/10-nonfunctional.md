# 10 — Non-Fungsional (MVP)

- HTTPS/TLS di produksi; dev Laragon via HTTP.
- CSRF aktif; mass-assignment dijaga `$fillable`.
- Eager loading relasi di list (hindari N+1); index pada kolom filter/sort.
- Otorisasi di setiap endpoint (middleware + policy); validasi server-side wajib.
- File privat via disk `local`; tanpa URL publik langsung.
- Autentikasi sesi web (Laravel guard) + rate limit login.
- Bahasa UI: Indonesia.
- Paginasi 15/halaman.
- Waktu: `Asia/Jakarta`.
- Aksesibilitas: target >=48dp, kontras WCAG AA, label form.

## Kinerja ringan
- PDF generation sinkron (volumen rendah).
- Tidak memakai queue/redis di MVP.
- Kompresi foto sisi klien (CR-08B): input gambar upload diproses di browser
  (Canvas API, maks 1600px, JPEG 0.82, target ~1,5 MB) sebelum submit; PDF tidak diubah.
- Jika kompresi gagal/tidak didukung, file asli tetap dipakai dan validasi server tetap berlaku.

## PWA (CR-07)
- Service worker aktif hanya pada konteks aman (HTTPS/localhost).
- `public/sw.js` disajikan dengan `Cache-Control: no-cache, no-store, must-revalidate`.
- Cache PWA hanya untuk aset statis same-origin (`/build/`, ikon, manifest, favicon).
- Navigasi offline memakai fallback `offline.html`; request HTML terautentikasi/API tidak di-cache.
- Tidak ada background sync/push/offline mutation untuk data pribadi.

## Hardening Operasional (CR-02)
- Security headers global pada respons web; HSTS saat HTTPS; URL dipaksa HTTPS di produksi.
- Rate limit `throttle:20,1` pada POST pengaduan dan pembayaran iuran.
- Audit trail `activity_logs` untuk verifikasi akun, perubahan data, surat, pengaduan,
  iuran, dan generate tagihan; menyimpan IP dan properties JSON.
- Backup harian 02:00 (`srt:backup`): dump MySQL (mysqldump) atau salin SQLite,
  dikemas zip bersama berkas privat; retensi default 7.
- Perintah pemeliharaan `srt:dues:recalculate` untuk membangun ulang `paid_amount`
  dan status tagihan dari pembayaran terverifikasi.
- Health check `/up` tersedia untuk monitoring.

## Identitas Sensitif (CR-09A/B)
- `no_kk`/`nik` disimpan juga sebagai hash HMAC SHA-256 (`*_hash`) + encrypted + last4.
- Lookup/read-path utama memakai hash; plaintext masih dipertahankan sementara (CR-09C drop setelah verifikasi).
- UI/PDF/export sensitif menampilkan No.KK/NIK termask.
- Key hash: `SRT_IDENTITY_HASH_KEY` (fallback `APP_KEY`); rotasi key butuh rehash terencana.
- Sebelum CR-09C: jalankan `srt:backfill-identity-hashes` dan pastikan `*_hash` tidak NULL.

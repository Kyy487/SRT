# ADR-18 - PWA Installable + Offline Fallback Aman

- Status: Accepted
- Tanggal: 2026-12-10
- CR: CR-07 (Fase 3)

## Konteks
SRT perlu dapat dipasang sebagai aplikasi web dan tetap memberi respons yang jelas saat
koneksi warga tidak stabil. Namun data SRT mencakup KK, verifikasi, surat, iuran,
pengaduan, dan tamu; perangkat warga dapat dipakai bersama, sehingga cache offline
yang salah dapat membocorkan data.

## Keputusan
- Tambah manifest statis `public/manifest.webmanifest` dan ikon PWA di `public/icons/`.
- Tambah service worker statis `public/sw.js` dengan scope `/`.
- Service worker:
  - precache `offline.html`, manifest, ikon, favicon;
  - navigation: network-only, fallback ke `/offline.html` saat jaringan gagal;
  - aset statis same-origin (`/build/`, `/icons/`, manifest, favicon): cache-first runtime;
  - non-GET/cross-origin/request non-statis tidak di-cache.
- `public/.htaccess` menambah MIME manifest dan header no-cache untuk `sw.js`.
- Metadata PWA dipasang di layout `srt`, `guest`, `app`; registrasi SW dilakukan dari
  `resources/js/app.js` hanya pada secure context dan non-Vite-dev.
- Tidak ada background sync, push, atau cache HTML/API terautentikasi.

## Konsekuensi
- Aplikasi dapat di-install pada browser yang mendukung PWA.
- Saat offline, navigasi menampilkan fallback statis, bukan data lama.
- Data sensitif tidak disimpan oleh service worker.
- Aset build lama dibersihkan saat cache version berubah.

## Alternatif yang Ditolak
- Workbox/plugin PWA baru: menambah dependency dan konfigurasi di luar kebutuhan.
- Cache halaman terautentikasi: risiko kebocoran data pada perangkat bersama.
- Offline mutation/background sync: butuh konflik data dan kontrak baru.

# 09 — Kontrak UI

Aksesibilitas: target sentuh >= 48x48dp; kontras teks WCAG AA; label form eksplisit;
status badge berteks (bukan warna saja); paginasi 15/halaman.

## Layout
- `layouts/srt` (warga & pengurus) + `layouts/guest` (login/register/verify publik).
- `layouts/app` hanya untuk halaman profil Breeze yang tersisa.
- Navigasi: Dashboard, Keluarga, Perubahan Data, Surat, Iuran, Pengaduan, Tamu, Kalender,
  Pengumuman; menu Admin (pengurus) termasuk Analitik.

## Halaman Warga
| Halaman | Data | Aksi |
|---|---|---|
| Dashboard | ringkasan KK, surat terbaru, agenda terdekat | navigasi |
| KK Digital | family + members + kategori usia (No.KK/NIK termask) | ajukan perubahan |
| Perubahan Data | riwayat + status | buat pengajuan |
| Surat (index) | list + status badge | buat/lihat/unduh |
| Surat (create) | form jenis + upload | kirim (<=3 langkah) |
| Surat (show) | detail + timeline 4 status | unduh PDF |
| Kalender | events urut start_time | lihat |
| Pengumuman | list, `darurat` disorot | lihat |

## Halaman Verifikasi
| Halaman | Data | Aksi |
|---|---|---|
| Verifikasi | status + form | submit NIK/foto; pending -> menunggu; rejected -> resubmit |
| Admin Verifikasi | list pending (change_type=verifikasi) | tinjau/approve/reject |

## Halaman Pengurus
| Halaman | Data | Aksi |
|---|---|---|
| Dashboard | hitungan KK/anggota/surat per status | – |
| Kependudukan | tabel + filter hunian/kategori + jumlah akun | filter, export CSV |
| Perubahan Data | list non-verifikasi | approve/reject |
| Review Surat | detail + berkas | process/approve/reject |
| CRUD Agenda | form | CRUD |
| CRUD Pengumuman | form | CRUD |

## Komponen
- `status-badge` (teks + warna), `card`, `empty-state`, `form-field`, `flash`.
- Interaksi ringan memakai Alpine.js; tidak ada komponen Livewire.

## PWA (Fase 3, CR-07)
- Manifest: `public/manifest.webmanifest` (standalone, `start_url`/`scope` `/`, theme emerald).
- Ikon: `public/icons/` (192, 512, maskable 512, apple touch).
- Service worker: `public/sw.js`, scope root; precache offline page/manifest/ikon/favicon.
- Cache: hanya aset statis same-origin (`/build/`, `/icons/`, manifest, favicon).
- Navigasi: network-only; jika offline gagal, fallback ke `public/offline.html`.
- Tidak ada cache HTML terautentikasi, data KK/surat/iuran/API, atau mutasi offline.
- Metadata PWA dipasang di layout `srt`, `guest`, dan `app`.

## Halaman Fase 2
- Warga: `/pengaduan` (daftar + status), `/pengaduan/create` (kategori, foto opsional,
  lokasi manual/GPS), `/pengaduan/{id}` (detail + timeline).
- Warga: `/iuran` (kartu total tunggakan + tabel tagihan), `/iuran/{id}` (rincian,
  form bayar sebagian dengan batas sisa, riwayat pembayaran).
- Pengurus: `/admin/pengaduan` (filter status/kategori), detail dengan aksi transisi.
- Pengurus: `/admin/iuran` (ringkasan total/terbayar/tunggakan, filter, tabel, panel
  tunggakan per KK), `/admin/iuran/generate` (default nominal dinamis), detail verifikasi.
- Pengurus: `/admin/aktivitas` (log audit + filter).
- Dashboard warga menampilkan total tunggakan dan pengaduan aktif; dashboard pengurus
  menampilkan pengaduan baru, total tunggakan, dan jumlah bukti menunggu verifikasi.

## Komponen
- Badge `<x-status>` mendukung `baru`, `sebagian`, `lunas`, `belum_bayar`, `pending`,
  `verified`, `rejected` selain status Fase 1.
- Navigasi: warga mendapat Iuran, Pengaduan & Tamu; pengurus mendapat Iuran, Pengaduan,
  Tamu, Analitik, dan Aktivitas.

## Halaman Fase 3 (CR-04)
- Warga: `/tamu` (daftar + status), `/tamu/create` (form tamu + jadwal), `/tamu/{id}`
  (detail + pembatalan saat masih `dilaporkan`).
- Pengurus: `/admin/tamu` (filter status/tanggal/kata kunci, ekspor CSV), detail dengan
  aksi `selesai|dibatalkan` (alasan wajib saat membatalkan).
- Dashboard warga & pengurus menampilkan kartu “Tamu Hari Ini”.
- Badge `<x-status>` mendukung `dilaporkan` dan `dibatalkan`.

## Halaman Fase 3 (CR-05)
- Pengurus: `/admin/analitik` dengan filter `period=month|quarter|year` (default `month`).
- Ringkasan kependudukan: total KK, anggota hidup, penerima bansos, sebaran hunian,
  dan kelompok usia.
- Rekap surat per status/jenis, iuran (tagihan/terbayar/tunggakan/tingkat koleksi),
  pengaduan per status/kategori, serta tamu per status dan tren per hari/bulan.
- Visualisasi memakai bar Tailwind sederhana; tidak menambah library grafik.
- Navigasi pengurus menambahkan menu "Analitik" setelah Dashboard.

## Halaman Fase 3 (CR-06)
- Register: label “Daftar / Gabung KK”; hint bahwa `no_kk` existing otomatis bergabung.
- Field data KK hanya wajib untuk KK baru; untuk KK existing data lama tidak diubah.
- Login: helper text Mode B menjelaskan `no_kk` + NIK memilih akun anggota yang sesuai.
- Admin Verifikasi: detail menampilkan jumlah akun pada KK terkait.
- Kependudukan: kolom “Akun” menampilkan jumlah akun per KK; empty state tetap jelas.

## UX Upload (CR-08B)
- Input foto KK/KTP, foto pengaduan, bukti iuran, lampiran surat, dan dokumen pendukung
  menampilkan status persiapan file (`aria-live="polite"`).
- Foto besar dikompresi otomatis di browser sebelum submit; PDF tidak diubah.
- Jika kompresi gagal, UI menampilkan fallback dan file asli tetap dipakai.
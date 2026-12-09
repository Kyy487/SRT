# 09 — Kontrak UI

Aksesibilitas: target sentuh >= 48x48dp; kontras teks WCAG AA; label form eksplisit;
status badge berteks (bukan warna saja); paginasi 15/halaman.

## Layout
- `layouts/srt` (warga & pengurus) + `layouts/guest` (login/register/verify publik).
- `layouts/app` hanya untuk halaman profil Breeze yang tersisa.
- Navigasi: Dashboard, Keluarga, Surat, Kalender, Pengumuman; menu Admin (pengurus).

## Halaman Warga
| Halaman | Data | Aksi |
|---|---|---|
| Dashboard | ringkasan KK, surat terbaru, agenda terdekat | navigasi |
| KK Digital | family + members + kategori usia | ajukan perubahan |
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
| Kependudukan | tabel + filter hunian/kategori | filter, export CSV |
| Perubahan Data | list non-verifikasi | approve/reject |
| Review Surat | detail + berkas | process/approve/reject |
| CRUD Agenda | form | CRUD |
| CRUD Pengumuman | form | CRUD |

## Komponen
- `status-badge` (teks + warna), `card`, `empty-state`, `form-field`, `flash`.
- Interaksi ringan memakai Alpine.js; tidak ada komponen Livewire.

## PWA (Fase 3, belum diimplementasikan)
- Manifest dan service worker belum tersedia; ditunda bersama offline cache.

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
- Navigasi: warga mendapat Iuran & Pengaduan; pengurus mendapat Iuran, Pengaduan, Aktivitas.

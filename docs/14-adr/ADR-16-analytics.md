# ADR-16 - Dashboard Analitik Pengurus (Agregasi Read-Only)

- Status: Accepted
- Tanggal: 2026-12-09
- CR: CR-05 (Fase 3)

## Konteks
Pengurus membutuhkan ringkasan kondisi RT lintas modul: kependudukan, surat, iuran,
pengaduan, dan tamu. Data sudah tersedia di tabel transaksi; kebutuhan utama adalah
membaca agregat per periode tanpa menambah kompleksitas operasional.

## Keputusan
- Dashboard analitik membaca langsung dari tabel yang ada: `families`, `family_members`,
  `letter_requests`, `dues_bills`, `complaints`, dan `guest_reports`.
- Tidak ada tabel/kolom baru, job terjadwal, atau penyimpanan snapshot analitik.
- Periode analitik: `month` (bulan berjalan), `quarter` (3 bulan termasuk bulan berjalan),
  dan `year` (tahun berjalan). Nilai tidak dikenal jatuh ke `month`.
- Filter tanggal:
  - surat/pengaduan memakai `created_at`;
  - iuran memakai `period_start` tagihan;
  - tamu memakai `visit_at`.
- Tingkat koleksi iuran dihitung dari rasio `SUM(paid_amount) / SUM(amount)` tagihan
  pada rentang periode.
- Tren tamu dikelompokkan per hari untuk periode bulan dan per bulan untuk periode
  3 bulan/tahun. Visualisasi memakai bar Tailwind sederhana, tanpa library grafik.
- Akses hanya untuk `pengurus` melalui middleware `role:pengurus` dan pemeriksaan
  `abort_unless` di controller. Tidak ada data identitas sensitif yang ditampilkan,
  hanya agregat.

## Konsekuensi
- Tidak ada migrasi baru; rollback cukup menghapus route/controller/view/service.
- Kinerja bergantung pada volume data. Untuk skala RT, agregasi langsung masih memadai;
  bila data tumbuh besar, snapshot/cache dapat dipertimbangkan lewat CR baru.
- Angka analitik bersifat near-real-time karena dihitung saat halaman dibuka.

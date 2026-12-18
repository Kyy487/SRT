# 18 - Rancangan Redesign Mobile, Keterbaruan, Roadmap (1 Minggu)

Tanggal: 2026-12-18  
Status: draft eksekusi desain/implementasi mobile  
Acuan: `docs/00-overview.md`, `docs/03-domain-contracts.md`, `docs/04-http-api-contract.md`, `docs/09-ui-contracts.md`, `docs/12-ai-contract.md`, `docs/16-demo-accounts.md`, `docs/17-runbook.md`

## 1. Tujuan
- Menyediakan blueprint redesign mobile SRT Digital (390px, Android-first) untuk warga + pengurus yang bisa langsung dipakai AI desain/implementor.
- Menutup gap kepatuhan akademik:
  - **Evaluasi 2 / SubCPMK 3 (17 Des 2026):** minimal 8 aktivitas/fitur perhitungan matematis yang hasilnya tampil di UI.
  - **Evaluasi 3 / SubCPMK 4 (07 Jan 2027):** integrasi minimal 1 API publik + URL API publik ditampilkan di layar Tentang Aplikasi.
- Menjaga keselarasan dengan backend existing (`/api/v1`, Sanctum, role `warga/pengurus`, data sensitif masked).

## 2. Konteks Produk (ringkas)
SRT Digital adalah aplikasi administrasi RT/RW: warga mengajukan layanan, pengurus memverifikasi dan memproses.

- **Warga (client):** daftar/gabung KK, verifikasi identitas, lihat KK, ajukan surat/pengaduan/iuran/tamu, lihat pengumuman/agenda.
- **Pengurus (admin):** review verifikasi, proses surat, tindak pengaduan, verifikasi bukti iuran, pantau dashboard/antrean/kependudukan/analitik.
- **Server:** Laravel + MySQL + API `/api/v1` + file privat.

Alur transaksi utama:
1. Warga daftar/gabung KK.
2. Warga kirim verifikasi (NIK + data diri + foto KK/KTP).
3. Pengurus approve/reject (+catatan).
4. Warga approved memakai layanan.
5. Pengurus memproses permintaan sampai status final.

## 3. Gap Saat Ini (keterbaruan)

| Area | Kondisi saat ini | Gap | Target keterbaruan |
|---|---|---|---|
| Perhitungan matematis | Baru terlihat: sisa tagihan, total tunggakan, collection rate, usia, agregasi count | Belum tegas sebagai 8 fitur hitung yang tampil di UI | 9 perhitungan eksplisit + label rumus di UI |
| API publik (SubCPMK 4) | Belum ada widget/data API publik | Wajib minimal 1 API publik | 1 API utama (BMKG) + fallback + cache singkat |
| Layar Tentang | Belum ada layar Tentang di daftar mobile | Wajib tampilkan URL API publik | Layar Tentang Aplikasi berisi versi, tim, URL endpoint, status update |
| Pengaduan | Ada GPS/photo/timeline | Belum tampil jarak ke Balai RT / geocode | Tampilkan jarak Haversine + alamat hasil reverse geocode (opsional) |
| Tamu | Ada lapor/batal/status | Belum tampil durasi menginap & badge >24 jam | Durasi jam/hari + badge "Wajib lapor (>24 jam)" |
| Surat/Pengaduan | Ada status/timeline | Belum tampil durasi/SLA | Durasi proses + rata-rata SLA di analitik |
| Iuran | Ada sisa/tagihan | Belum tampil countdown jatuh tempo transparan | Badge H-x/lewat x hari + rumus sisa |
| Analitik | Ada agregat | Belum tampil rasio/tren/perbandingan periode | % bansos, rata-rata jiwa/KK, delta periode, SLA rata-rata |

## 4. Keputusan Desain (dikunci untuk sprint 1 minggu)

| Keputusan | Nilai default sprint ini | Catatan |
|---|---|---|
| API publik utama | **BMKG prakiraan cuaca wilayah RT** | Relevan untuk agenda kerja bakti/pengaduan. Tampilkan URL endpoint final di layar Tentang |
| API publik cadangan | Jadwal sholat (MyQuran) / Hari libur nasional | Dipakai hanya jika BMKG wilayah tidak stabil saat demo |
| Koordinat Balai RT | `lat: -6.200000`, `lng: 106.816666` (placeholder, wajib diganti) | Disimpan di config mobile; dipakai Haversine |
| Rekening iuran | BCA 1234567890 a.n. Kas RT 03/RW 05 | Sudah ada di `mobile/lib/core/config.dart` |
| SLA target surat/pengaduan | 2 hari kerja | Tampilkan "Tepat waktu / Melebihi SLA" |
| Batas lapor tamu | > 24 jam = wajib lapor | Badge merah/peringatan + microcopy |
| Denda iuran | Tidak dihitung uang (hanya keterlambatan hari) | Hindari asumsi kebijakan; aman untuk demo |

## 5. Fitur Perhitungan Matematis (wajib tampil UI)

| # | Fitur hitung | Rumus | Layar tampil | Sumber data |
|---|---|---|---|---|
| 1 | Sisa tagihan | `sisa = nominal - terbayar_terverifikasi` | Daftar/Detail Iuran, Bayar | `bill.amount`, `bill.paid_amount` |
| 2 | Validasi nominal bayar | `0 < bayar <= sisa` | Form Bayar | input + sisa |
| 3 | Total tunggakan KK | `Σ sisa` (status != lunas) | Beranda Warga, Iuran, Dasbor Pengurus | bills |
| 4 | Collection rate | `(terbayar/tertagih) x 100%` | Detail Iuran, Dasbor, Analitik | dues summary |
| 5 | Usia anggota | `floor((today - birth_date)/365.25)` | Keluarga, Kependudukan | member.birth_date |
| 6 | Countdown jatuh tempo | `due_date - today` hari | Beranda, Daftar/Detail Iuran | bill.due_date |
| 7 | Durasi/SLA proses | `selesai_at - created_at`; rata-rata | Detail Surat/Pengaduan, Analitik | timestamps/status history |
| 8 | Durasi menginap tamu | `leave_at - visit_at`; flag `>24 jam` | Form/Detail Tamu | guest visit/leave |
| 9 | Jarak Haversine | jarak GPS aduan ke Balai RT (m/km) | Form/Detail Pengaduan, Admin Pengaduan | lat/lng + koordinat RT |
| 10 | Rasio/tren kependudukan | `anggota/KK`, `% bansos`, `% status`, delta periode | Kependudukan, Analitik | agregat |

Target minimum: 8 fitur. Rencana ini memasang 10 agar aman saat demo.

## 6. Mapping API Publik

### API utama (disarankan)
- Provider: BMKG Data Terbuka.
- Contoh endpoint (diganti sesuai kode wilayah RT saat implementasi): `https://api.bmkg.go.id/publik/prakiraan-cuaca?adm4=31.71.03.1001`
- Data dipakai: cuaca, suhu, kelembapan, waktu prakiraan/peringatan.
- UI: kartu "Cuaca RT" (Beranda/Info/Dasbor), badge update terakhir, tombol muat ulang.

### Aturan tampilan
- Layar **Tentang Aplikasi** wajib menampilkan: nama API, fungsi, URL endpoint lengkap, sumber, waktu fetch terakhir, status sukses/gagal.
- Jika gagal: fallback "Data publik tidak tersedia" + retry; fitur utama RT tetap jalan.
- Jangan menyimpan data sensitif warga ke cache publik; cache API publik singkat (mis. 10-30 menit).

## 7. Struktur Layar (deliverable desain)

### Warga
1. Splash/Cek sesi
2. Login
3. Register/Gabung KK
4. Verifikasi Akun
5. Beranda Warga
6. Layanan (hub)
7. Daftar Surat
8. Form Ajukan Surat
9. Detail Surat
10. Daftar Pengaduan
11. Form Pengaduan
12. Detail Pengaduan
13. Daftar Iuran
14. Detail Tagihan + Riwayat
15. Form Bayar/Upload Bukti
16. Daftar Tamu
17. Form Lapor Tamu
18. Detail Tamu
19. Info (Pengumuman + Agenda)
20. Keluarga/KK Digital
21. Profil Warga
22. Tentang Aplikasi

### Pengurus
23. Dasbor Pengurus
24. Antrean Pengurus
25. Detail Verifikasi (aksi)
26. Detail Surat (aksi)
27. Detail Pengaduan (aksi)
28. Detail Bukti Iuran (aksi)
29. Kependudukan
30. Analitik
31. Akun Pengurus

Catatan: 31 layar (aman > 21). Minimal wajib demo: 1,2,4,5,8,10,11,13,14,16,18,21,22,23,25,26,28,31,22? (cukup subset).

## 8. Roadmap 1 Minggu (selesai)

Asumsi: 1 tim kecil (1 UI/UX + 1 Flutter + 1 backend integrasi/test) atau 1-2 orang full-stack. Mulai: 2026-12-18, selesai: 2026-12-24.

| Hari | Fokus | Output | Kriteria selesai |
|---|---|---|---|
| H1 (18 Des) | Kunci scope & data | Brief final, pilih API publik, tetapkan koordinat Balai RT, daftar 9 perhitungan | Semua keputusan di Bagian 4 terkunci |
| H2 (19 Des) | Design system | Token warna/tipe/spacing, komponen (badge, card, form, upload, timeline, chart), nav | Komponen reusable siap dipakai |
| H3 (20 Des) | Flow warga utama | Layar 1-15 (auth, beranda, surat, pengaduan, iuran) low+high-fi | Flow warga utama bisa diklik |
| H4 (21 Des) | Flow warga lanjutan + pengurus | Layar 16-27 (tamu, info, keluarga, profil, dasbor/antrean/detail admin) | Flow pengurus utama bisa diklik |
| H5 (22 Des) | Analitik, Tentang, API publik | Layar 28-31 + widget BMKG + layar Tentang URL API + anotasi 9 perhitungan | Semua gap SubCPMK 3/4 tertutup di desain |
| H6 (23 Des) | Implementasi prioritas | Hitungan UI, widget API publik, layar Tentang, jarak/SLA/durasi/countdown | Fitur demo jalan di app |
| H7 (24 Des) | QA + demo pack | Test, perbaikan bug, skrip demo, screenshot, checklist laporan/video | Siap submit/demo |

## 9. Timeline Detail (jam kerja)

| Slot | Aktivitas | PIC | Deliverable |
|---|---|---|---|
| H1 09:00-12:00 | Audit gap soal vs aplikasi | PM/Dev | checklist kepatuhan |
| H1 13:00-17:00 | Kunci API publik & konstanta | Dev | config API + koordinat RT |
| H2 09:00-17:00 | Design system Figma | UI/UX | library komponen |
| H3 09:00-17:00 | Desain flow warga | UI/UX | 15 layar |
| H4 09:00-17:00 | Desain flow pengurus + tamu/info | UI/UX | 12 layar |
| H5 09:00-12:00 | Layar analitik + tentang | UI/UX | layar 28-31 |
| H5 13:00-17:00 | Anotasi rumus/API | UI/UX+Dev | spec handoff |
| H6 09:00-12:00 | Implementasi hitungan UI | Flutter | sisa/countdown/SLA/usia/durasi |
| H6 13:00-17:00 | Implementasi API publik + Tentang | Flutter | widget BMKG + URL API |
| H7 09:00-12:00 | QA device/chrome + fix | QA/Dev | bug list closed |
| H7 13:00-17:00 | Demo/laporan/video | Tim | paket submit |

## 10. Backlog Implementasi (setelah desain)

### P1 (wajib demo)
- Tambah util perhitungan: `sisaTagihan`, `tunggakanTotal`, `collectionRate`, `age`, `daysUntilDue`, `duration`, `haversineDistance`.
- Tambah widget kartu perhitungan di Beranda/Iuran/Detail/Analitik.
- Tambah layar Tentang Aplikasi (versi, tim, URL API publik, status fetch).
- Tambah service API publik + model + fallback state.

### P2 (nilai tambah)
- Reverse geocode lokasi pengaduan.
- Badge hari libur nasional di agenda.
- Perbandingan tren periode (delta %).

## 11. Checklist Kepatuhan Submit

### Evaluasi 2 / SubCPMK 3
- [ ] >=8 perhitungan matematis tampil di UI dan bisa didemokan.
- [ ] Alur client-admin-server jelas.
- [ ] Screenshot fitur hitung masuk laporan.
- [ ] Video demo menampilkan input -> proses hitung -> hasil.

### Evaluasi 3 / SubCPMK 4
- [ ] Minimal 1 API publik terintegrasi di aplikasi.
- [ ] URL endpoint API publik tampil di layar Tentang Aplikasi.
- [ ] Laporan mencantumkan kembali hasil Evaluasi 2 (kumulatif).
- [ ] Video demo menampilkan data API publik berhasil dimuat + fallback/error.

### Administratif
- [ ] Nama folder sesuai format kampus (`IFB355_EVAL2_NPM_NAMA` / `IFB355_EVAL3_NPM_NAMA`).
- [ ] Cover berisi daftar anggota (max 5) + peran.
- [ ] Laporan format kampus + screenshot + video MP4.

## 12. Risiko & Mitigasi
- **API publik down/lambat:** siapkan fallback data terakhir + mock snapshot + tombol retry.
- **IP Wi-Fi berubah saat demo mobile:** pakai Chrome localhost untuk demo utama, HP sebagai cadangan.
- **Perhitungan tidak terlihat:** wajib ada label rumus/microcopy di kartu UI.
- **Scope melebar:** kunci P1 dulu, P2 hanya jika H6 selesai.

## 13. Definisi Selesai (DoD)
- 30 layar desain tersedia (low+high-fi) + prototype flow utama.
- 9-10 perhitungan matematis terlihat di UI.
- 1 API publik tampil di aplikasi + URL-nya ada di layar Tentang.
- `flutter analyze` dan `flutter test` lulus; `php artisan test --compact` tetap lulus.
- Dokumen ini + changelog diperbarui.
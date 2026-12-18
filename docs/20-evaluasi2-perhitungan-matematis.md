# 20 - Rencana Implementasi Evaluasi 2 (Perhitungan Matematis di UI)

Tanggal: 2026-12-18  
Status: implementasi P1 selesai (mobile), perlu validasi demo/manual  
Fokus: **Evaluasi 2 / SubCPMK 3** saja (bukan Evaluasi 3/API publik)

## 1. Tujuan
Menambahkan minimal **8 aktivitas perhitungan matematis** yang **hasilnya tampil di UI** mobile SRT, menggunakan data backend `/api/v1` yang sudah ada.

Catatan kepatuhan:
- Perhitungan tidak cukup hanya ada di backend/internal; hasil/rumus ringkas harus terlihat oleh pengguna di layar.
- Evaluasi 2 menilai alur client-admin-server; perhitungan ini akan ditampilkan di sisi warga dan/atau pengurus.

## 2. Sumber Data (sudah ada)

| Data | Endpoint/sumber | Field |
|---|---|---|
| Tagihan iuran | `GET /api/v1/dues`, `GET /api/v1/dues/{id}`, dashboard | `amount`, `paid_amount`/`paid`, `outstanding`, `due_date`, `status`, `payments[]` |
| Ringkasan iuran | `GET /api/v1/dashboard`, `/api/v1/dues` | `outstanding_total` |
| Keluarga/anggota | `GET /api/v1/family` | `birth_date`, `age`, relasi, gender |
| Surat | `GET /api/v1/letters`, detail | `created_at`, `approved_at`, `status` |
| Pengaduan | `GET /api/v1/complaints`, detail | `created_at`, status updates/timestamps, `latitude`, `longitude` |
| Tamu | `GET /api/v1/guests`, detail | `visit_at`, `leave_at`, `guest_count` |
| Analitik admin | `GET /api/v1/admin/analytics` | families/members/bansos/occupancy/age/dues/complaints/guests |
| Konstanta | `GET /api/v1/meta` | `geo.rt_office_lat/lng`, `sla.target_days`, `sla.guest_report_hours` |

Tidak ada endpoint baru untuk perhitungan.

## 3. Daftar Perhitungan (target 10, minimum lulus 8)

| ID | Perhitungan | Rumus | Input | Output UI | Lokasi UI |
|---|---|---|---|---|---|
| M1 | Sisa tagihan | `sisa = max(0, amount - paid)` | amount, paid_amount | "Sisa Rp..." + bar progres | Iuran list/detail, bayar |
| M2 | Validasi nominal bayar | `valid = bayar > 0 && bayar <= sisa` | input bayar, sisa | error/disable submit + helper "maks Rp..." | Form bayar iuran |
| M3 | Total tunggakan KK | `tunggakan = Î£ sisa(tagihan belum lunas)` | bills/outstanding_total | kartu "Total tunggakan" | Beranda warga, iuran |
| M4 | Collection rate | `rate = billed==0 ? 0 : (paid/billed)*100` | billed, paid | persen + label "Terkumpul" | Detail iuran/admin analitik |
| M5 | Usia anggota | `usia = floor((hari_ini - birth_date)/365.2425)` | birth_date | "X tahun" + kategori usia | Keluarga, kependudukan |
| M6 | Countdown jatuh tempo | `hari = due_date.dateOnly - today.dateOnly` | due_date | "H-3", "Hari ini", "Lewat 2 hari" | Beranda, iuran list/detail |
| M7 | Durasi/SLA proses | `durasi = end-start`; `sla_ok = durasi_hari <= target` | created_at, approved_at/updated status | "Proses 1 hari 2 jam", badge SLA | Detail surat/pengaduan, analitik |
| M8 | Durasi menginap tamu | `durasi = leave_at - visit_at`; `wajib = durasi_jam > 24` | visit_at, leave_at/now | "12 jam", badge ">24 jam wajib lapor" | Form/detail/list tamu |
| M9 | Jarak lokasi ke Balai RT | Haversine km/m | lat,lng aduan, geo RT | "1,2 km dari Balai RT" | Form/detail pengaduan |
| M10 | Rasio kependudukan | `jiwa_per_kk = members/families`; `%bansos=bansos/families*100` | families,members,bansos | kartu rasio/persen | Admin analitik/kependudukan |

Rumus Haversine (M9):
- `a = sinÂ²(dLat/2) + cos(lat1)*cos(lat2)*sinÂ²(dLng/2)`
- `c = 2*atan2(sqrt(a), sqrt(1-a))`
- `d = R*c`, `R=6371 km`

## 4. Mapping Layar (tempat hasil hitung tampil)

| Layar | Hitung yang tampil |
|---|---|
| Beranda warga (`home_screen.dart`) | M3 total tunggakan, M6 countdown tagihan terdekat |
| Iuran list (`dues_screens.dart`) | M1 sisa, M3 total tunggakan, M6 countdown/status jatuh tempo |
| Iuran detail/bayar (`dues_screens.dart`) | M1 sisa, M2 validasi nominal, M4 progres bayar |
| Keluarga (`family_screen.dart`) | M5 usia (sudah ada) + ringkasan jumlah/kategori usia |
| Surat list/detail (`letters_screens.dart`) | M7 durasi proses/SLA sejak pengajuan |
| Pengaduan form/detail (`complaints_screens.dart`) | M9 jarak GPS ke Balai RT, M7 umur laporan |
| Tamu list/detail/form (`guests_screens.dart`) | M8 durasi menginap + badge wajib lapor >24 jam |
| Dashboard admin (`admin_dashboard_screen.dart`) | M3/M4 ringkas, M7 rata-rata SLA (jika data tersedia) |
| Analitik admin (`analytics_screen.dart`) | M4 collection rate, M10 rasio/%, delta sederhana |

## 5. Perubahan Teknis yang Direncanakan (saat implementasi)

### File baru (rencana)
- `mobile/lib/core/calc.dart` â€” fungsi murni perhitungan (tanpa UI).
- `mobile/lib/core/widgets/calc_widgets.dart` (opsional) â€” kartu/row kecil "Hasil hitung".
- `mobile/test/calc_test.dart` â€” unit test fungsi hitung.

### File yang diubah (rencana)
- `mobile/lib/features/warga/home_screen.dart`
- `mobile/lib/features/warga/dues_screens.dart`
- `mobile/lib/features/warga/family_screen.dart`
- `mobile/lib/features/warga/letters_screens.dart`
- `mobile/lib/features/warga/complaints_screens.dart`
- `mobile/lib/features/warga/guests_screens.dart`
- `mobile/lib/features/pengurus/admin_dashboard_screen.dart`
- `mobile/lib/features/pengurus/analytics_screen.dart`
- `mobile/lib/core/format.dart` (helper format hari/jam/jarak bila perlu)

### Batasan
- Jangan ubah kontrak API kecuali benar-benar perlu; utamakan hitung dari payload existing.
- Jangan simpan data sensitif baru.
- Jangan pakai endpoint publik (itu Evaluasi 3).

## 6. Aturan UI untuk Perhitungan
- Setiap hitungan tampil sebagai teks/angka yang jelas, bukan hanya logika tersembunyi.
- Tambahkan label konteks: contoh "Sisa = Tagihan - Terverifikasi", "H-3 dari jatuh tempo", "Jarak dari Balai RT".
- Untuk error input (M2), tampilkan pesan validasi spesifik.
- Nilai uang pakai `rupiah(...)`; persen 1 desimal; jarak <1 km tampil meter.
- Jika data tidak cukup (mis. tanggal kosong/GPS null), tampilkan fallback "-" + alasan singkat.

## 7. Rencana Test

### Otomatis
- Unit test Dart untuk `calc.dart`: M1-M10 (normal, nol, null, batas).
- `flutter test` harus lulus.
- `flutter analyze` harus 0 issue.

### Manual/smoke
- Login warga demo -> cek Beranda tunggakan/countdown.
- Buka Iuran -> cek sisa, bayar nominal > sisa ditolak, nominal valid diterima.
- Buka Keluarga -> cek usia tampil.
- Buka Tamu -> cek durasi dan badge >24 jam.
- Buka Pengaduan -> ambil GPS -> cek jarak ke Balai RT tampil.
- Login pengurus -> cek analitik collection rate/rasio.

## 8. Checklist Demo Evaluasi 2
- [ ] Minimal 8 perhitungan tampil di UI.
- [ ] Ada bukti input -> proses -> hasil (screenshot/video).
- [ ] Alur client-admin-server tetap berjalan.
- [ ] Tidak ada regresi flow utama (login, surat, pengaduan, iuran, tamu).
- [ ] Dokumen/changelog diperbarui setelah implementasi.

## 9. Urutan Eksekusi Implementasi
1. Buat `calc.dart` + unit test.
2. Terapkan M1-M4,M6 di modul Iuran/Beranda.
3. Terapkan M5 di Keluarga + M8 di Tamu.
4. Terapkan M7 di Surat/Pengaduan + M9 di Pengaduan.
5. Terapkan M4/M10 di Dashboard/Analitik pengurus.
6. Jalankan analyze/test, lalu update changelog + catatan demo.

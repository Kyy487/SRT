# 21 - Rencana Implementasi Evaluasi 3 (API Publik + Layar Tentang)

Tanggal: 2026-12-18  
Status: rencana implementasi (belum ada perubahan kode fitur)  
Fokus: **Evaluasi 3 / SubCPMK 4** (setelah Evaluasi 2)

## 1. Tujuan
Memenuhi Evaluasi 3:
- Integrasi **minimal 1 API publik** ke aplikasi mobile.
- Menampilkan **URL API publik** di layar **Tentang Aplikasi**.
- Menjaga demo client-admin-server tetap berjalan (nilai kumulatif dari Evaluasi 2).

## 2. Keputusan Data (update 2026-12-18)

| Item | Nilai | Status |
|---|---|---|
| Wilayah BMKG | Gunungmasigit, `adm4=32.17.07.2008` | final |
| URL endpoint | `https://api.bmkg.go.id/publik/prakiraan-cuaca?adm4=32.17.07.2008` | final (untuk demo ini) |
| Nama API (UI) | `BMKG Prakiraan Cuaca` | final |
| Sumber | `https://data.bmkg.go.id/` | final |
| Koordinat acuan | `-6.786306, 106.957556` (Gunung Masigit) | final (tidak perlu spesifik rumah) |
| Tim 1 | Moch Riezky Dwi Kuswanto / 152024133 | final |
| Tim 2 | Dummy (placeholder nama/NPM) | placeholder, bisa diganti |
| Kontak | menyusul | pending |
| Rekening | tidak dipakai | tidak perlu |

Konstanta sudah disiapkan: `config/srt.php`, `.env.example`, `.env` lokal, `mobile/lib/core/config.dart`, `GET /api/v1/meta` (`public_api`, `geo`, `sla`).

## 3. Pilihan API Publik

### Utama (dipilih)
- **BMKG Prakiraan Cuaca** (`GET` JSON publik, tanpa auth).
- Alasan: relevan untuk kegiatan RT (kerja bakti/agenda/pengaduan), gratis, mudah ditampilkan.
- Field yang dipakai (defensif, sesuai response aktual): lokasi/adm4, waktu prakiraan (`local_datetime`/`datetime`), cuaca/deskripsi, suhu (`t`), kelembapan (`hu`).

### Cadangan (jika endpoint utama bermasalah saat demo)
- MyQuran jadwal sholat (publik) atau API hari libur nasional.
- Cadangan hanya diaktifkan dengan mengganti config `public_api` + mapper; URL tetap ditampilkan di layar Tentang.

## 4. Desain UX/UI

### 4.1 Layar baru: Tentang Aplikasi (wajib)
Akses: Profil > "Tentang Aplikasi" (warga & pengurus).

Isi wajib:
- Nama app + versi (`SRT Digital v1.0.0`).
- Deskripsi singkat (aplikasi layanan RT: surat, pengaduan, iuran, tamu).
- Tim pengembang (nama/NPM/peran) — placeholder.
- **API publik yang digunakan**:
  - Nama API
  - Fungsi singkat
  - **URL endpoint lengkap** (bisa disalin)
  - Sumber
  - Waktu fetch terakhir
  - Status: berhasil/gagal/memuat
- Info server: base URL API aktif (read-only), mode mock/real.
- Kontak RT/rekening (opsional, sudah ada config).

### 4.2 Widget API publik (tampil di app)
- **Beranda Warga**: kartu "Cuaca RT (BMKG)" ringkas (cuaca sekarang/terdekat, suhu, kelembapan, waktu update, tombol refresh).
- **Layar Info Warga** (atau section di Info): kartu cuaca detail 3-6 prakiraan terdekat.
- **Dashboard Pengurus** (opsional P2): ringkasan cuaca kecil.

State UI wajib:
- Loading (skeleton/spinner kecil).
- Sukses (data + waktu update + sumber).
- Gagal (pesan ramah + tombol "Coba lagi"; tidak memblokir fitur RT).
- Empty/tidak cocok (fallback teks).

### 4.3 Penempatan URL (kepatuhan)
URL endpoint publik minimal muncul di:
1. Layar Tentang Aplikasi (wajib).
2. Label kecil "Sumber/Endpoint" di kartu cuaca (disarankan).

## 5. Perubahan Teknis (rencana)

### 5.1 Mobile (utama)
File baru:
- `mobile/lib/data/public_weather_service.dart` — fetch + parse BMKG (Dio/http via Dio existing), timeout 10s.
- `mobile/lib/data/public_weather_models.dart` — model prakiraan cuaca.
- `mobile/lib/features/common/about_screen.dart` — layar Tentang Aplikasi.
- `mobile/lib/core/widgets/public_weather_card.dart` — kartu cuaca reusable.

File ubah:
- `mobile/lib/core/config.dart` — sudah ada konstanta; pastikan dipakai fallback.
- `mobile/lib/data/models.dart` — sudah support `Meta.publicApi*`; tambah helper bila perlu.
- `mobile/lib/features/warga/profile_screen.dart` — tambah menu ke Tentang.
- `mobile/lib/features/pengurus/account_screens.dart` — tambah menu ke Tentang.
- `mobile/lib/features/warga/home_screen.dart` — tambah kartu cuaca.
- `mobile/lib/features/warga/info_screens.dart` — tambah section cuaca.
- `mobile/pubspec.yaml` — tidak perlu dependency baru (Dio sudah ada).

### 5.2 Backend (opsional fallback CORS untuk demo web)
Jika fetch BMKG langsung dari Flutter Web kena CORS:
- Tambah endpoint ringan `GET /api/v1/public/weather` (auth:sanctum/verified atau publik read-only) yang proxy ke BMKG dengan cache singkat 10 menit.
- Response menyertakan `source_url` (URL publik BMKG asli) agar URL publik tetap ditampilkan.
- Default implementasi: coba direct fetch dulu di mobile; proxy hanya jika perlu.

## 6. Kontrak Data Internal (service)

```dart
class PublicWeatherForecast {
  final DateTime? time;
  final String weather;
  final double? temperature;
  final double? humidity;
  final String location;
}

class PublicWeatherResult {
  final String apiName;
  final String apiUrl;      // URL publik asli (wajib tampil)
  final DateTime fetchedAt;
  final List<PublicWeatherForecast> items;
}
```

Aturan:
- Parsing defensif (`null` safe).
- Jangan crash jika struktur JSON berubah; tampilkan state gagal.
- Cache in-memory 10 menit per endpoint.

## 7. Risiko & Mitigasi

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Kode `adm4` placeholder salah | data kosong/gagal | tampilkan error ramah + URL tetap terlihat; ganti config saat data final |
| CORS saat demo Flutter Web | widget gagal load | fallback proxy backend `/api/v1/public/weather` atau demo lewat Android/emulator |
| BMKG down/lambat | kartu error | timeout 10s, retry, cache terakhir |
| Struktur JSON BMKG berubah | parse error | parser defensif + raw fallback message |
| Data final terlambat | demo pakai placeholder | semua nilai dari config/env/meta |

## 8. Checklist Test / Demo

### Otomatis
- Unit test parser BMKG JSON (normal/minimal/null/missing field).
- Widget test About screen menampilkan URL endpoint.
- `flutter analyze` + `flutter test`.

### Manual
- Buka Profil > Tentang Aplikasi: URL endpoint publik terlihat dan bisa disalin.
- Buka Beranda: kartu cuaca tampil (loading lalu data) atau error fallback + retry.
- Matikan internet / pakai URL salah: app tidak crash, fitur RT tetap bisa dipakai.
- Cek mode mock=false dengan backend nyata.

## 9. Urutan Eksekusi
1. Kunci data final (`adm4`, koordinat, tim/NPM/kontak).
2. Buat model + service fetch BMKG + parser test.
3. Buat layar Tentang Aplikasi (URL wajib).
4. Tambah kartu cuaca di Beranda/Info.
5. Tambah fallback proxy backend hanya jika web CORS mengganggu demo.
6. QA, screenshot, update changelog/docs.

## 10. Definition of Done (Eval 3)
- [ ] API publik berhasil dipanggil dan datanya tampil di UI.
- [ ] URL endpoint API publik tampil jelas di layar Tentang Aplikasi.
- [ ] Ada fallback error/retry.
- [ ] `flutter analyze` dan `flutter test` lulus.
- [ ] Laporan/video menampilkan integrasi API publik + URL.

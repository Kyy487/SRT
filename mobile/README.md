# SRT Digital — Aplikasi Mobile (Flutter)

Aplikasi RT/RW untuk **warga** dan **pengurus**, mengikuti desain Figma
[SRT Digital Mobile](https://www.figma.com/design/vBnmFi7ShSBP2FJLop2Bep) dan terhubung ke
API Laravel (`/api/v1`) dari repo SRT.

> **Status:** kode ditulis tanpa Flutter SDK di lingkungan penulisnya, jadi **belum pernah dikompilasi
> atau dijalankan**. Sintaks Dart sudah diperiksa dengan parser, tetapi tipe/analisis penuh belum.
> Langkah pertama Anda: `flutter pub get && flutter analyze`. Perbaikan kecil kemungkinan masih diperlukan.

## Menjalankan

```bash
# 1. Buat folder platform (android/ ios/) — hanya sekali
flutter create . --org id.srt --project-name srt_mobile --platforms=android,ios

# 2. Dependensi
flutter pub get
flutter analyze

# 3a. Mode DEMO (data tiruan, tanpa server) — default
flutter run

# 3b. Terhubung ke backend Laravel
flutter run --dart-define=USE_MOCK=false \
            --dart-define=API_BASE_URL=http://10.0.2.2:8000/api/v1
```

`10.0.2.2` = localhost komputer dari emulator Android. Di iOS Simulator pakai `http://127.0.0.1:8000/api/v1`;
di perangkat fisik pakai IP LAN komputer atau domain HTTPS.

**Akun demo (mode mock, kata sandi bebas):** `warga@srt.test`, `pengurus@srt.test`, `baru@srt.test` (belum verifikasi).

## Izin platform (tambahkan setelah `flutter create`)

**Android** — `android/app/src/main/AndroidManifest.xml`, di dalam `<manifest>`:
```xml
<uses-permission android:name="android.permission.INTERNET"/>
<uses-permission android:name="android.permission.CAMERA"/>
<uses-permission android:name="android.permission.ACCESS_FINE_LOCATION"/>
<uses-permission android:name="android.permission.ACCESS_COARSE_LOCATION"/>
```
Untuk server `http://` saat pengembangan, tambahkan `android:usesCleartextTraffic="true"` pada `<application>`
(**jangan** untuk rilis; gunakan HTTPS).
`flutter_secure_storage` mensyaratkan `minSdkVersion 23` di `android/app/build.gradle(.kts)`.

**iOS** — `ios/Runner/Info.plist`:
```xml
<key>NSCameraUsageDescription</key><string>Mengambil foto dokumen, bukti pembayaran, dan pengaduan.</string>
<key>NSPhotoLibraryUsageDescription</key><string>Memilih foto dokumen dan bukti pembayaran.</string>
<key>NSLocationWhenInUseUsageDescription</key><string>Melampirkan lokasi pada pengaduan.</string>
```

## Struktur

```
lib/
  main.dart, app.dart        # entry + pemilih layar akar (login / verifikasi / warga / pengurus)
  core/
    config.dart              # USE_MOCK, API_BASE_URL, rekening iuran, kontak darurat
    theme/                   # tokens.dart (warna & text style dari Figma), app_theme.dart
    api/api_client.dart      # Dio + token Bearer + pemetaan error Laravel (422/401/403)
    state/app_state.dart     # sesi & peran (ChangeNotifier + InheritedNotifier, tanpa paket state)
    widgets/                 # UI kit: card, button, badge, field, picker, upload, nav, loader
  data/
    models.dart              # model JSON
    repository.dart          # kontrak
    api_repository.dart      # implementasi ke Laravel
    mock_repository.dart     # data tiruan (demo & pengembangan UI)
  features/
    auth/                    # login, daftar, verifikasi akun
    warga/                   # beranda, layanan, keluarga, surat, pengaduan, iuran, tamu, info, profil
    pengurus/                # dasbor, antrean, verifikasi akun, proses surat, tanggapi pengaduan,
                             # verifikasi iuran, data warga, laporan, pengumuman, log aktivitas
```

Satu aplikasi, dua peran: setelah login, `AppState` memilih `WargaShell` atau `PengurusShell` dari
`role` yang dikirim server. Warga yang belum disetujui diarahkan ke layar **Verifikasi Akun**.

## Pemetaan Figma → kode

| Figma | Kode |
|---|---|
| Variabel `SRT/Color` | `Tk` di `core/theme/tokens.dart` |
| Text style `Text/display…caption` | `Ts` di `core/theme/tokens.dart` |
| Komponen `Button/Primary·Secondary` | `SrtButton` |
| `Badge/*` | `StatusBadge` + `kindFor(status)` |
| `Input/Field` | `SrtField`, `PickerField`, `DateField`, `UploadBox` |
| `BottomNav`, `AdminNav` | `SrtBottomNav` / `TabShell` |
| Layar 01–15 (warga) | `features/auth`, `features/warga` |
| Layar 16–26 (pengurus) | `features/pengurus` |

## Penyimpangan dari Figma (mengikuti backend nyata)

Beberapa isian di Figma disesuaikan dengan aturan validasi API/web yang sudah ada:

- **Verifikasi akun:** NIK, jenis kelamin, tanggal lahir, hubungan keluarga, foto KK & KTP (bukan "No. KK").
- **Ajukan surat:** lampiran **wajib**; jenis surat dari server (`/meta`).
- **Pengaduan:** 5 kategori dari server; tanpa "tingkat urgensi" dan "anonim" (belum ada di backend).
- **Lapor tamu:** wajib No. WhatsApp & alamat asal tamu; tanpa "lama menginap".
- **Iuran:** pembayaran per tagihan dengan nominal, tanggal, dan bukti.
- **Pengumuman (pengurus):** judul, prioritas, isi. Tanpa notifikasi push (belum ada).

## Belum ada / catatan

- **Notifikasi push** (FCM), **login sidik jari**, **ubah data keluarga**, dan **kelola pengurus** belum dibuat.
- Lampiran surat & bukti hanya **gambar** (kamera/galeri); PDF belum didukung (butuh `file_picker`).
- Daftar memuat maksimal 5 halaman (5×20 item) per layar; belum ada "muat lebih banyak".
- Ikon memakai Material Icons, bukan Heroicons Figma.
- Rekening iuran & kontak darurat masih konstanta di `core/config.dart`.
- Tes: `flutter test` (format & alur login mock). Belum dijalankan.

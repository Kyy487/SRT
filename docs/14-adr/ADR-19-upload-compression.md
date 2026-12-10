# ADR-19 - Kompresi Upload Foto Sisi Klien

- Status: Accepted
- Tanggal: 2026-12-10
- CR: CR-08B (Fase 3)

## Konteks
Warga mengunggah foto KTP/KK, bukti iuran, foto pengaduan, dan lampiran dari ponsel.
Ukuran foto kamera modern sering melebihi kebutuhan administrasi RT dan menyebabkan
unggah lambat/gagal. Server sudah membatasi ukuran, tetapi penolakan setelah upload
tetap buruk untuk UX.

## Keputusan
- Tambah modul browser `resources/js/image-upload-compressor.js` tanpa dependency baru.
- Input upload gambar bertanda `data-compress-image` dikompresi sebelum submit.
- Default: sisi terpanjang 1600px, JPEG quality 0.82, target ~1,5 MB.
- Nama file hasil kompresi dinormalisasi ke ekstensi `.jpg` saat output JPEG.
- `createImageBitmap(file, { imageOrientation: 'from-image' })` dipakai bila tersedia,
  dengan fallback aman.
- PDF dan file non-gambar tidak dikompresi.
- Jika browser tidak mendukung atau kompresi gagal, file asli dipakai.
- Validasi server-side (`mimes`, `max:5120`) tetap final.

## Konsekuensi
- Payload upload foto lebih kecil dan lebih stabil di koneksi mobile.
- Tidak ada perubahan skema DB atau storage.
- Metadata EXIF dapat hilang saat re-encode; orientasi ditangani saat decode.
- Hasil kompresi bergantung dukungan browser; fallback menjaga form tetap berfungsi.

## Alternatif yang Ditolak
- Library kompresi npm: menambah dependency.
- Kompresi server-side saja: tetap membebani upload awal.
- Menurunkan batas server tanpa kompresi: meningkatkan gagal upload warga.

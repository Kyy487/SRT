# 11 — Kriteria Penerimaan (Fase 1, 2 & 3)

1. Warga register KK baru -> auto-login -> dialihkan `/verifikasi`; fitur lain terkunci.
2. Register dengan `no_kk` existing bergabung ke KK lama tanpa membuat `families` baru
   atau mengubah data KK.
3. Verifikasi: akun dewasa (umur >=17) OR `relationship in {kepala_keluarga, istri}` dapat submit -> `pending`.
4. Akun umur <17 dan `relationship=anak` -> `422` (tidak memenuhi syarat).
5. Pengurus approve verifikasi -> `family_members` dibuat/ditautkan, `users.member_id` terisi, akun `approved`.
6. Approve verifikasi dengan NIK bentrok KK lain atau anggota yang sudah punya akun -> `422`.
7. Pengurus reject -> `rejected` + alasan; warga resubmit -> `pending`.
8. Login Mode A (email) berfungsi untuk semua status; Mode B (No.KK+NIK) berfungsi setelah `approved`.
9. Warga lihat KK digital + anggota + kategori usia.
10. Warga ajukan perubahan data + upload -> pengurus approve/reject -> apply transaksional.
11. Warga ajukan surat -> `menunggu_verifikasi`.
12. Approve surat -> nomor berurut unik + PDF + QR; `/verify/{token}` VALID.
13. Dua approve surat bersamaan tidak menghasilkan nomor duplikat.
14. Pengurus filter kependudukan + export CSV sesuai filter.
15. Pengurus CRUD agenda & pengumuman; warga melihat; `darurat` disorot.
16. Warga tidak bisa akses `/admin/*` (403); pengurus tidak bisa unduh surat warga lain (403).
17. `php artisan migrate:fresh --seed` sukses; `php artisan test` hijau; `pint` bersih.

## Kriteria Tambahan Fase 2 (CR-02)
18. Warga membuat pengaduan tanpa foto/lokasi -> tersimpan `baru` + timeline awal.
19. Koordinat hanya salah satu (lat/lng) -> 422; foto >5 MB / mime salah -> 422.
20. Warga lain tidak dapat melihat/mengunduh foto pengaduan KK lain (403).
21. Pengurus `baru -> diproses -> selesai`; transisi tidak sah ditolak; tolak wajib catatan.
22. Generate iuran membuat tagihan semua KK; periode identik dilewati; tumpang-tindih
    jenis sama dihitung bentrok; periode mengikuti Senin-Minggu / 1-akhir bulan.
23. Pembayaran sebagian: `pending` tidak mengurangi tunggakan; verifikasi menambah
    `paid_amount`; status menjadi `sebagian`, lalu `lunas` setelah sisa dibayar.
24. Overpay dan pembayaran kedua saat masih `pending` ditolak; tolak pengurus tidak
    mengubah tunggakan dan warga dapat mengirim ulang.
25. Export CSV iuran sesuai filter; total tunggakan per KK benar; `srt:dues:recalculate`
    membangun ulang tagihan; security headers hadir; perintah `srt:backup` terdaftar.

## Kriteria Tambahan Fase 3 (CR-04)
26. Warga membuat laporan tamu valid -> tersimpan `dilaporkan`, terhubung ke KK + pelapor.
27. Telepon bukan format `628...` -> 422; `visit_at` masa lalu -> 422; `leave_at`
    sebelum `visit_at` -> 422.
28. Warga lain tidak dapat melihat laporan tamu KK lain (403).
29. Warga pemilik KK dapat membatalkan selama `dilaporkan` (wajib alasan); status final
    tidak dapat dibatalkan (403).
30. Pengurus melihat semua laporan, filter status/tanggal/kata kunci, dan export CSV.
31. Pengurus `dilaporkan -> selesai`; `dilaporkan -> dibatalkan` wajib alasan; transisi
    dari status final ditolak.
32. Dashboard warga/pengurus menghitung “Tamu Hari Ini” dan navigasi Tamu berfungsi.

## Kriteria Tambahan Fase 3 (CR-05)
33. Pengurus dapat membuka `/admin/analitik`; warga mendapat 403.
34. Filter periode `month|quarter|year` bekerja; nilai tidak sah jatuh ke `month`.
35. Ringkasan menampilkan KK, anggota hidup, bansos, hunian, usia, surat, iuran,
    pengaduan, dan tamu sesuai rentang periode.
36. Tidak ada tabel baru; agregasi hanya baca dan tidak mengubah data transaksi.

## Kriteria Tambahan Fase 3 (CR-06)
37. Satu KK dapat memiliki dua akun atau lebih; setiap akun terhubung ke anggota berbeda.
38. Registrasi KK existing tanpa mengisi data KK tetap berhasil; data KK lama tidak berubah.
39. Registrasi KK baru tanpa data KK -> 422; data KK wajib untuk KK baru.
40. Submit verifikasi dengan NIK yang masih `pending` di akun lain -> 422.
41. Approve menautkan `family_members` existing tanpa akun dan tidak membuat anggota duplikat.
42. Approve anggota yang sudah punya akun atau kepala keluarga kedua -> 422.
43. Login Mode B dengan `no_kk` + NIK memilih akun anggota yang sesuai dalam KK multi-akun.

## Kriteria Tambahan Fase 3 (CR-07)
44. `manifest.webmanifest` valid dengan `name`, `short_name`, `start_url`, `scope`, `display=standalone`, dan ikon 192/512.
45. Layout `srt`, `guest`, dan `app` memuat link manifest, theme color, dan ikon Apple touch.
46. Service worker terdaftar pada scope `/` di konteks aman dan tidak aktif pada Vite dev hot.
47. Navigasi saat offline menampilkan `offline.html`; request HTML terautentikasi/API tidak di-cache.
48. Service worker hanya men-cache aset statis same-origin (`/build/`, ikon, manifest, favicon).
49. `public/sw.js` disajikan dengan header no-cache; tidak ada dependency baru.

## Kriteria Tambahan Fase 3 (CR-08B)
50. Input foto verifikasi, pengaduan, iuran, surat, dan perubahan data memiliki kompresi client-side.
51. Foto besar dikompresi sebelum submit (maks 1600px, target ~1,5 MB, JPEG 0.82) dan nama file hasil normalisasi `.jpg`.
52. PDF tidak dikompresi dan tetap lolos validasi.
53. Jika kompresi gagal/tidak didukung, file asli tetap dipakai; validasi server-side tetap final.
54. Tidak ada dependency baru; test, Pint, view cache, dan build lulus.

## Kriteria Tambahan Fase 3 (CR-09A/B)
55. Migration additive menambah `*_hash/*_encrypted/*_last4` untuk `families.no_kk` dan `family_members.nik`; plaintext lama tidak dihapus.
56. `srt:backfill-identity-hashes` mengisi kolom hash/encrypted/last4 untuk data existing (idempotent).
57. Login KK+NIK, register gabung KK, verifikasi (submit/approve/pending-check), dan perubahan-data lookup berhasil via hash (fallback plaintext transisi).
58. Tampilan UI/PDF/export sensitif menampilkan No.KK/NIK termask; payload verifikasi menampilkan NIK termask.
59. Pencarian admin berbasis No.KK memakai exact match hash saat input 16 digit.
60. CR-09C (drop plaintext) belum dilakukan sebelum verifikasi data dan approval eksplisit.
# 11 — Kriteria Penerimaan (Fase 1 & 2)

1. Warga register (KK) -> auto-login -> dialihkan `/verifikasi`; fitur lain terkunci.
2. Register ditolak bila `no_kk` sudah terdaftar.
3. Verifikasi: akun dewasa (umur >=17) OR `relationship in {kepala_keluarga, istri}` dapat submit -> `pending`.
4. Akun umur <17 dan `relationship=anak` -> `422` (tidak memenuhi syarat).
5. Pengurus approve verifikasi -> `family_members` dibuat, `users.member_id` terisi, akun `approved`.
6. Approve verifikasi dengan NIK bentrok KK lain -> `422`.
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

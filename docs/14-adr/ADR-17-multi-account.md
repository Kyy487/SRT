# ADR-17 - Multi-Akun per KK (Satu Akun per Anggota)

- Status: Accepted
- Tanggal: 2026-12-10
- CR: CR-06 (Fase 3)
- Supersedes: ADR-10 (bagian 1 akun/KK)

## Konteks
Fase 1 membatasi satu KK hanya boleh memiliki satu akun. Kebutuhan nyata menunjukkan
beberapa anggota dalam satu KK perlu masuk dengan akun masing-masing, tanpa berbagi
kredensial. Skema `users.family_id` sudah non-unik dan `users.member_id` sudah UNIQUE,
sehingga pembatasan lama hanya berada di validasi registrasi/verifikasi.

## Keputusan
- Satu KK boleh memiliki banyak akun; satu NIK/anggota maksimal satu akun.
- Registrasi memakai `Family::firstOrCreate` berdasarkan `no_kk`:
  - `no_kk` baru -> buat `families` + user `unverified`;
  - `no_kk` existing -> user bergabung tanpa membuat atau mengubah data KK.
- Data KK (`head_of_family_name`, `address_block`, `occupancy_status`) wajib hanya
  saat membuat KK baru; data KK existing tidak ditimpa.
- `family_members` tetap dibuat saat approve verifikasi. Bila NIK sudah tercatat pada
  KK yang sama dan belum memiliki akun, baris anggota tersebut ditautkan.
- Approve berjalan dalam satu transaksi dan mengunci `families` lebih dulu
  (`lockForUpdate`), lalu memeriksa NIK lintas KK, akun ganda per anggota, dan
  kepala keluarga ganda.
- Submit verifikasi mengunci `users` dan menolak NIK yang masih `pending`.
- Semua akun satu KK berbagi akses fitur family-scoped; audit tetap mencatat aktor
  melalui `requested_by`, `reported_by`, dan `user_id`.
- Tanpa tabel/kolom baru dan tanpa migrasi. `users.member_id` UNIQUE serta
  `family_members.nik` UNIQUE menjadi pengaman akhir.

## Konsekuensi
- Registrasi akun kedua pada KK yang sama tidak lagi ditolak dan tidak mengubah data KK.
- Login Mode B (`no_kk` + NIK + password) memilih akun berdasarkan `member_id`.
- Admin kependudukan perlu menampilkan jumlah akun per KK agar terlihat jelas.
- Race condition dua approve untuk NIK/anggota yang sama ditolak oleh transaksi,
  pengecekan ulang, dan unique constraint.
- Tidak ada endpoint cek KK publik; auto-detect dilakukan server-side saat register.

## Alternatif yang Ditolak
- Tombol eksplisit "gabung KK": menambah langkah dan tidak diperlukan karena `no_kk`
  sudah cukup untuk menentukan KK.
- Migrasi tabel akun-KK terpisah: tidak perlu untuk relasi 1 user -> 1 anggota.
- Multi-akun dengan NIK yang sama: ditolak karena satu NIK mewakili satu anggota.

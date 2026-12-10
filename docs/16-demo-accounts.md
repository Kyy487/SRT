# 16 - Akun Demo

Dokumen ini merinci akun yang dibuat oleh `Database\Seeders\DatabaseSeeder`.
Jalankan `php artisan migrate:fresh --seed` untuk membuat ulang seluruh data demo.

## Kredensial

Semua akun demo memakai password: `password`.

| Peran | Nama | Email | No. KK / NIK | Blok | Catatan |
|---|---|---|---|---|---|
| Pengurus (Ketua RT) | Budi Santoso | `ketua@srt.test` | `3273010101010001` | Blok A No. 1 | Akses penuh `/admin/*` |
| Pengurus (Sekretaris) | Siti Aminah | `sekretaris@srt.test` | `3273010101010002` | Blok A No. 2 | Akses penuh `/admin/*` |
| Warga | Agus Pratama | `warga1@srt.test` | `3273010101010010` | Blok B No. 3 | KK dengan tagihan iuran sebagian |
| Warga | Dewi Lestari | `warga2@srt.test` | `3273010101010011` | Blok B No. 4 | KK dengan bukti iuran pending |
| Warga | Rudi Hartono | `warga3@srt.test` | `3273010101010012` | Blok C No. 5 | KK dengan pembayaran iuran ditolak |
| Warga | Nina Marlina | `warga4@srt.test` | `3273010101010013` | Blok C No. 6 | KK dengan tagihan lampau lunas |
| Warga | Joko Widodo | `warga5@srt.test` | `3273010101010014` | Blok D No. 7 | Status hunian kos, penerima bansos |
| Belum verifikasi | Calon Warga | `pending@srt.test` | - | - | Hanya dapat login via email, diarahkan ke `/verifikasi` |

Catatan: akun `pending@srt.test` tidak memiliki `member_id`, sehingga tidak dapat memakai login No. KK + NIK dan belum bisa mengakses fitur warga sampai diverifikasi pengurus.

## Mode Login

1. **Email + Password** - berlaku untuk semua akun, termasuk yang belum terverifikasi.
2. **No. KK + NIK + Password** - hanya untuk akun `approved` yang sudah tertaut ke anggota keluarga.

## Mencoba Multi-Akun

- Registrasi akun baru memakai No. KK salah satu KK demo (mis. `3273010101010010`)
  dengan email/NIK berbeda; akun otomatis bergabung ke KK tersebut.
- Setelah pengurus menyetujui verifikasi, akun baru dapat memakai login
  No. KK + NIK masing-masing dan melihat data KK yang sama.
- Data KK existing tidak berubah saat akun baru bergabung.

## Data Demo Lain

- Tagihan iuran bulanan `sampah` dan `kas` untuk seluruh KK, plus satu tagihan `sampah` bulan sebelumnya per KK.
- Contoh pembayaran iuran: terverifikasi sebagian, pending, ditolak, dan lunas.
- Pengaduan contoh pada status `baru`, `diproses`, `selesai`, dan `ditolak`.
- Laporan tamu contoh: satu tamu hari ini, satu jadwal besok, dan satu dibatalkan.
- Pengajuan surat selesai (nomor + QR) dan surat menunggu verifikasi.
- Pengajuan perubahan data kelahiran yang masih pending.
- Agenda kegiatan, pengumuman, dan log aktivitas contoh.

## Peringatan

Data dan kredensial ini hanya untuk pengembangan/demo lokal. Ganti password dan hapus data demo sebelum deploy produksi.

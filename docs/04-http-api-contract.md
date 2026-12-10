# 04 — Kontrak HTTP/API

Monolith server-side: "API" = kontrak HTTP internal + 1 endpoint JSON publik.

## Konvensi
- Auth: sesi cookie `web` (CSRF aktif). JSON tanpa sesi -> `401`.
- Content-Type: form (`multipart`/`urlencoded`); JSON untuk `/api/*`.
- Sukses HTML: `302` + flash. Validasi: `302` back + `errors` (HTML) atau `422` (JSON).
- Tanggal `Y-m-d` / `Y-m-d H:i:s` (WIB). ID integer. Paginasi 15/halaman.
- Status: `200 302 401 403 404 409 419 422 500`.
- Error envelope (JSON): `{ "message": "...", "errors": { "field": ["..."] } }`

## Login (Opsi 1 — dua mode)
| Mode | Kredensial | Berlaku |
|---|---|---|
| A | `email` + `password` | semua status (termasuk unverified) |
| B | `no_kk` + `nik` + `password` | hanya bila `member_id` ada (approved) |

Mode B resolve (CR-09B): lookup `families.no_kk_hash` -> `family_members.nik_hash` -> `users.member_id` (fallback plaintext sementara untuk transisi).

## Endpoint Publik & Auth
| Method | Path | Body | Sukses | Error |
|---|---|---|---|---|
| POST | `/register` | no_kk, head_of_family_name*, address_block*, occupancy_status*, name, email, phone_whatsapp, password, password_confirmation | 302 -> `/verifikasi` (unverified) | 422 (validasi) |
| POST | `/login` | mode, email/no_kk, nik?, password, remember? | 302 -> `/verifikasi`/`/dashboard` | 422 |
| POST | `/logout` | – | 302 -> `/login` | – |
| GET | `/api/v1/verify/{token}` | – | 200 JSON | 404 |
| GET | `/verify/{token}` | – | 200 HTML | – |

`*` Data KK wajib hanya jika `no_kk` belum terdaftar. Jika sudah ada, akun bergabung
ke KK tersebut dan data KK existing tidak diubah.

`GET /api/v1/verify/{token}` 200:
```json
{ "valid": true, "letter_number": "014/RT01-RW10/XII/2026",
  "letter_type": "domisili", "letter_type_label": "Surat Keterangan Domisili",
  "subject_name": "B*** S****", "issued_at": "2026-12-09",
  "signer": { "name": "Budi", "jabatan": "ketua_rt" } }
```
404: `{ "valid": false, "message": "Surat tidak ditemukan." }` (tanpa NIK/lampiran).

## Verifikasi Akun
| Method | Path | Body | Sukses | Error |
|---|---|---|---|---|
| GET | `/verifikasi` | – | HTML status/form | – |
| POST | `/verifikasi` | ktp_nik, ktp_gender, ktp_birth_date, ktp_relationship, kk_photo, ktp_photo | 302 -> pending | 422 (syarat/NIK pending) |
| GET | `/admin/verifikasi` | – | HTML list prioritas (filter change_type=verifikasi) | – |
| GET | `/admin/verifikasi/{request}` | – | HTML review | 404 |
| POST | `/admin/verifikasi/{request}/approve` | – | 302 (member dibuat/ditautkan, akun approved) | 422 (NIK/akun/kepala keluarga/state) |
| POST | `/admin/verifikasi/{request}/reject` | admin_notes | 302 | 422 |

## Warga (auth, verified)
| Method | Path | Body/Query | Sukses | Error |
|---|---|---|---|---|
| GET | `/dashboard` | – | HTML | – |
| GET | `/keluarga` | – | HTML KK + anggota + kategori usia | – |
| GET | `/keluarga/perubahan` | – | HTML riwayat | – |
| POST | `/keluarga/perubahan` | change_type, payload[description], supporting_doc | 302 | 422 |
| GET | `/surat` | – | HTML list + status | – |
| POST | `/surat` | letter_type, family_member_id?, purpose_description, attachment | 302 -> `/surat/{id}` | 422 |
| GET | `/surat/{letter}` | – | HTML detail + timeline | 403/404 |
| GET | `/surat/{letter}/pdf` | – | `application/pdf` | 403/404 |
| GET | `/kalender` | – | HTML agenda | – |
| GET | `/pengumuman` | – | HTML pengumuman | – |

## Pengurus (auth, verified, role:pengurus)
| Method | Path | Body/Query | Sukses | Error |
|---|---|---|---|---|
| GET | `/admin/dashboard` | – | HTML metrik ringkas | – |
| GET | `/admin/analitik` | period? (`month|quarter|year`) | HTML agregat + filter periode | 403 (bukan pengurus) |
| GET | `/admin/kependudukan` | q, occupancy, category(balita/lansia/bansos) | HTML tabel | – |
| GET | `/admin/kependudukan/export` | filter sama | `text/csv` | – |
| GET | `/admin/perubahan` | – | HTML list (non-verifikasi) | – |
| POST | `/admin/perubahan/{request}/approve` | – | 302 (apply) | 422 |
| POST | `/admin/perubahan/{request}/reject` | admin_notes | 302 | 422 |
| GET | `/admin/surat` | status? | HTML list | – |
| GET | `/admin/surat/{letter}` | – | HTML review | 404 |
| POST | `/admin/surat/{letter}/process` | – | 302 | 422 |
| POST | `/admin/surat/{letter}/approve` | – | 302 (nomor+qr+pdf) | 422 |
| POST | `/admin/surat/{letter}/reject` | rejection_reason | 302 | 422 |
| resource | `/admin/kalender` | title, category, description?, location, start_time, end_time | 302 | 422 |
| resource | `/admin/pengumuman` | title, content, priority, published_at? | 302 | 422 |

## Transisi perilaku
- Approve surat pada status `selesai`/`ditolak` -> `422` "Surat tidak dapat diproses lagi."
- Approve verifikasi bila NIK dipakai KK lain -> `422` "NIK sudah terdaftar pada KK lain."
- `process` hanya dari `menunggu_verifikasi`/`diproses`.

## Warga - Pengaduan & Iuran (auth, verified)
- `GET /pengaduan`, `GET /pengaduan/create`, `POST /pengaduan` (throttle 20/menit).
- `GET /pengaduan/{pengaduan}`, `GET /pengaduan/{pengaduan}/foto`.
- `GET /iuran`, `GET /iuran/{tagihan}`, `POST /iuran/{tagihan}/bayar` (throttle 20/menit).
- `GET /iuran/pembayaran/{pembayaran}/bukti`.
- `GET /tamu`, `GET /tamu/create`, `POST /tamu` (throttle 20/menit), `GET /tamu/{tamu}`,
  `POST /tamu/{tamu}/batal` (wajib `note`).

## Pengurus - Pengaduan, Iuran & Aktivitas (auth, verified, role:pengurus)
- `GET /admin/pengaduan`, `GET /admin/pengaduan/{pengaduan}`,
  `POST /admin/pengaduan/{pengaduan}/status`, `GET /admin/pengaduan/{pengaduan}/foto`.
- `GET /admin/iuran`, `GET /admin/iuran/generate`, `POST /admin/iuran/generate`.
- `GET /admin/iuran/export` (CSV), `GET /admin/iuran/{tagihan}`.
- `POST /admin/iuran/pembayaran/{pembayaran}/verify`,
  `POST /admin/iuran/pembayaran/{pembayaran}/reject`,
  `GET /admin/iuran/pembayaran/{pembayaran}/bukti`.
- `GET /admin/aktivitas` (filter `action`, `q`).
- `GET /admin/tamu` (filter `status`, `date`, `q`), `GET /admin/tamu/export` (CSV filter sama),
  `GET /admin/tamu/{tamu}`, `POST /admin/tamu/{tamu}/status` (`selesai|dibatalkan`; alasan
  wajib saat `dibatalkan`).

## Perilaku
- Validasi gagal -> redirect back + errors; pelanggaran policy -> 403.
- Aksi verifikasi/tolak/ubah status -> redirect back dengan flash `status`.
- Bukti/foto tidak ada di disk -> 404.
- Laporan tamu: status final tidak dapat diubah; pembatalan tanpa `note` -> 422.

# 06 — Auth, RBAC & Verifikasi

## Registrasi
Atomik: `families` + `users` (role=warga, verification_status=unverified, member_id=null).
Tidak membuat `family_members`. Bila `no_kk` sudah ada -> tolak ("KK sudah memiliki akun").
Auto-login setelah register, redirect `/verifikasi`.

## Login (Opsi 1 — dua mode)
- Mode A: `email` + `password` (semua status).
- Mode B: `no_kk` + `nik` + `password` (bila `member_id` ada).
- Rate limit 5/menit per email+IP.
- `is_active=0` -> tolak login.
- Redirect: `approved` -> `/dashboard`, selain itu -> `/verifikasi`.

## Gate `verified` (`EnsureVerified`)
Semua rute aplikasi (`/dashboard`, `/keluarga`, `/surat`, `/kalender`, `/pengumuman`, `/admin/*`)
hanya untuk `verification_status = approved`. Rute `/verifikasi` + logout + publik `/verify/*` dikecualikan.

| Status | Akses |
|---|---|
| unverified | `/verifikasi` (form) |
| pending | `/verifikasi` (menunggu) |
| rejected | `/verifikasi` (resubmit + alasan) |
| approved | penuh sesuai role |

## Verifikasi (alur)
```
submit -> data_update_requests(change_type=verifikasi, payload=identitas+foto, status=pending)
approve -> DB::transaction:
  1. eligibility (payload.birth_date & relationship)
  2. NIK unik lintas KK (family_members)
  3. buat family_members(nik, full_name=users.name, gender, birth_date, relationship)
  4. users.member_id = member.id; verification_status=approved; verified_by/at
  5. request.status=approved; verified_by
reject -> verification_status=rejected; request rejected + admin_notes
```

`payload`:
```json
{ "nik": "3273...", "gender": "L", "birth_date": "1995-04-12",
  "relationship": "kepala_keluarga",
  "kk_photo_path": "verifications/12/kk.jpg",
  "ktp_photo_path": "verifications/12/ktp.jpg" }
```

## RBAC (2 peran)
| Modul | warga | pengurus |
|---|---|---|
| KK digital | lihat sendiri | lihat semua (admin) |
| Perubahan data | ajukan | review/approve/reject |
| Surat | ajukan, lacak, unduh | review, terbitkan |
| Kalender/Pengumuman | lihat | CRUD |
| Verifikasi akun | submit | review/approve/reject |
| Kependudukan + export | – | ya |
| Lapor tamu | lapor, lihat KK sendiri, batalkan saat masih `dilaporkan` | lihat semua, ubah status, export CSV |
| Dashboard analitik | – | ya (filter periode, agregat read-only) |

`jabatan` (`ketua_rt`/`sekretaris`) hanya untuk penandatangan PDF (ketua fallback sekretaris).

## Policy
| Policy | Method | Aturan |
|---|---|---|
| LetterPolicy::view | show/pdf | pemilik ATAU role=pengurus |
| LetterPolicy::manage | process/approve/reject | role=pengurus |
| DataUpdateRequestPolicy::manage | approve/reject | role=pengurus |
| FamilyPolicy::viewOwn | keluarga.show | user.family_id = family.id |

## Policy Fase 2
- `ComplaintPolicy`: `view` = pengurus atau KK pemilik; `manage` = pengurus.
- `DuesBillPolicy`: `view` = pengurus atau KK pemilik; `pay` = warga pemilik KK
  dan tagihan belum lunas; `manage` = pengurus.
- `DuesPaymentPolicy`: `view` = pengurus atau KK pemilik tagihan; `verify` = pengurus.
- `GuestReportPolicy`: `view` = pengurus atau KK pemilik; `manage` = pengurus;
  `cancel` = KK pemilik dan status masih `dilaporkan`.
- Route `role:pengurus` tetap menjadi lapis pertama; controller memanggil `Gate::authorize`
  untuk pertahanan berlapis.
- `AnalyticsController` memakai route `role:pengurus` + `abort_unless(isPengurus(), 403)`;
  tidak ada policy khusus karena hanya membaca agregat.

## Middleware & Hardening
- `SecurityHeaders` ditambahkan ke grup `web`: `X-Content-Type-Options`, `X-Frame-Options`,
  `Referrer-Policy`, `Permissions-Policy`; HSTS hanya pada request HTTPS.
- Produksi memaksa skema URL HTTPS melalui `AppServiceProvider`.
- Form pengaduan dan pembayaran dibatasi `throttle:20,1`.

# 05 — Kontrak Validasi

Semua pesan berbahasa Indonesia. File divalidasi mime + ukuran.

## Register (`RegisterRequest`)
| Field | Aturan |
|---|---|
| no_kk | required, digits:16 (tanpa unique; deteksi KK existing via `no_kk_hash`, fallback plaintext transisi) |
| head_of_family_name | required_if KK baru, string, max:150 |
| address_block | required_if KK baru, string, max:100 |
| occupancy_status | required_if KK baru, in:tetap,kontrak,kos |
| name | required, string, max:150 |
| email | required, email, max:150, unique:users,email |
| phone_whatsapp | required, regex:/^628[0-9]{8,13}$/, unique:users,phone_whatsapp |
| password | required, confirmed, min:8 |

Register memakai `Family::firstOrCreate` berdasarkan `no_kk`; KK existing tidak diubah.
User baru dibuat role=warga, verification_status=unverified, member_id=null. Auto-login.

## Login (`LoginRequest`)
| Field | Aturan |
|---|---|
| mode | required, in:email,kk |
| email | required_if:mode,email, email |
| no_kk | required_if:mode,kk, digits:16 |
| nik | required_if:mode,kk, digits:16 |
| password | required, string |
| remember | nullable, boolean |

## Verifikasi (`SubmitVerificationRequest`)
| Field | Aturan |
|---|---|
| ktp_nik | required, digits:16 (disimpan juga sebagai `nik_hash`/`nik_last4` di payload) |
| ktp_gender | required, in:L,P |
| ktp_birth_date | required, date, before:today |
| ktp_relationship | required, in:kepala_keluarga,istri,anak,famili_lain |
| kk_photo | required, image, mimes:jpg,jpeg,png, max:5120 |
| ktp_photo | required, image, mimes:jpg,jpeg,png, max:5120 |

Aturan bisnis: `EligibilityService::isEligible(birth_date, relationship)`; gagal -> 422
"Belum memenuhi syarat verifikasi (harus >=17 tahun atau sudah menikah)."

Submit: tolak bila user sudah `pending`/`approved` atau ada pengajuan `pending` lain
dengan NIK yang sama.

Approve: tolak bila NIK sudah menjadi anggota di KK lain, anggota tersebut sudah punya
akun, atau sudah ada kepala keluarga lain di KK yang sama.

Tolak verifikasi: `admin_notes` required, max:1000.

## Pengajuan Perubahan Data (`StoreDataUpdateRequest`)
| Field | Aturan |
|---|---|
| change_type | required, in:kelahiran,kematian,pindah,ubah_data |
| payload.description | required, string, max:2000 |
| supporting_doc | required, file, mimes:jpg,jpeg,png,pdf, max:5120 |

(Nilai `verifikasi` TIDAK boleh dipilih via form ini.)

## Pengajuan Surat (`StoreLetterRequest`)
| Field | Aturan |
|---|---|
| letter_type | required, in:domisili,ktp_kk,skck,usaha,kematian |
| family_member_id | nullable, exists:family_members,id, milik family user |
| purpose_description | required, string, max:1000 |
| attachment | required, file, mimes:jpg,jpeg,png,pdf, max:5120 |

Tolak surat: `rejection_reason` required, max:1000.

## Agenda (`EventRequest`)
| Field | Aturan |
|---|---|
| title | required, max:150 |
| category | required, in:kerja_bakti,rapat,sampah,posyandu,bansos |
| description | nullable, max:2000 |
| location | required, max:150 |
| start_time | required, date |
| end_time | required, date, after:start_time |

## Pengumuman (`AnnouncementRequest`)
| Field | Aturan |
|---|---|
| title | required, max:150 |
| content | required, string |
| priority | required, in:normal,penting,darurat |
| published_at | nullable, date |

## Pengaduan (`StoreComplaintRequest`)
- `category`: required, `Rule::enum(ComplaintCategory)`; `title`: required string max 150;
  `description`: required string max 2000.
- `photo`: nullable image mimes jpg/jpeg/png max 5120 KB.
- `latitude`: nullable numeric -90..90; `longitude`: nullable numeric -180..180;
  keduanya harus diisi berpasangan (validator after).
- `location_text`: nullable string max 150.

## Ubah Status Pengaduan (`UpdateComplaintStatusRequest`)
- `status`: required in `diproses|selesai|ditolak`; transisi tetap dicek service.
- `note`: nullable string max 1000, wajib bila `status=ditolak`.

## Lapor Tamu (`StoreGuestReportRequest`)
- `guest_name`: required string max 150; `guest_phone`: required regex `/^628[0-9]{8,13}$/`.
- `guest_count`: required integer 1..20; `guest_address`: required string max 255;
  `purpose`: required string max 150.
- `visit_at`: required date, tidak boleh sebelum hari ini; `leave_at`: nullable date,
  harus setelah `visit_at`.
- `vehicle_plate`: nullable string max 15; `notes`: nullable string max 1000.

## Batal/Ubah Status Tamu
- Warga `CancelGuestReportRequest`: `note` required string max 1000.
- Pengurus `UpdateGuestReportStatusRequest`: `status` required in `selesai|dibatalkan`;
  `note` nullable max 1000, wajib bila `status=dibatalkan`; transisi tetap dicek service.

## Generate Iuran (`GenerateDuesRequest`)
- `type`: required enum; `frequency`: required enum; `period_start`: required date.
- `amount`: nullable integer 1..100000000 (kosong = nominal default).
- `due_date`: nullable date >= `period_start` (kosong = akhir periode).


## Bayar Iuran (`StoreDuesPaymentRequest`)
- `paid_amount`: required integer min 1; batas atas sisa tagihan dicek service (lock).
- `paid_at`: required date <= hari ini.
- `proof`: required file mimes jpg/jpeg/png/pdf max 5120 KB.
- Satu `pending` per tagihan; tagihan lunas tidak dapat dibayar (policy + service).

## Kompresi Upload Foto (CR-08B)
- Input gambar pada form verifikasi/pengaduan/iuran/surat/perubahan data dapat
  dikompresi di browser sebelum submit (maks 1600px, JPEG 0.82, target ~1,5 MB).
- PDF tidak dikompresi. Jika kompresi gagal atau browser tidak mendukung, file asli dipakai.
- Validasi server-side tetap wajib dan final (`mimes`, `max:5120`).

## Filter Analitik (CR-05)
- `period`: opsional, nilai yang diterima `month|quarter|year`.
- Nilai kosong/tidak dikenal fallback ke `month` (tanpa error).
- Rentang: `month` = awal-akhir bulan berjalan, `quarter` = 3 bulan termasuk bulan berjalan,
  `year` = awal-akhir tahun berjalan.
- Tidak ada mutasi data; hanya agregasi baca.

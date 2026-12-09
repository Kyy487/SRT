# 08 — Surat, PDF & QR

## Nomor Surat
Format `{seq:03}/RT{RT}-RW{RW}/{bulanRomawi}/{YYYY}` contoh `014/RT01-RW10/XII/2026`.
- Counter per `year` di `letter_sequences`.
- dibungkus `DB::transaction` + `lockForUpdate` (aman dari race).
- reset tiap tahun.

## Konten PDF (barryvdh/laravel-dompdf)
- Kop: "PENGURUS RT {RT} / RW {RW}", kelurahan/kecamatan/kota.
- Judul: label jenis surat.
- Nomor surat + tanggal terbit.
- Data subjek: nama, NIK tersamar (`****1234`), alamat blok.
- Isi: `purpose_description`.
- Penandatangan: nama + jabatan (`ketua_rt`, fallback `sekretaris`).
- QR code + teks "Scan untuk verifikasi keabsahan".

## QR
- Isi: `route('verify.letter', $letter->qr_token)`.
- `qr_token = Str::random(40)`, UNIQUE. Dibuat saat approve.
- Generate PNG data URI (`simplesoftwareio/simple-qrcode`) untuk disematkan ke PDF.

## Halaman publik `/verify/{token}`
- Valid (status=selesai): nomor, jenis, nama tersamar, tanggal terbit, penandatangan, badge VALID.
- Tidak ditemukan / ditolak: badge TIDAK VALID.
- Tidak pernah menampilkan NIK penuh atau lampiran.
- `GET /api/v1/verify/{token}` mengembalikan JSON setara.

## Aturan approve
- Hanya dari `menunggu_verifikasi`/`diproses`.
- Set: `letter_number`, `qr_token`, `generated_pdf_path`, `status=selesai`, `approved_by`, `approved_at`.
- PDF dibuat sekali; regenerate hanya bila belum ada.

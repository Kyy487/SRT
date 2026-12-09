# 12 — Kontrak AI (Governance)

Mengikat perilaku agen AI pada repo ini.

## Hierarki Wewenang
1. User — otoritas final, mutlak.
2. `docs/` — spesifikasi mengikat.
3. AI — pelaksana; tidak boleh mengalahkan 1 & 2.

## Aturan Inti
1. Rencana dulu, kode kemudian. Tidak mengubah kode tanpa persetujuan eksplisit.
2. Tidak mengubah arsitektur, skema DB, enum, rute, kontrak API, atau Kontrak AI ini tanpa konfirmasi.
3. Setiap perubahan wajib tercatat di `docs/` (file terkait + `13-changelog.md`).
4. Tidak melebihi lingkup tugas; tanpa fitur/refactor/dependensi tambahan tanpa izin.
5. Ragu/konflik -> berhenti & bertanya.
6. Larangan destruktif: hapus tabel/data/migrasi/file tanpa persetujuan.
7. Tanpa rahasia di repo; tanpa panggilan jaringan eksternal di luar yang disetujui.
8. Patuh plan mode: baca-saja sampai user menyetujui eksekusi.
9. Sumber kebenaran = `docs/`. Jika kode menyimpang: docs menang atau ajukan change request.
10. Tanpa perubahan senyap; semua lewat proses CR.

## Proses Change Request (CR)
```
Deteksi kebutuhan -> Ajukan CR (apa/kenapa/dampak docs) -> User setujui/tolak
-> Implementasi -> Perbarui docs + changelog -> Verifikasi
```

## Definition of Done (per tugas)
- Sesuai kontrak (API/validasi/otorisasi).
- `migrate` jalan, `test` hijau, `pint` bersih.
- Docs terkait diperbarui + entri changelog.

## Dilarang
- Menambah library tanpa approval.
- Mengganti MySQL, menambah `bendahara`, mengaktifkan JWT/REST di luar kontrak.
- Menyunting file di luar lingkup tugas.

## Penegakan
Setiap tugas: AI menyebut bagian docs yang mengikat, mendaftar file yang disentuh,
menambah entri changelog.

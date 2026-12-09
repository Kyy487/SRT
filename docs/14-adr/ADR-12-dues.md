# ADR-12: Iuran Manual dengan Verifikasi & Pembayaran Sebagian

- Status: Accepted (CR-02)
- Date: 2026-12-09

## Context
RT perlu pelacakan iuran sampah/kas tanpa payment gateway dan tanpa double-counting.

## Decision
- `dues_bills` per KK/periode/jenis/frekuensi; generate massal, skip duplikat, deteksi overlap.
- Periode normalisasi: mingguan Senin-Minggu, bulanan tanggal 1-akhir bulan.
- Pembayaran manual melalui bukti upload (`dues_payments`) dengan status `pending|verified|rejected`.
- Hanya satu `pending` per tagihan; nominal `1..sisa`; overpay ditolak.
- `pending`/`rejected` tidak memengaruhi tunggakan; `verified` menambah `paid_amount` dan recalc status.

## Consequences
- Aman terhadap pembayaran parsial dan koreksi penolakan; butuh verifikasi pengurus.
- Belum ada gateway, reminder otomatis, atau denda; ekspor CSV disediakan untuk rekap.

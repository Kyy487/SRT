# ADR-14: Blade + Alpine.js Tanpa Livewire

- Status: Accepted (CR-03)
- Date: 2026-12-09

## Context
ADR-06 memilih Livewire selektif, tetapi implementasi Fase 1 dan Fase 2 tidak
menambahkan dependensi Livewire. Semua halaman memakai Blade server-side dengan
interaksi ringan Alpine.js yang sudah tersedia melalui Vite.

## Decision
- UI tetap Blade + Tailwind + Alpine.js.
- Tidak menambahkan Livewire atau framework SPA.
- Form dan filter dinamis diselesaikan dengan request server-side dan Alpine.js.
- ADR-06 dinyatakan superseded.

## Consequences
- Stack lebih kecil dan tidak ada state UI ganda di server.
- Interaksi yang sangat dinamis memerlukan JavaScript/Alpine khusus bila dibutuhkan.

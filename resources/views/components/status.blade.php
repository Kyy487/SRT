@props(['status'])
@php
    $value = $status instanceof \BackedEnum ? $status->value : (string) $status;
    $label = is_object($status) && method_exists($status, 'label')
        ? $status->label()
        : ucfirst(str_replace('_', ' ', $value));
    $classes = match ($value) {
        'approved', 'selesai', 'lunas', 'verified' => 'bg-emerald-100 text-emerald-800 ring-emerald-200',
        'diproses', 'sebagian' => 'bg-sky-100 text-sky-800 ring-sky-200',
        'pending', 'menunggu_verifikasi' => 'bg-amber-100 text-amber-800 ring-amber-200',
        'rejected', 'ditolak', 'belum_bayar', 'dibatalkan' => 'bg-red-100 text-red-800 ring-red-200',
        'baru', 'dilaporkan' => 'bg-indigo-100 text-indigo-800 ring-indigo-200',
        default => 'bg-slate-100 text-slate-700 ring-slate-200',
    };
@endphp
<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {$classes}"]) }}>
    {{ $label }}
</span>

@props(['status'])
@php
    $value = $status instanceof \BackedEnum ? $status->value : (string) $status;
    $label = is_object($status) && method_exists($status, 'label')
        ? $status->label()
        : ucfirst(str_replace('_', ' ', $value));
    $classes = match ($value) {
        'approved', 'selesai', 'lunas', 'verified' => 'bg-emerald-100 text-emerald-700',
        'diproses', 'sebagian' => 'bg-sky-100 text-sky-700',
        'pending', 'menunggu_verifikasi' => 'bg-amber-100 text-amber-700',
        'rejected', 'ditolak', 'belum_bayar', 'dibatalkan' => 'bg-red-100 text-red-700',
        'baru', 'dilaporkan' => 'bg-indigo-100 text-indigo-700',
        default => 'bg-slate-100 text-slate-600',
    };
@endphp
<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {$classes}"]) }}>
    {{ $label }}
</span>

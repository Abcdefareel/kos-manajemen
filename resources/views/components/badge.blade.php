@props(['status', 'label' => null])

@php
    $style = match ($status) {
        'terisi' => 'bg-magenta-soft/30 text-primary-dark [&>span]:bg-magenta-soft',
        'dipesan', 'aktif' => 'bg-success-soft text-ink [&>span]:bg-success',
        'kosong', 'tersedia' => 'bg-red-100 text-red-700 [&>span]:bg-red-600',
        'info' => 'bg-periwinkle text-indigo [&>span]:bg-indigo',
        'terlambat', 'dibatalkan', 'gagal' => 'bg-danger/15 text-primary-dark [&>span]:bg-danger',
        'tertunda' => 'bg-neutral text-muted [&>span]:bg-muted',
        'perbaikan' => 'bg-surface-alt text-muted [&>span]:bg-muted',
        default => 'bg-neutral text-ink [&>span]:bg-muted',
    };
@endphp

<span {{ $attributes->class(['inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-xs font-bold', $style]) }}>
    <span class="size-1.5 rounded-full"></span>
    {{ $label ?? ucfirst($status) }}
</span>

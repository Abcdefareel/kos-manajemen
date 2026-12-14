@props(['title', 'subtitle' => null, 'badge' => null, 'icon' => null, 'initials' => null])

<article {{ $attributes->class(['flex h-full flex-col rounded-2xl border border-neutral/70 bg-surface p-5 shadow-soft transition hover:border-primary/25 hover:shadow-[0_18px_42px_rgb(22_78_67/11%)]']) }}>
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <h3 class="truncate text-[15px] font-bold tracking-tight text-ink">{{ $title }}</h3>
            @if ($subtitle)
                <p class="mt-0.5 truncate text-xs font-medium text-muted">{{ $subtitle }}</p>
            @endif
        </div>
        @if ($badge)
            <x-badge :status="$badge" class="shrink-0" />
        @endif
    </div>

    @if (isset($details))
        <div class="mt-4 flex-1">{{ $details }}</div>
    @endif

    @if (isset($actions))
        <div class="mt-4 flex items-center justify-between gap-2 border-t border-neutral/60 pt-4">{{ $actions }}</div>
    @endif
</article>

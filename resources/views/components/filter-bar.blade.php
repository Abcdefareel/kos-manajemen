@props(['title' => 'Filter'])

<section {{ $attributes->class(['rounded-2xl border border-neutral/70 bg-surface p-4 shadow-soft sm:p-5']) }}>
    <div class="mb-3.5 flex items-center gap-2 text-xs font-bold uppercase tracking-[0.14em] text-muted">
        <span class="flex size-7 items-center justify-center rounded-lg bg-periwinkle text-indigo">
            <svg viewBox="0 0 24 24" class="size-3.5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16l-6.5 7.5V19l-3 1v-7.5L4 5Z"/></svg>
        </span>
        <span>{{ $title }}</span>
    </div>
    {{ $slot }}
</section>

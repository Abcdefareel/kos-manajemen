@props(['title', 'subtitle' => null, 'cancelUrl'])

<div class="fixed inset-0 z-50 flex items-center justify-center bg-ink/45 p-4 backdrop-blur-xs">
    <a href="{{ $cancelUrl }}" tabindex="-1" aria-hidden="true" class="fixed inset-0"></a>
    <section role="dialog" aria-modal="true" aria-labelledby="modal-title" class="relative z-10 w-full max-w-2xl rounded-2xl border border-neutral/70 bg-surface p-5 shadow-[0_24px_64px_rgb(23_43_38/22%)] sm:p-6">
        <a href="{{ $cancelUrl }}" aria-label="Tutup formulir" class="absolute right-4 top-4 flex size-9 items-center justify-center rounded-lg bg-surface-alt text-muted transition hover:bg-periwinkle hover:text-primary-dark">
            <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="m6 6 12 12M18 6 6 18"/></svg>
        </a>
        <h1 id="modal-title" class="pr-11 text-xl font-extrabold tracking-tight text-primary-dark sm:text-2xl">{{ $title }}</h1>
        @if($subtitle)<p class="mt-1 text-xs leading-5 text-muted sm:text-sm">{{ $subtitle }}</p>@endif
        <div class="mt-4">{{ $slot }}</div>
    </section>
</div>

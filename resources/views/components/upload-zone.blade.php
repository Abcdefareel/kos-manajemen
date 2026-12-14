@props(['name', 'label', 'accept' => 'image/*', 'hint' => null])

<div>
    <label for="{{ $name }}" class="mb-1.5 block text-xs font-bold uppercase tracking-[0.12em] text-muted">{{ $label }}</label>
    <label for="{{ $name }}" class="flex cursor-pointer items-center gap-3 rounded-xl border border-dashed border-primary/40 bg-page/75 px-4 py-3 transition hover:border-primary hover:bg-periwinkle/50">
        <span class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-periwinkle text-primary-dark">
            <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8h3l1.5-2h7L17 8h3v11H4V8Z"/><circle cx="12" cy="13" r="3.5"/></svg>
        </span>
        <span class="min-w-0">
            <span class="block text-sm font-semibold text-ink">Pilih gambar untuk diunggah</span>
            @if($hint)<span class="block truncate text-xs text-muted">{{ $hint }}</span>@endif
        </span>
        <input id="{{ $name }}" name="{{ $name }}" type="file" accept="{{ $accept }}" class="sr-only">
    </label>
    @error($name)<p class="mt-1.5 text-xs font-semibold text-danger" role="alert">{{ $message }}</p>@enderror
</div>

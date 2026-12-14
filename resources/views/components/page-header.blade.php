@props(['title', 'subtitle' => null])

<h1 class="sr-only">{{ $title }}</h1>
@if (isset($actions))
    <div class="mb-5 flex flex-wrap items-center justify-end gap-3 border-b border-neutral/60 pb-4">{{ $actions }}</div>
@endif

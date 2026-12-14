@props([
    'variant' => 'primary',
    'href' => null,
    'type' => 'button',
    'ariaLabel' => null,
])

@php
    $base = 'inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold tracking-tight transition duration-150 hover:-translate-y-px active:translate-y-0 active:scale-[0.98] focus:ring-4 focus:ring-pink/50 disabled:cursor-not-allowed disabled:opacity-50 disabled:hover:translate-y-0';
    $variants = [
        'primary' => 'border border-primary-dark/20 bg-gradient-to-b from-[#2A6854] to-[#1F5443] text-white shadow-[0_6px_16px_rgb(22_78_67/24%)] hover:from-[#245C4A] hover:to-[#164E43]',
        'yellow' => 'border border-[#D99A1E]/40 bg-gradient-to-b from-[#FAD06C] to-[#F2B134] text-[#172B26] shadow-[0_6px_18px_rgb(242_177_52/30%)] hover:from-[#F8C44D] hover:to-[#E8A322]',
        'secondary' => 'border border-neutral/80 bg-surface text-ink shadow-xs hover:bg-surface-alt',
        'outline' => 'border border-primary/25 bg-surface text-primary hover:border-primary/45 hover:bg-periwinkle/60',
        'icon' => 'size-9 rounded-lg border border-neutral/60 bg-surface-alt p-0 text-ink shadow-none hover:-translate-y-0 hover:border-primary/30 hover:bg-periwinkle hover:text-indigo [&_svg]:block [&_svg]:shrink-0',
        'danger' => 'border border-primary-dark/20 bg-gradient-to-b from-[#2A6854] to-[#1F5443] text-white shadow-[0_6px_16px_rgb(22_78_67/24%)] hover:from-[#245C4A] hover:to-[#164E43]',
        'text' => 'bg-transparent px-3 text-muted hover:-translate-y-0 hover:text-primary',
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class([$base, $variants[$variant] ?? $variants['primary']]) }} @if($ariaLabel) aria-label="{{ $ariaLabel }}" @endif>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->class([$base, $variants[$variant] ?? $variants['primary']]) }} @if($ariaLabel) aria-label="{{ $ariaLabel }}" @endif>
        {{ $slot }}
    </button>
@endif

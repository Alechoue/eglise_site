@props([
    'href' => null,
    'type' => 'button',
    'variant' => 'primary',
])

@php
    $variantClasses = match ($variant) {
        'primary' => 'bg-brand-800 text-white hover:bg-brand-900 focus-visible:outline-brand-700',
        'secondary' => 'border border-brand-200 bg-white text-brand-900 hover:bg-brand-50 focus-visible:outline-brand-700',
        'accent' => 'bg-accent-500 text-brand-900 hover:bg-accent-500/90 focus-visible:outline-brand-700',
        default => throw new InvalidArgumentException("Unknown button variant [{$variant}]."),
    };
@endphp

@if ($href !== null)
    <a
        href="{{ $href }}"
        {{ $attributes->class([
            'inline-flex min-h-11 items-center justify-center rounded-lg px-5 py-3 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2',
            $variantClasses,
        ]) }}
    >
        {{ $slot }}
    </a>
@else
    <button
        type="{{ $type }}"
        {{ $attributes->class([
            'inline-flex min-h-11 items-center justify-center rounded-lg px-5 py-3 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2',
            $variantClasses,
        ]) }}
    >
        {{ $slot }}
    </button>
@endif

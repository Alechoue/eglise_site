@props(['padding' => 'default'])

@php
    $paddingClass = match ($padding) {
        'default' => 'p-6',
        'none' => 'p-0',
        default => throw new InvalidArgumentException("Unknown card padding [{$padding}]."),
    };
@endphp

<article {{ $attributes->class(['rounded-2xl border border-slate-200 bg-white shadow-sm', $paddingClass]) }}>
    {{ $slot }}
</article>

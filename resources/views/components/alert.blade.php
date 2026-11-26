@props(['type' => 'info'])

@php
    [$appearance, $role] = match ($type) {
        'info' => ['border-brand-200 bg-brand-50 text-brand-900', 'status'],
        'success' => ['border-emerald-200 bg-emerald-50 text-emerald-900', 'status'],
        'warning' => ['border-amber-200 bg-amber-50 text-amber-950', 'status'],
        'error' => ['border-red-200 bg-red-50 text-red-900', 'alert'],
        default => throw new InvalidArgumentException("Unknown alert type [{$type}]."),
    };
@endphp

<div
    {{ $attributes->class([
        'rounded-lg border px-4 py-3 text-sm leading-relaxed',
        $appearance,
    ]) }}
    role="{{ $role }}"
>
    {{ $slot }}
</div>

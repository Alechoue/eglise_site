@props([
    'title',
    'eyebrow' => null,
    'description' => null,
    'centered' => false,
    'headingLevel' => 2,
])

<div {{ $attributes->class([
    'flex max-w-3xl flex-col gap-3',
    'items-center text-center' => $centered,
    'items-start text-left' => ! $centered,
]) }}>
    @if ($eyebrow)
        <p class="text-sm font-semibold uppercase tracking-widest text-brand-700">
            {{ $eyebrow }}
        </p>
    @endif

    @if ((int) $headingLevel === 1)
        <h1 class="text-3xl font-semibold tracking-tight text-brand-900 sm:text-4xl">
            {{ $title }}
        </h1>
    @else
        <h2 class="text-3xl font-semibold tracking-tight text-brand-900 sm:text-4xl">
            {{ $title }}
        </h2>
    @endif

    @if ($description)
        <p class="text-base leading-relaxed text-slate-600 sm:text-lg">
            {{ $description }}
        </p>
    @endif
</div>

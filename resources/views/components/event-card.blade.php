@props(['event'])

<x-card class="flex flex-col gap-4">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
        <h3 class="text-xl font-semibold text-brand-900">
            <a
                href="{{ route('events.show', $event) }}"
                class="rounded-sm hover:text-brand-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700"
            >
                {{ $event->title }}
            </a>
        </h3>
        <time class="shrink-0 text-sm font-medium text-slate-600" datetime="{{ $event->starts_at->toIso8601String() }}">
            {{ $event->starts_at->translatedFormat('l j F Y \à H\hi') }}
        </time>
    </div>

    @if ($event->description)
        <p class="leading-relaxed text-slate-600">{{ \Illuminate\Support\Str::limit($event->description, 180) }}</p>
    @endif

    @if ($event->location)
        <p class="text-sm text-slate-600">{{ $event->location }}</p>
    @endif
</x-card>

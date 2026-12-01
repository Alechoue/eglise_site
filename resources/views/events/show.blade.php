<x-layouts.app
    :title="$event->title"
    :description="Illuminate\Support\Str::limit($event->description ?: 'Informations pratiques sur cet événement de la communauté.', 160)"
>
    <article class="mx-auto flex max-w-3xl flex-col gap-6 px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
        <a
            href="{{ route('events.index') }}"
            class="w-fit rounded-sm font-medium text-brand-800 underline decoration-brand-300 underline-offset-4 hover:text-brand-900 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand-700"
        >
            Tous les événements
        </a>

        <h1 class="text-3xl font-semibold tracking-tight text-brand-900 sm:text-4xl">{{ $event->title }}</h1>

        <time class="text-slate-600" datetime="{{ $event->starts_at->toIso8601String() }}">
            {{ $event->starts_at->translatedFormat('l j F Y \à H\hi') }}
        </time>

        @if ($event->location)
            <p class="font-medium text-slate-700">{{ $event->location }}</p>
        @endif

        @if ($event->description)
            <div class="text-lg leading-relaxed text-slate-700">
                {{ app(\App\Services\SiteSettings::class)->renderMarkdown($event->description) }}
            </div>
        @endif
    </article>
</x-layouts.app>

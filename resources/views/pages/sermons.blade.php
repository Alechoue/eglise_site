<x-layouts.app
    title="Prédications"
    description="Découvrez les vidéos de prédications et les ressources proposées par la communauté."
>
    <section class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
        <x-section-title
            title="Prédications"
            description="Retrouvez ici les messages partagés lors de nos rencontres."
            heading-level="1"
        />

        @forelse ($sermons as $sermon)
            <article class="flex flex-col gap-3">
                <h2 class="text-2xl font-semibold tracking-tight text-brand-900">{{ $sermon->title }}</h2>
                @if ($sermon->preached_at)
                    <p class="text-sm text-slate-600">{{ $sermon->preached_at->translatedFormat('j F Y') }}</p>
                @endif

                @if ($sermon->embedUrl())
                    <div class="aspect-video overflow-hidden rounded-2xl bg-slate-200">
                        <iframe
                            class="size-full"
                            src="{{ $sermon->embedUrl() }}"
                            title="Prédication : {{ $sermon->title }}"
                            loading="lazy"
                            referrerpolicy="strict-origin-when-cross-origin"
                            allowfullscreen
                        ></iframe>
                    </div>
                @else
                    <x-card class="flex min-h-64 items-center justify-center bg-brand-50 text-center sm:min-h-80">
                        <p class="text-lg font-medium text-brand-900">Vidéo à venir</p>
                    </x-card>
                @endif
            </article>
        @empty
            <x-card>
                <p class="text-slate-700">Aucune prédication publiée pour le moment.</p>
            </x-card>
        @endforelse
    </section>
</x-layouts.app>

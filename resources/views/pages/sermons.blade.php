<x-layouts.app
    title="Prédications"
    description="Découvrez les vidéos de prédications et les ressources proposées par la communauté."
>
    @php
        // Remplacer par l'identifiant YouTube de la vidéo.
        $videoId = 'VIDEO_ID';
    @endphp

    <section class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
        <x-section-title
            title="Prédications"
            description="Retrouvez ici les messages partagés lors de nos rencontres."
            heading-level="1"
        />

        @if ($videoId === 'VIDEO_ID')
            <x-card class="flex min-h-64 items-center justify-center bg-brand-50 text-center sm:min-h-80">
                <p class="text-lg font-medium text-brand-900">Vidéo à venir</p>
            </x-card>
        @else
            <div class="aspect-video overflow-hidden rounded-2xl bg-slate-200">
                <iframe
                    class="size-full"
                    src="https://www.youtube.com/embed/{{ $videoId }}"
                    title="Prédication vidéo"
                    loading="lazy"
                    referrerpolicy="strict-origin-when-cross-origin"
                    allowfullscreen
                ></iframe>
            </div>
        @endif
    </section>
</x-layouts.app>

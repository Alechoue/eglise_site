<x-layouts.app
    :title="$album->title"
    :description="$album->description ?: 'Découvrez les photos de cet album de la communauté.'"
>
    <section class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
        <a
            href="{{ route('gallery.index') }}"
            class="w-fit rounded-sm font-medium text-brand-800 underline decoration-brand-300 underline-offset-4 hover:text-brand-900 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand-700"
        >
            Tous les albums
        </a>

        <x-section-title
            :title="$album->title"
            :description="$album->description"
            heading-level="1"
        />

        @if ($album->photos->isNotEmpty())
            <x-photo-grid :photos="$album->photos" />
        @else
            <x-card>
                <p class="text-slate-700">Cet album ne contient pas encore de photos.</p>
            </x-card>
        @endif
    </section>
</x-layouts.app>

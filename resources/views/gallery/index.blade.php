<x-layouts.app
    title="Galerie"
    description="Parcourez les albums photos des rencontres et actions de la communauté."
>
    <section class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
        <x-section-title
            title="Galerie"
            description="Quelques souvenirs des moments partagés ensemble."
            heading-level="1"
        />

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($albums as $album)
                <x-card class="overflow-hidden" padding="none">
                    @if ($album->coverPhoto)
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::disk('uploads')->url($album->coverPhoto->thumbnailPath()) }}"
                            alt="{{ $album->coverPhoto->caption ?: 'Photo de l’album '.$album->title }}"
                            loading="lazy"
                            class="aspect-[3/2] w-full object-cover"
                        >
                    @else
                        <div class="aspect-[3/2] bg-brand-100" aria-hidden="true"></div>
                    @endif

                    <div class="flex flex-col gap-3 p-6">
                        <h2 class="text-xl font-semibold text-brand-900">
                            <a
                                href="{{ route('gallery.show', ['album' => $album->slug]) }}"
                                class="rounded-sm hover:text-brand-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700"
                            >
                                {{ $album->title }}
                            </a>
                        </h2>
                        @if ($album->taken_at)
                            <p class="text-sm text-slate-500">{{ $album->taken_at->translatedFormat('j F Y') }}</p>
                        @endif
                        @if ($album->description)
                            <p class="leading-relaxed text-slate-600">{{ $album->description }}</p>
                        @endif
                        <p class="text-sm font-medium text-slate-700">
                            {{ $album->photos_count }} photo{{ $album->photos_count === 1 ? '' : 's' }}
                        </p>
                    </div>
                </x-card>
            @empty
                <x-card class="sm:col-span-2 lg:col-span-3">
                    <p class="text-slate-700">Aucun album n’est disponible pour le moment.</p>
                </x-card>
            @endforelse
        </div>

        {{ $albums->links() }}
    </section>
</x-layouts.app>

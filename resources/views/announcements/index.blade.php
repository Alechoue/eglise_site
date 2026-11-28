<x-layouts.app
    title="Annonces"
    description="Retrouvez les informations et annonces publiées par la communauté."
>
    <section class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
        <x-section-title
            title="Annonces"
            description="Les informations et nouvelles de notre communauté."
            heading-level="1"
        />

        @forelse ($announcements as $announcement)
            <x-announcement-card :announcement="$announcement" />
        @empty
            <x-card>
                <p class="text-slate-700">Aucune annonce pour le moment.</p>
            </x-card>
        @endforelse

        {{ $announcements->links() }}
    </section>
</x-layouts.app>

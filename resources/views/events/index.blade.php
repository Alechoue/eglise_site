<x-layouts.app
    title="Événements"
    description="Consultez les prochains événements ouverts à la communauté."
>
    <section class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
        <x-section-title
            title="Événements à venir"
            description="Découvrez les prochains rendez-vous de notre communauté."
            heading-level="1"
        />

        @forelse ($events as $event)
            <x-event-card :event="$event" />
        @empty
            <x-card>
                <p class="text-slate-700">Aucun événement à venir pour le moment.</p>
            </x-card>
        @endforelse

        {{ $events->links() }}
    </section>
</x-layouts.app>

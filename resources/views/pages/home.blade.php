<x-layouts.app
    title="Accueil"
    :description="config('church.tagline')"
>
    @php
        $highlights = [
            [
                'title' => 'Nous rejoindre',
                'description' => 'Retrouvez notre adresse et les informations pratiques pour venir nous rencontrer.',
                'href' => route('visit'),
                'link' => 'Préparer ma visite',
            ],
            [
                'title' => 'Nos rencontres',
                'description' => 'Découvrez les horaires de nos cultes et de nos temps de partage.',
                'href' => route('visit'),
                'link' => 'Voir les horaires',
            ],
            [
                'title' => 'Nous contacter',
                'description' => 'Vous avez une question ? Écrivez-nous, nous serons heureux de vous répondre.',
                'href' => 'mailto:'.config('church.email'),
                'link' => 'Écrire un message',
            ],
        ];
    @endphp

    <section class="bg-brand-50">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
            <p class="text-sm font-semibold uppercase tracking-widest text-brand-800">
                {{ config('church.short_name') }}
            </p>
            <h1 class="max-w-3xl text-4xl font-semibold tracking-tight text-slate-950 sm:text-5xl lg:text-6xl">
                Bienvenue chez nous
            </h1>
            <p class="max-w-2xl text-lg leading-relaxed text-slate-600 sm:text-xl">
                {{ config('church.tagline') }}
            </p>
            <div class="flex flex-col gap-3 pt-2 sm:flex-row">
                <x-button href="{{ route('visit') }}">Découvrir nos horaires</x-button>
                <x-button href="{{ route('donate') }}" variant="secondary">Soutenir notre communauté</x-button>
            </div>
        </div>
    </section>

    <section class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-16 sm:px-6 lg:px-8">
        <x-section-title
            title="Une communauté à découvrir"
            description="Que vous souhaitiez nous rendre visite, participer à une rencontre ou simplement poser une question, vous êtes les bienvenus."
        />

        <div class="grid gap-5 md:grid-cols-3">
            @foreach ($highlights as $highlight)
                <x-card class="flex flex-col items-start gap-4">
                    <h3 class="text-xl font-semibold text-brand-900">{{ $highlight['title'] }}</h3>
                    <p class="flex-1 leading-relaxed text-slate-600">{{ $highlight['description'] }}</p>
                    <a
                        href="{{ $highlight['href'] }}"
                        class="rounded-sm font-semibold text-brand-800 underline decoration-brand-300 underline-offset-4 hover:text-brand-900 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand-700"
                    >
                        {{ $highlight['link'] }}
                    </a>
                </x-card>
            @endforeach
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-16 sm:px-6 lg:px-8">
            <x-section-title
                title="Nos rendez-vous réguliers"
                description="Nous nous retrouvons chaque semaine pour partager, prier et grandir ensemble."
            />

            <div class="grid gap-5 md:grid-cols-3">
                @foreach (config('church.schedules') as $schedule)
                    <x-card class="flex flex-col gap-2">
                        <h3 class="text-lg font-semibold text-brand-900">{{ $schedule['label'] }}</h3>
                        <p class="text-slate-700">{{ $schedule['day'] }}</p>
                        <p class="font-medium text-slate-600">{{ $schedule['time'] }}</p>
                    </x-card>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-16 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <x-section-title
                title="Événements à venir"
                description="Retrouvez-nous lors de nos prochains rendez-vous."
            />
            <x-button href="{{ route('events.index') }}" variant="secondary">Tous les événements</x-button>
        </div>

        @forelse ($events as $event)
            <x-event-card :event="$event" />
        @empty
            <x-card>
                <p class="text-slate-700">Aucun événement à venir pour le moment.</p>
            </x-card>
        @endforelse
    </section>

    <section class="bg-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-16 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <x-section-title
                    title="Dernières annonces"
                    description="Les nouvelles de notre communauté."
                />
                <x-button href="{{ route('announcements.index') }}" variant="secondary">Toutes les annonces</x-button>
            </div>

            @forelse ($announcements as $announcement)
                <x-announcement-card :announcement="$announcement" />
            @empty
                <x-card>
                    <p class="text-slate-700">Aucune annonce pour le moment.</p>
                </x-card>
            @endforelse
        </div>
    </section>
</x-layouts.app>

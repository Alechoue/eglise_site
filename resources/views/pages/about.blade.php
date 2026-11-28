<x-layouts.app
    title="À propos"
    description="Découvrez l’histoire, les valeurs et la vision de notre communauté."
>
    <section class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
        <x-section-title
            title="À propos de notre communauté"
            description="Une communauté locale où chacun peut trouver sa place."
            heading-level="1"
        />

        <div class="max-w-3xl space-y-5 text-lg leading-relaxed text-slate-700">
            <p>
                Notre communauté a été fondée il y a vingt ans par quelques familles du quartier, avec le désir de se retrouver et de s'entraider.
            </p>
            <p>
                Au fil des années, des personnes de tous horizons nous ont rejoints. Nous continuons à créer des occasions de rencontre, de partage et de soutien.
            </p>
            <p>
                Aujourd'hui, nous souhaitons rester un lieu ouvert, chaleureux et engagé dans la vie de notre quartier.
            </p>
        </div>

        <div class="flex flex-col gap-6 pt-4">
            <x-section-title title="Notre vision" />

            <div class="grid gap-5 md:grid-cols-3">
                @foreach ([
                    ['title' => 'Accueil', 'description' => 'Recevoir chaque personne avec attention et bienveillance.'],
                    ['title' => 'Prière', 'description' => 'Prendre le temps de se rassembler et de nourrir notre vie spirituelle.'],
                    ['title' => 'Service', 'description' => 'Agir ensemble et contribuer à la vie de notre quartier.'],
                ] as $value)
                    <x-card class="flex flex-col gap-3">
                        <h3 class="text-xl font-semibold text-brand-900">{{ $value['title'] }}</h3>
                        <p class="leading-relaxed text-slate-600">{{ $value['description'] }}</p>
                    </x-card>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>

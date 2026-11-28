<x-layouts.app
    title="Horaires et lieu"
    :description="'Nos horaires de culte et d’activités, ainsi que l’adresse de l’église à '.config('church.city').'.'"
>
    <section class="mx-auto flex max-w-7xl flex-col gap-10 px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
        <x-section-title
            title="Horaires et lieu"
            description="Nous serons heureux de vous accueillir lors de l'une de nos rencontres."
            heading-level="1"
        />

        <div class="grid gap-8 lg:grid-cols-2">
            <div class="flex flex-col gap-5">
                <h2 class="text-2xl font-semibold tracking-tight text-brand-900">Nos horaires</h2>
                <div class="grid gap-4">
                    @foreach (config('church.schedules') as $schedule)
                        <x-card class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <h3 class="font-semibold text-slate-900">{{ $schedule['label'] }}</h3>
                            <p class="text-slate-600">{{ $schedule['day'] }} · {{ $schedule['time'] }}</p>
                        </x-card>
                    @endforeach
                </div>
            </div>

            <x-card class="flex flex-col items-start gap-5">
                <h2 class="text-2xl font-semibold tracking-tight text-brand-900">Nous trouver</h2>
                <address class="not-italic leading-relaxed text-slate-700">
                    {{ config('church.address') }}<br>
                    {{ config('church.city') }}
                </address>
                @if (config('church.map_url'))
                    <x-button
                        href="{{ config('church.map_url') }}"
                        variant="secondary"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        Ouvrir le plan
                    </x-button>
                @endif
                <a
                    class="rounded-sm text-brand-800 underline decoration-brand-300 underline-offset-4 hover:text-brand-900 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand-700"
                    href="mailto:{{ config('church.email') }}"
                >
                    {{ config('church.email') }}
                </a>
                <a
                    class="rounded-sm text-brand-800 underline decoration-brand-300 underline-offset-4 hover:text-brand-900 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand-700"
                    href="tel:{{ preg_replace('/[^0-9+]/', '', config('church.phone')) }}"
                >
                    {{ config('church.phone') }}
                </a>
            </x-card>
        </div>
    </section>
</x-layouts.app>

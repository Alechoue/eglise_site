<x-layouts.app
    title="Accueil"
    :description="$siteSettings['tagline']"
>
    @php
        $homeContent = $siteSettings['content']['home'];
        $highlightHrefs = [route('visit'), route('visit'), 'mailto:'.$siteSettings['email']];
    @endphp

    <section class="bg-brand-50">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
            <p class="text-sm font-semibold uppercase tracking-widest text-brand-800">
                {{ $siteSettings['short_name'] }}
            </p>
            <h1 class="max-w-3xl text-4xl font-semibold tracking-tight text-slate-950 sm:text-5xl lg:text-6xl">
                {{ $homeContent['hero_title'] }}
            </h1>
            <p class="max-w-2xl text-lg leading-relaxed text-slate-600 sm:text-xl">
                {{ $siteSettings['tagline'] }}
            </p>
            <div class="flex flex-col gap-3 pt-2 sm:flex-row">
                <x-button href="{{ route('visit') }}">{{ $homeContent['actions']['visit'] }}</x-button>
                <x-button href="{{ route('donate') }}" variant="secondary">{{ $homeContent['actions']['donate'] }}</x-button>
            </div>
        </div>
    </section>

    <section class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-16 sm:px-6 lg:px-8">
        <x-section-title
            :title="$homeContent['introduction']['title']"
            :description="$homeContent['introduction']['description']"
        />

        <div class="grid gap-5 md:grid-cols-3">
            @foreach ($homeContent['highlights'] as $index => $highlight)
                <x-card class="flex flex-col items-start gap-4">
                    <h3 class="text-xl font-semibold text-brand-900">{{ $highlight['title'] }}</h3>
                    <p class="flex-1 leading-relaxed text-slate-600">{{ $highlight['description'] }}</p>
                    <a
                        href="{{ $highlightHrefs[$index] }}"
                        class="rounded-sm font-semibold text-brand-800 underline decoration-brand-300 underline-offset-4 hover:text-brand-900 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand-700"
                    >
                        {{ $highlight['link_text'] }}
                    </a>
                </x-card>
            @endforeach
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-16 sm:px-6 lg:px-8">
            <x-section-title
                :title="$homeContent['schedules']['title']"
                :description="$homeContent['schedules']['description']"
            />

            <div class="grid gap-5 md:grid-cols-3">
                @foreach ($siteSettings['schedules'] as $schedule)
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
                :title="$homeContent['events']['title']"
                :description="$homeContent['events']['description']"
            />
            <x-button href="{{ route('events.index') }}" variant="secondary">{{ $homeContent['events']['link_text'] }}</x-button>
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
                    :title="$homeContent['announcements']['title']"
                    :description="$homeContent['announcements']['description']"
                />
                <x-button href="{{ route('announcements.index') }}" variant="secondary">{{ $homeContent['announcements']['link_text'] }}</x-button>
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

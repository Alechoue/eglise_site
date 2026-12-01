<x-layouts.app
    title="À propos"
    description="Découvrez l’histoire, les valeurs et la vision de notre communauté."
>
    @php($aboutContent = $siteSettings['content']['about'])

    <section class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
        <x-section-title
            :title="$aboutContent['title']"
            :description="$aboutContent['description']"
            heading-level="1"
        />

        <div class="max-w-3xl space-y-5 text-lg leading-relaxed text-slate-700">
            @foreach ($aboutContent['paragraphs'] as $paragraph)
                <div>{{ app(\App\Services\SiteSettings::class)->renderMarkdown($paragraph) }}</div>
            @endforeach
        </div>

        <div class="flex flex-col gap-6 pt-4">
            <x-section-title :title="$aboutContent['vision']['title']" />

            <div class="grid gap-5 md:grid-cols-3">
                @foreach ($aboutContent['vision']['values'] as $value)
                    <x-card class="flex flex-col gap-3">
                        <h3 class="text-xl font-semibold text-brand-900">{{ $value['title'] }}</h3>
                        <p class="leading-relaxed text-slate-600">{{ $value['description'] }}</p>
                    </x-card>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>

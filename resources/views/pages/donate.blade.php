<x-layouts.app
    title="Faire un don"
    description="Découvrez comment soutenir les activités et les projets de la communauté."
>
    <section class="mx-auto flex max-w-3xl flex-col items-start gap-6 px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
        <x-section-title
            title="Soutenir notre communauté"
            description="Votre soutien contribue aux activités de la communauté et aux actions menées dans le quartier."
            heading-level="1"
        />

        <p class="text-lg leading-relaxed text-slate-700">
            Le don est effectué sur un site externe. Aucune information de paiement n'est recueillie ni enregistrée sur ce site.
        </p>

        <x-button
            href="{{ config('church.donation_url') }}"
            variant="accent"
            target="_blank"
            rel="noopener noreferrer"
        >
            Continuer vers le site de don
        </x-button>
    </section>
</x-layouts.app>

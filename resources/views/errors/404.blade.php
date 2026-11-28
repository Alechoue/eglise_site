<x-layouts.app
    title="Page introuvable"
    description="La page demandée n’existe pas ou n’est plus disponible."
>
    <section class="mx-auto max-w-3xl px-4 py-20 text-center sm:px-6 lg:px-8">
        <p class="text-sm font-semibold uppercase tracking-widest text-brand-700">Erreur 404</p>
        <h1 class="mt-3 text-4xl font-semibold tracking-tight text-brand-900">Page introuvable</h1>
        <p class="mt-4 text-lg text-slate-700">La page que vous recherchez n’existe pas ou a été déplacée.</p>
        <div class="mt-8">
            <x-button href="{{ route('home') }}" variant="primary">Retour à l’accueil</x-button>
        </div>
    </section>
</x-layouts.app>

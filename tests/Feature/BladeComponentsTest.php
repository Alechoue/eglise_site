<?php

use Illuminate\Support\Facades\Blade;

test('reusable blade components render their requested variants', function () {
    $html = Blade::render(<<<'BLADE'
        <x-button href="/contact" variant="accent">Nous contacter</x-button>
        <x-section-title title="Nos rencontres" eyebrow="Ensemble" centered />
        <x-card>Un contenu</x-card>
        <x-card padding="none">Une image</x-card>
        <x-alert type="error">Une erreur est survenue.</x-alert>
        BLADE);

    expect($html)
        ->toContain('href="/contact"')
        ->toContain('bg-accent-500')
        ->toContain('items-center text-center')
        ->toContain('<article')
        ->toContain('p-0')
        ->toContain('role="alert"')
        ->toContain('Une erreur est survenue.');
});

<?php

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

uses(RefreshDatabase::class);

test('the application returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('the homepage renders the configured church identity', function () {
    Cache::forget(Setting::CACHE_KEY);

    config([
        'church.short_name' => 'Église de test',
        'church.tagline' => 'Une communauté de test.',
    ]);

    $response = $this->get(route('home'));

    $response
        ->assertOk()
        ->assertSee('Église de test')
        ->assertSee('Une communauté de test.');
});

test('the static pages are available and linked from the main navigation', function () {
    foreach (['home', 'about', 'visit', 'sermons', 'donate'] as $routeName) {
        $this->get(route($routeName))
            ->assertOk()
            ->assertSee('<h1', false)
            ->assertSee(route($routeName));
    }

    $this->get(route('home'))
        ->assertSee('Bienvenue chez nous')
        ->assertSee('Nos rendez-vous réguliers')
        ->assertSee(config('church.schedules.0.label'));

    $this->get(route('about'))
        ->assertSee('fondée il y a vingt ans')
        ->assertSee('Notre vision');

    $this->get(route('sermons'))
        ->assertSee('Aucune prédication publiée pour le moment.')
        ->assertDontSee('<iframe', false);

    $this->get(route('donate'))
        ->assertSee(config('church.donation_url'))
        ->assertSee('rel="noopener noreferrer"', false);
});

test('every remaining public route is available and unknown urls return 404', function () {
    foreach ([
        'events.index',
        'announcements.index',
        'gallery.index',
        'contact.show',
    ] as $routeName) {
        $this->get(route($routeName))->assertOk();
    }

    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

    $this->get('/une-page-inconnue')
        ->assertNotFound()
        ->assertSee('Page introuvable');
});

<?php

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

test('lists published future events in order and excludes unpublished or past events', function () {
    $this->travelTo(Carbon::parse('2026-11-26 12:00:00'));

    Event::factory()->create([
        'title' => 'Rencontre lointaine',
        'starts_at' => now()->addDays(3),
    ]);
    Event::factory()->create([
        'title' => 'Rencontre proche',
        'starts_at' => now()->addDay(),
    ]);
    Event::factory()->unpublished()->create([
        'title' => 'Rencontre non publiée',
        'starts_at' => now()->addDays(2),
    ]);
    Event::factory()->past()->create([
        'title' => 'Événement passé',
    ]);

    $this->get(route('events.index'))
        ->assertOk()
        ->assertSeeTextInOrder(['Rencontre proche', 'Rencontre lointaine'])
        ->assertDontSee('Rencontre non publiée')
        ->assertDontSee('Événement passé');
});

test('paginates upcoming events', function () {
    $this->travelTo(Carbon::parse('2026-11-26 12:00:00'));

    for ($index = 1; $index <= 10; $index++) {
        Event::factory()->create([
            'title' => sprintf('Événement pagination %02d', $index),
            'starts_at' => now()->addDays($index),
        ]);
    }

    $this->get(route('events.index', ['page' => 2]))
        ->assertOk()
        ->assertSee('Événement pagination 10')
        ->assertDontSee('Événement pagination 01');
});

test('shows only published upcoming event details with a French date', function () {
    $this->travelTo(Carbon::parse('2026-11-26 12:00:00'));

    $event = Event::factory()->create([
        'title' => 'Rencontre publique',
        'starts_at' => Carbon::parse('2026-11-27 12:30:00'),
    ]);

    $this->get(route('events.show', $event))
        ->assertOk()
        ->assertSee('vendredi 27 novembre 2026 à 12h30');

    $unpublished = Event::factory()->unpublished()->create([
        'starts_at' => now()->addDay(),
    ]);
    $past = Event::factory()->past()->create();

    $this->get(route('events.show', $unpublished))->assertNotFound();
    $this->get(route('events.show', $past))->assertNotFound();
});

test('shows a clear message when no upcoming event is available', function () {
    $this->travelTo(Carbon::parse('2026-11-26 12:00:00'));

    $this->get(route('events.index'))
        ->assertOk()
        ->assertSee('Aucun événement à venir pour le moment.');
});

test('sanitizes formatted event descriptions before public rendering', function () {
    $event = Event::factory()->create([
        'title' => 'Description formatée',
        'description' => '<script>alert("attaque")</script>',
        'starts_at' => now()->addDay(),
    ]);

    $this->get(route('events.show', $event))
        ->assertOk()
        ->assertDontSee('<script>', false)
        ->assertDontSee('alert("attaque")', false);
});

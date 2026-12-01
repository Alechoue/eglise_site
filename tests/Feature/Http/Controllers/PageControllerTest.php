<?php

use App\Models\Announcement;
use App\Models\Event;
use App\Models\Sermon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

test('shows the three nearest events and latest announcements on the home page', function () {
    $this->travelTo(Carbon::parse('2026-11-26 12:00:00'));

    for ($index = 1; $index <= 4; $index++) {
        Event::factory()->create([
            'title' => sprintf('Accueil événement %02d', $index),
            'starts_at' => now()->addDays($index),
        ]);
        Announcement::factory()->create([
            'title' => sprintf('Accueil annonce %02d', $index),
            'published_at' => now()->subDays($index),
        ]);
    }

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeTextInOrder([
            'Accueil événement 01',
            'Accueil événement 02',
            'Accueil événement 03',
            'Accueil annonce 01',
            'Accueil annonce 02',
            'Accueil annonce 03',
        ])
        ->assertDontSee('Accueil événement 04')
        ->assertDontSee('Accueil annonce 04');
});

test('lists published sermons in date order and does not display drafts', function () {
    $this->travelTo(Carbon::parse('2026-11-26 12:00:00'));

    Sermon::factory()->create([
        'title' => 'Prédication récente',
        'preached_at' => '2026-11-25',
        'video_id' => 'AbCdEfGh123',
    ]);
    Sermon::factory()->create([
        'title' => 'Prédication précédente',
        'preached_at' => '2026-11-20',
        'video_id' => 'AbCdEfGh124',
    ]);
    Sermon::factory()->unpublished()->create([
        'title' => 'Prédication brouillon',
        'preached_at' => '2026-11-26',
    ]);

    $this->get(route('sermons'))
        ->assertOk()
        ->assertSeeTextInOrder(['Prédication récente', '25 novembre 2026', 'Prédication précédente'])
        ->assertDontSee('Prédication brouillon')
        ->assertSee('https://www.youtube.com/embed/AbCdEfGh123');
});

test('shows a placeholder instead of embedding an unavailable sermon video', function () {
    Sermon::factory()->create([
        'title' => 'Prédication sans vidéo',
        'video_id' => Sermon::PLACEHOLDER_VIDEO_ID,
    ]);

    $this->get(route('sermons'))
        ->assertOk()
        ->assertSee('Vidéo à venir')
        ->assertDontSee('<iframe', false);
});

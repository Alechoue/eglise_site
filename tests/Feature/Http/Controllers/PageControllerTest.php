<?php

use App\Models\Announcement;
use App\Models\Event;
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

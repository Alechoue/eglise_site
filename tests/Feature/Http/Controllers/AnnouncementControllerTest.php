<?php

use App\Models\Announcement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

test('lists published announcements by publication date', function () {
    $this->travelTo(Carbon::parse('2026-11-26 12:00:00'));

    Announcement::factory()->create([
        'title' => 'Annonce ancienne',
        'published_at' => now()->subDays(3),
    ]);
    Announcement::factory()->create([
        'title' => 'Annonce récente',
        'published_at' => now()->subDay(),
    ]);
    Announcement::factory()->create([
        'title' => 'Annonce sans date',
        'published_at' => null,
    ]);
    Announcement::factory()->unpublished()->create([
        'title' => 'Annonce brouillon',
    ]);
    Announcement::factory()->scheduled()->create([
        'title' => 'Annonce programmée',
    ]);

    $this->get(route('announcements.index'))
        ->assertOk()
        ->assertSeeTextInOrder(['Annonce récente', 'Annonce ancienne', 'Annonce sans date'])
        ->assertSee('25 novembre 2026')
        ->assertDontSee('Annonce brouillon')
        ->assertDontSee('Annonce programmée');
});

test('paginates published announcements', function () {
    $this->travelTo(Carbon::parse('2026-11-26 12:00:00'));

    for ($index = 1; $index <= 11; $index++) {
        Announcement::factory()->create([
            'title' => sprintf('Annonce pagination %02d', $index),
            'published_at' => now()->subDays($index),
        ]);
    }

    $this->get(route('announcements.index', ['page' => 2]))
        ->assertOk()
        ->assertSee('Annonce pagination 11')
        ->assertDontSee('Annonce pagination 01');
});

test('shows a clear message when there are no published announcements', function () {
    $this->travelTo(Carbon::parse('2026-11-26 12:00:00'));

    Announcement::factory()->unpublished()->create();

    $this->get(route('announcements.index'))
        ->assertOk()
        ->assertSee('Aucune annonce pour le moment.');
});

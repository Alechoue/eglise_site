<?php

use App\Models\Album;
use App\Models\Photo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('lists albums with their cover photos and photo counts', function () {
    Storage::fake('uploads');

    $album = Album::factory()->create([
        'title' => 'Fête de démonstration',
        'slug' => 'fete-demo',
    ]);
    Photo::factory()->for($album)->create([
        'path' => 'gallery/fete-demo/photo-1.webp',
        'caption' => 'Photo de couverture',
        'position' => 1,
    ]);
    Storage::disk('uploads')->put('gallery/fete-demo/photo-1-thumb.webp', 'placeholder');

    $this->get(route('gallery.index'))
        ->assertOk()
        ->assertSee('Fête de démonstration')
        ->assertSee('Photo de couverture')
        ->assertSee('1 photo')
        ->assertSee(Storage::disk('uploads')->url('gallery/fete-demo/photo-1-thumb.webp'));
});

test('shows an album by slug with ordered lazy-loaded thumbnail images', function () {
    Storage::fake('uploads');

    $album = Album::factory()->create([
        'title' => 'Journée solidaire',
        'slug' => 'journee-solidaire',
    ]);
    Photo::factory()->for($album)->create([
        'path' => 'gallery/journee/photo-2.webp',
        'caption' => 'Deuxième photo',
        'position' => 2,
    ]);
    Photo::factory()->for($album)->create([
        'path' => 'gallery/journee/photo-1.webp',
        'caption' => 'Première photo',
        'position' => 1,
    ]);
    Storage::disk('uploads')->put('gallery/journee/photo-1-thumb.webp', 'placeholder');
    Storage::disk('uploads')->put('gallery/journee/photo-2-thumb.webp', 'placeholder');

    $this->get(route('gallery.show', ['album' => $album->slug]))
        ->assertOk()
        ->assertSeeTextInOrder(['Première photo', 'Deuxième photo'])
        ->assertSee('alt="Première photo"', false)
        ->assertSee('loading="lazy"', false)
        ->assertSee(Storage::disk('uploads')->url('gallery/journee/photo-1-thumb.webp'));
});

test('shows a clear message when no albums or photos are available', function () {
    $this->get(route('gallery.index'))
        ->assertOk()
        ->assertSee('Aucun album n’est disponible pour le moment.');

    $album = Album::factory()->create([
        'slug' => 'album-sans-photo',
    ]);

    $this->get(route('gallery.show', ['album' => $album->slug]))
        ->assertOk()
        ->assertSee('Cet album ne contient pas encore de photos.');
});

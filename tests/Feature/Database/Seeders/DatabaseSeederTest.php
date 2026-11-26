<?php

use App\Models\Album;
use App\Models\Announcement;
use App\Models\Event;
use App\Models\Photo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('seeds fictional events, announcements, and local gallery placeholders', function () {
    Storage::fake('uploads');

    $this->artisan('db:seed')->assertExitCode(0);

    $this->assertDatabaseCount('events', 4);
    $this->assertDatabaseCount('announcements', 3);
    $this->assertDatabaseCount('albums', 2);
    $this->assertDatabaseCount('photos', 6);

    expect(Event::published()->upcoming()->count())->toBe(4)
        ->and(Announcement::published()->count())->toBe(3)
        ->and(Album::query()->whereIn('slug', ['fete-ete', 'journee-solidaire'])->count())->toBe(2)
        ->and(Photo::query()->where('path', 'like', 'gallery/%.svg')->count())->toBe(6);

    Storage::disk('uploads')->assertExists('gallery/fete-ete/photo-1.svg');
    Storage::disk('uploads')->assertExists('gallery/journee-solidaire/photo-1.svg');
});

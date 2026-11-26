<?php

use App\Models\Announcement;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('seeds fictional future events and published announcements outside production', function () {
    $this->artisan('db:seed')->assertExitCode(0);

    $this->assertDatabaseCount('events', 4);
    $this->assertDatabaseCount('announcements', 3);

    expect(Event::published()->upcoming()->count())->toBe(4)
        ->and(Announcement::published()->count())->toBe(3);
});

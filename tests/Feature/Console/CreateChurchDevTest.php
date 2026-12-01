<?php

use App\Models\Album;
use App\Models\Announcement;
use App\Models\Event;
use App\Models\Sermon;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\ProductionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

test('creates a protected Dev account through the console command', function () {
    $this->artisan('church:create-dev')
        ->expectsQuestion('Adresse e-mail du compte Dev', 'dev@example.org')
        ->expectsQuestion('Mot de passe du compte Dev', 'MotDePasseLong123!')
        ->assertSuccessful();

    $dev = User::query()->where('email', 'dev@example.org')->firstOrFail();

    expect($dev->name)->toBe('Dev')
        ->and($dev->is_dev)->toBeTrue()
        ->and($dev->is_active)->toBeTrue()
        ->and($dev->hasRole('Dev'))->toBeTrue()
        ->and($dev->permissions()->count())->toBe(Permission::count());
});

test('refuses to create a second Dev account', function () {
    User::factory()->create([
        'name' => 'Dev',
        'email' => 'first-dev@example.org',
        'is_dev' => true,
    ]);

    $this->artisan('church:create-dev')
        ->assertFailed();

    expect(User::query()->where('is_dev', true)->count())->toBe(1);
});

test('production seeder creates clean data without demonstration records', function () {
    $this->seed(ProductionSeeder::class);
    $this->seed(ProductionSeeder::class);

    expect(Setting::query()->count())->toBeGreaterThan(0)
        ->and(Role::query()->count())->toBe(4)
        ->and(Event::query()->count())->toBe(0)
        ->and(Announcement::query()->count())->toBe(0)
        ->and(Album::query()->count())->toBe(0)
        ->and(Sermon::query()->count())->toBe(0);
});

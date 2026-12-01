<?php

use App\Filament\Pages\ManageSettings;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Models\Setting;
use App\Models\User;
use App\Services\PhotoStorage;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Symfony\Component\HttpKernel\Exception\HttpException;

uses(RefreshDatabase::class);

function createAdminUser(string $role): User
{
    $user = User::factory()->create([
        'is_active' => true,
        'must_change_password' => false,
    ]);
    $user->assignRole($role);

    return $user;
}

test('responsable has all content and user permissions', function () {
    $this->seed(RolePermissionSeeder::class);
    $responsable = createAdminUser('Responsable');

    expect($responsable->getAllPermissions())->not->toBeEmpty();

    foreach ([
        'events.view', 'announcements.view', 'sermons.view', 'albums.view',
        'photos.view', 'settings.view', 'users.view',
        'users.create', 'users.update', 'users.delete',
    ] as $permission) {
        expect(Gate::forUser($responsable)->allows($permission))->toBeTrue();
    }
});

test('editeur and photographe see only their sections', function () {
    $this->seed(RolePermissionSeeder::class);
    $editor = createAdminUser('Éditeur');
    $photographer = createAdminUser('Photographe');

    foreach (['events', 'announcements', 'sermons'] as $section) {
        expect(Gate::forUser($editor)->allows("{$section}.view"))->toBeTrue();
        expect(Gate::forUser($photographer)->allows("{$section}.view"))->toBeFalse();
    }

    foreach (['albums', 'photos'] as $section) {
        expect(Gate::forUser($photographer)->allows("{$section}.view"))->toBeTrue();
        expect(Gate::forUser($editor)->allows("{$section}.view"))->toBeFalse();
    }

    expect(Gate::forUser($editor)->allows('users.view'))->toBeFalse()
        ->and(Gate::forUser($photographer)->allows('settings.view'))->toBeFalse();
});

test('editor cannot open album or user administration routes', function () {
    $this->seed(RolePermissionSeeder::class);
    $editor = createAdminUser('Éditeur');

    $this->actingAs($editor)
        ->get('/admin/albums')
        ->assertForbidden();

    $this->actingAs($editor)
        ->get('/admin/users')
        ->assertForbidden();
});

test('photographer cannot open event or settings administration routes', function () {
    $this->seed(RolePermissionSeeder::class);
    $photographer = createAdminUser('Photographe');

    $this->actingAs($photographer)
        ->get('/admin/events')
        ->assertForbidden();

    $this->actingAs($photographer)
        ->get('/admin/manage-settings')
        ->assertForbidden();
});

test('anti escalation forbids granting an owned permission and the Dev role', function () {
    $this->seed(RolePermissionSeeder::class);
    $responsable = createAdminUser('Responsable');
    $target = User::factory()->create(['is_active' => true]);
    $limited = createAdminUser('Photographe');

    expect(Gate::forUser($limited)->allows('users.create'))->toBeFalse()
        ->and(Gate::forUser($limited)->allows('events.create'))->toBeFalse();

    expect(Gate::forUser($responsable)->allows('users.update', $target))->toBeTrue();
    $this->actingAs($responsable);

    $createPage = app(CreateUser::class);
    $createMutation = new ReflectionMethod($createPage, 'mutateFormDataBeforeCreate');

    try {
        $createMutation->invoke($createPage, [
            'role' => 'Dev',
            'permissions' => ['users.create'],
        ]);
        $devRoleRejected = false;
    } catch (Throwable $exception) {
        $previous = $exception instanceof ReflectionException
            ? $exception->getPrevious()
            : $exception;
        $devRoleRejected = $previous instanceof HttpException
            && $previous->getStatusCode() === 403;
    }
    expect($devRoleRejected)->toBeTrue();

    $responsable->syncPermissions(['events.view']);

    $editPage = app(EditUser::class);
    $editPage->record = $responsable;
    $editMutation = new ReflectionMethod($editPage, 'mutateFormDataBeforeSave');

    try {
        $editMutation->invoke($editPage, [
            'role' => 'Responsable',
            'permissions' => ['users.update'],
            'is_active' => true,
        ]);
        $ownRightsRejected = false;
    } catch (Throwable $exception) {
        $previous = $exception instanceof ReflectionException
            ? $exception->getPrevious()
            : $exception;
        $ownRightsRejected = $previous instanceof HttpException
            && $previous->getStatusCode() === 403;
    }
    expect($ownRightsRejected)->toBeTrue();
});

test('another account cannot view update or delete a Dev account', function () {
    $this->seed(RolePermissionSeeder::class);
    $responsable = createAdminUser('Responsable');
    $dev = User::factory()->create([
        'name' => 'Dev',
        'is_dev' => true,
        'is_active' => true,
    ]);
    $dev->assignRole('Dev');

    expect(Gate::forUser($responsable)->allows('view', $dev))->toBeFalse()
        ->and(Gate::forUser($responsable)->allows('update', $dev))->toBeFalse()
        ->and(Gate::forUser($responsable)->allows('delete', $dev))->toBeFalse();

    $this->actingAs($responsable)
        ->get('/admin/users/'.$dev->id.'/edit')
        ->assertForbidden();

    $this->actingAs($responsable)
        ->delete('/admin/users/'.$dev->id)
        ->assertNotFound();
});

test('a provisional password redirects to the profile before administration', function () {
    $this->seed(RolePermissionSeeder::class);
    $responsable = createAdminUser('Responsable');
    $responsable->update(['must_change_password' => true]);

    $this->actingAs($responsable)
        ->get('/admin')
        ->assertRedirect('/admin/profile');

    $this->actingAs($responsable)
        ->get('/admin/profile')
        ->assertOk();
});

test('a disabled account cannot use an existing session', function () {
    $this->seed(RolePermissionSeeder::class);
    $user = createAdminUser('Responsable');

    $this->actingAs($user)
        ->get('/admin/profile')
        ->assertOk();

    $user->update(['is_active' => false]);

    $this->actingAs($user)
        ->get('/admin')
        ->assertForbidden();
});

test('a setting changed in the admin page is visible on the public site', function () {
    $this->seed(RolePermissionSeeder::class);
    $responsable = createAdminUser('Responsable');

    $this->actingAs($responsable);

    Livewire::test(ManageSettings::class)
        ->set('data.short_name', 'Nom public modifié')
        ->call('save');

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Nom public modifié');
});

test('the admin photo pipeline stores a valid light image on the uploads disk', function () {
    Storage::fake('uploads');

    $source = UploadedFile::fake()->image('galerie.jpg', 1800, 1200);
    $stored = app(PhotoStorage::class)->store($source);

    expect(str_starts_with($stored['path'], 'photos/'))->toBeTrue();
    Storage::disk('uploads')->assertExists($stored['path']);
});

test('HTML and script content in public text is neutralized', function () {
    Setting::updateOrCreate(
        ['setting_key' => 'content'],
        [
            'value' => [
                'home' => config('church.content.home'),
                'about' => [
                    'title' => 'À propos',
                    'description' => '<script>alert("attaque")</script>',
                    'paragraphs' => [
                        '<script>alert("attaque")</script> Histoire <strong>sans HTML</strong>',
                    ],
                    'vision' => config('church.content.about.vision'),
                ],
            ],
        ],
    );

    $this->get(route('about'))
        ->assertOk()
        ->assertDontSee('<script>', false)
        ->assertDontSee('alert("attaque")', false);
});

<?php

use App\Filament\Pages\EditProfile;
use App\Filament\Pages\ManageSettings;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\UserResource;
use App\Models\Setting;
use App\Models\User;
use App\Services\PhotoStorage;
use Database\Seeders\RolePermissionSeeder;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Auth\Pages\Login as FilamentLogin;
use Illuminate\Auth\Access\AuthorizationException;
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

function createDevUser(): User
{
    $user = User::factory()->create([
        'is_active' => true,
        'is_dev' => true,
        'must_change_password' => false,
    ]);
    $user->assignRole('Dev');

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
        ->assertNotFound();

    $this->actingAs($responsable)
        ->delete('/admin/users/'.$dev->id)
        ->assertNotFound();
});

test('a Responsable cannot see the Dev account in the user list', function () {
    $this->seed(RolePermissionSeeder::class);
    $responsable = createAdminUser('Responsable');
    $dev = User::factory()->create([
        'name' => 'Dev',
        'email' => 'dev@example.org',
        'is_dev' => true,
        'is_active' => true,
    ]);
    $dev->assignRole('Dev');

    $this->actingAs($responsable);

    $table = Livewire::test(ListUsers::class)
        ->assertCanNotSeeTableRecords([$dev])
        ->searchTable('Dev')
        ->assertCanNotSeeTableRecords([$dev])
        ->sortTable('name', 'asc')
        ->assertCanNotSeeTableRecords([$dev])
        ->selectTableRecords([$dev]);

    expect($table->instance()->getSelectedTableRecords()->modelKeys())->toBe([]);

    expect(UserResource::getGlobalSearchEloquentQuery()->whereKey($dev->id)->exists())->toBeFalse();
});

test('Dev can see the Dev account in the user list', function () {
    $this->seed(RolePermissionSeeder::class);
    $dev = createDevUser();

    $this->actingAs($dev);

    Livewire::test(ListUsers::class)
        ->assertCanSeeTableRecords([$dev]);
});

test('a Responsable is not offered the Dev role when creating a user', function () {
    $this->seed(RolePermissionSeeder::class);
    $responsable = createAdminUser('Responsable');

    $this->actingAs($responsable);

    $roleSelect = Livewire::test(CreateUser::class)
        ->instance()
        ->getSchemaComponent('form.role');

    expect($roleSelect->getOptions())->not->toHaveKey('Dev');
});

test('a Responsable cannot set the Dev flag through forged user form state', function () {
    $this->seed(RolePermissionSeeder::class);
    $responsable = createAdminUser('Responsable');
    $target = User::factory()->create(['is_active' => true]);
    $target->assignRole('Éditeur');

    $this->actingAs($responsable);

    Livewire::test(EditUser::class, ['record' => $target->getKey()])
        ->set('data.role', 'Éditeur')
        ->set('data.is_dev', true)
        ->call('save')
        ->assertHasNoErrors();

    expect($target->fresh()->is_dev)->toBeFalse()
        ->and($target->fresh()->hasRole('Éditeur'))->toBeTrue();
});

test('a Responsable cannot assign the Dev role through forged user form state', function () {
    $this->seed(RolePermissionSeeder::class);
    $responsable = createAdminUser('Responsable');
    $target = User::factory()->create(['is_active' => true]);
    $target->assignRole('Éditeur');

    $this->actingAs($responsable);

    Livewire::test(EditUser::class, ['record' => $target->getKey()])
        ->set('data.role', 'Dev')
        ->call('save')
        ->assertHasErrors('data.role');

    expect($target->fresh()->hasRole('Éditeur'))->toBeTrue()
        ->and($target->fresh()->hasRole('Dev'))->toBeFalse();
});

test('a Responsable cannot grant an unowned permission to another account', function () {
    $this->seed(RolePermissionSeeder::class);
    $responsable = createAdminUser('Responsable');
    $responsable->syncRoles([]);
    $responsable->syncPermissions(['users.view', 'users.update', 'albums.view']);
    $target = User::factory()->create(['is_active' => true]);
    $target->assignRole('Éditeur');

    expect(Gate::forUser($responsable)->allows('albums.delete'))->toBeFalse()
        ->and(Gate::forUser($responsable)->allows('users.update'))->toBeTrue();

    $this->actingAs($responsable);

    Livewire::test(EditUser::class, ['record' => $target->getKey()])
        ->set('data.role', 'Éditeur')
        ->set('data.permissions', ['albums.delete'])
        ->call('save')
        ->assertStatus(403);

    expect($target->fresh()->hasRole('Éditeur'))->toBeTrue()
        ->and($target->fresh()->permissions()->where('name', 'albums.delete')->exists())->toBeFalse();
});

test('a Responsable cannot bulk delete Dev with a forged Livewire selection', function () {
    $this->seed(RolePermissionSeeder::class);
    $responsable = createAdminUser('Responsable');
    $dev = createDevUser();

    $this->actingAs($responsable);

    Livewire::test(ListUsers::class)
        ->set('selectedTableRecords', [(string) $dev->getKey()])
        ->mountTableBulkAction('delete', [$dev])
        ->callMountedTableBulkAction();

    $this->assertModelExists($dev);
});

test('the Dev account cannot be deleted regardless of the current actor', function () {
    $this->seed(RolePermissionSeeder::class);
    $responsable = createAdminUser('Responsable');
    $devActor = createDevUser();
    $dev = createDevUser();

    foreach ([null, $responsable, $devActor] as $actor) {
        if ($actor instanceof User) {
            $this->actingAs($actor);
        } else {
            $this->app['auth']->forgetGuards();
        }

        expect(fn () => $dev->delete())->toThrow(AuthorizationException::class);
    }

    $this->assertModelExists($dev);
});

test('the Dev account cannot be deactivated regardless of the current actor', function () {
    $this->seed(RolePermissionSeeder::class);
    $responsable = createAdminUser('Responsable');
    $devActor = createDevUser();
    $dev = createDevUser();

    foreach ([null, $responsable, $devActor] as $actor) {
        if ($actor instanceof User) {
            $this->actingAs($actor);
        } else {
            $this->app['auth']->forgetGuards();
        }

        expect(fn () => $dev->update(['is_active' => false]))->toThrow(AuthorizationException::class);
        expect($dev->fresh()->is_active)->toBeTrue();
    }
});

test('the Dev flag cannot be changed after creation regardless of the current actor', function () {
    $this->seed(RolePermissionSeeder::class);
    $responsable = createAdminUser('Responsable');
    $devActor = createDevUser();
    $dev = createDevUser();

    foreach ([null, $responsable, $devActor] as $actor) {
        if ($actor instanceof User) {
            $this->actingAs($actor);
        } else {
            $this->app['auth']->forgetGuards();
        }

        $dev->is_dev = false;

        expect(fn () => $dev->save())->toThrow(AuthorizationException::class);
        expect($dev->fresh()->is_dev)->toBeTrue();
    }
});

test('a non-Dev account cannot acquire the Dev flag after creation', function () {
    $this->seed(RolePermissionSeeder::class);
    $user = User::factory()->create(['is_dev' => false]);

    $user->is_dev = true;

    expect(fn () => $user->save())->toThrow(AuthorizationException::class);
    expect($user->fresh()->is_dev)->toBeFalse();
});

test('mass assignment cannot set the Dev flag', function () {
    $user = User::factory()->make(['is_dev' => false]);

    $user->fill(['is_dev' => true]);

    expect($user->is_dev)->toBeFalse();
});

test('removing the Dev role does not remove rights granted to a Dev account', function () {
    $this->seed(RolePermissionSeeder::class);
    $dev = createDevUser();

    $dev->removeRole('Dev');

    expect(Gate::forUser($dev)->allows('users.create'))->toBeTrue()
        ->and(Gate::forUser($dev)->allows('albums.delete'))->toBeTrue();
});

test('replacing the Dev role does not remove rights granted to a Dev account', function () {
    $this->seed(RolePermissionSeeder::class);
    $dev = createDevUser();

    $dev->syncRoles('Éditeur');

    expect(Gate::forUser($dev)->allows('users.create'))->toBeTrue()
        ->and(Gate::forUser($dev)->allows('albums.delete'))->toBeTrue();
});

test('Dev rights do not authorize deleting a Dev account', function () {
    $this->seed(RolePermissionSeeder::class);
    $dev = createDevUser();
    $otherDev = createDevUser();
    $regularUser = User::factory()->create();

    expect(Gate::forUser($dev)->allows('delete', $regularUser))->toBeTrue()
        ->and(Gate::forUser($dev)->allows('delete', $otherDev))->toBeFalse();
});

test('another account cannot change the Dev role through the user resource', function () {
    $this->seed(RolePermissionSeeder::class);
    $responsable = createAdminUser('Responsable');
    $dev = createDevUser();

    $this->actingAs($responsable);

    Livewire::test(EditUser::class, ['record' => $dev->getKey()])
        ->assertNotFound();

    expect($dev->fresh()->hasRole('Dev'))->toBeTrue()
        ->and($dev->fresh()->hasRole('Responsable'))->toBeFalse();
});

test('a provisional password blocks administration until changed through the profile', function () {
    $this->seed(RolePermissionSeeder::class);
    $responsable = createAdminUser('Responsable');
    $responsable->update(['must_change_password' => true]);

    $this->actingAs($responsable)
        ->get('/admin/events')
        ->assertRedirect('/admin/profile');

    $this->actingAs($responsable)
        ->get('/admin/profile')
        ->assertOk();

    Livewire::test(EditProfile::class)
        ->set('data.password', 'NewSecurePassword123!')
        ->set('data.passwordConfirmation', 'NewSecurePassword123!')
        ->set('data.currentPassword', 'password')
        ->call('save')
        ->assertHasNoErrors();

    expect($responsable->fresh()->must_change_password)->toBeFalse()
        ->and(password_verify('NewSecurePassword123!', $responsable->fresh()->password))->toBeTrue();

    $this->post('/admin/logout')->assertRedirect('/admin/login');
    $this->assertGuest();

    Livewire::test(FilamentLogin::class)
        ->set('data.email', $responsable->email)
        ->set('data.password', 'NewSecurePassword123!')
        ->call('authenticate')
        ->assertHasNoErrors();

    $this->assertAuthenticatedAs($responsable->fresh());
    $this->get('/admin/events')->assertOk();
});

test('a disabled account cannot sign in through the admin login form', function () {
    $this->seed(RolePermissionSeeder::class);
    $user = User::factory()->create(['is_active' => false]);

    Livewire::test(FilamentLogin::class)
        ->set('data.email', $user->email)
        ->set('data.password', 'password')
        ->call('authenticate')
        ->assertHasErrors('data.email');

    $this->assertGuest();
});

test('a Dev without app authentication can only access the required enrollment page', function () {
    $this->seed(RolePermissionSeeder::class);
    $dev = createDevUser();
    $setupUrl = '/admin/multi-factor-authentication/set-up';

    $this->actingAs($dev);

    foreach ([
        '/admin',
        '/admin/profile',
        '/admin/events',
        '/admin/events/create',
        '/admin/announcements',
        '/admin/sermons',
        '/admin/albums',
        '/admin/manage-settings',
        '/admin/users',
        '/admin/users/create',
    ] as $url) {
        $this->get($url)->assertRedirect($setupUrl);
    }

    $this->get($setupUrl)->assertOk();

    $dev->saveAppAuthenticationSecret(AppAuthentication::make()->generateSecret());

    $this->get('/admin')->assertOk();
});

test('a Dev who disables app authentication is redirected to enrollment on the next request', function () {
    $this->seed(RolePermissionSeeder::class);
    $dev = createDevUser();

    $dev->saveAppAuthenticationSecret(AppAuthentication::make()->generateSecret());
    $dev->saveAppAuthenticationSecret(null);

    $this->actingAs($dev);

    $this->get('/admin')
        ->assertRedirect('/admin/multi-factor-authentication/set-up');
});

test('an unenrolled Dev can access enrollment and logout', function () {
    $this->seed(RolePermissionSeeder::class);
    $dev = createDevUser();

    $this->actingAs($dev);
    $this->get('/admin/multi-factor-authentication/set-up')->assertOk();

    $this->post('/admin/logout')
        ->assertRedirect('/admin/login');

    $this->assertGuest();
});

test('an unenrolled Dev can make Livewire requests from the enrollment page', function () {
    $this->seed(RolePermissionSeeder::class);
    $dev = createDevUser();

    $this->actingAs($dev);
    $page = $this->get('/admin/multi-factor-authentication/set-up')->assertOk();
    preg_match('/wire:snapshot="([^"]+)"/', $page->getContent(), $snapshotMatches);
    $this->assertArrayHasKey(1, $snapshotMatches);

    $this->postJson(app('livewire')->getUpdateUri(), [
        'components' => [[
            'snapshot' => html_entity_decode($snapshotMatches[1], ENT_QUOTES | ENT_HTML5),
            'updates' => [],
            'calls' => [['method' => '$refresh', 'params' => []]],
        ]],
    ], ['X-Livewire' => 'true'])->assertOk();
});

test('non-Dev roles can access the profile and opt into app authentication', function () {
    $this->seed(RolePermissionSeeder::class);
    $appAuthentication = AppAuthentication::make()->recoverable();

    foreach (['Responsable', 'Éditeur', 'Photographe'] as $role) {
        $user = createAdminUser($role);

        $this->actingAs($user)
            ->get('/admin/profile')
            ->assertOk()
            ->assertSeeText(__('filament-panels::auth/pages/edit-profile.multi_factor_authentication.label'))
            ->assertSeeText(__('filament-panels::auth/multi-factor/app/actions/set-up.label'));

        $recoveryCodes = $appAuthentication->generateRecoveryCodes();
        $appAuthentication->saveRecoveryCodes($user, $recoveryCodes);

        expect($appAuthentication->getRecoveryCodes($user))
            ->toHaveCount($appAuthentication->getRecoveryCodeCount());
    }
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

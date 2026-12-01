<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $sections = ['events', 'announcements', 'sermons', 'albums', 'photos', 'settings', 'users'];
        $actions = ['view', 'create', 'update', 'delete'];

        foreach ($sections as $section) {
            foreach ($actions as $action) {
                Permission::findOrCreate("{$section}.{$action}", 'web');
            }
        }

        $dev = Role::findOrCreate('Dev', 'web');
        $responsable = Role::findOrCreate('Responsable', 'web');
        $editeur = Role::findOrCreate('Éditeur', 'web');
        $photographe = Role::findOrCreate('Photographe', 'web');

        $dev->syncPermissions(Permission::all());
        $responsable->syncPermissions(Permission::all());
        $editeur->syncPermissions(Permission::all()->whereIn('name', [
            'events.view', 'events.create', 'events.update', 'events.delete',
            'announcements.view', 'announcements.create', 'announcements.update', 'announcements.delete',
            'sermons.view', 'sermons.create', 'sermons.update', 'sermons.delete',
        ]));
        $photographe->syncPermissions(Permission::all()->whereIn('name', [
            'albums.view', 'albums.create', 'albums.update', 'albums.delete',
            'photos.view', 'photos.create', 'photos.update', 'photos.delete',
        ]));
    }
}

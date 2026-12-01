<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $role = $data['role'] ?? null;
        $permissions = $data['permissions'] ?? [];
        unset($data['role'], $data['permissions']);

        abort_unless(auth()->user()->can('users.create'), 403);

        if ($role === 'Dev' && ! auth()->user()->is_dev) {
            abort(403);
        }

        foreach ($permissions as $permission) {
            abort_unless(auth()->user()->is_dev || auth()->user()->can($permission), 403);
        }

        $this->formRole = $role;
        $this->formPermissions = $permissions;

        $data['must_change_password'] = true;

        return $data;
    }

    protected ?string $formRole = null;

    protected array $formPermissions = [];

    protected function afterCreate(): void
    {
        if (isset($this->formRole) && is_string($this->formRole)) {
            $this->getRecord()->syncRoles([$this->formRole]);
        }

        $this->getRecord()->syncPermissions($this->formPermissions);
    }
}

<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected ?string $formRole = null;

    protected array $formPermissions = [];

    protected function mutateRecordDataUsing(array $data): array
    {
        $record = $this->getRecord();
        $data['role'] = $record->roles()->value('name');
        $data['permissions'] = $record->permissions()->pluck('name')->all();

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $record = $this->getRecord();

        if ($record->is_dev && ! auth()->user()->is_dev) {
            abort(403);
        }

        $role = $data['role'] ?? null;
        $permissions = $data['permissions'] ?? [];
        unset($data['role'], $data['permissions']);

        if ($record->is(auth()->user())) {
            $currentRole = $record->roles()->value('name');
            $currentPermissions = $record->permissions()->pluck('name')->sort()->values()->all();

            sort($permissions);

            if ($role !== $currentRole || $permissions !== $currentPermissions) {
                abort(403);
            }
        }

        if ($role === 'Dev' && ! auth()->user()->is_dev) {
            abort(403);
        }

        foreach ($permissions as $permission) {
            abort_unless(auth()->user()->is_dev || auth()->user()->can($permission), 403);
        }

        if ($record->is_dev && $data['is_active'] !== true) {
            abort(403);
        }

        if ($record->is_dev) {
            $data['is_dev'] = true;
        }

        $this->formRole = $role;
        $this->formPermissions = $permissions;

        return $data;
    }

    protected function afterSave(): void
    {
        $record = $this->getRecord();

        if ($this->formRole) {
            $record->syncRoles([$this->formRole]);
        }

        $record->syncPermissions($this->formPermissions);
    }
}

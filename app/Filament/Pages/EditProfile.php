<?php

namespace App\Filament\Pages;

use Filament\Auth\Pages\EditProfile as BaseEditProfile;

class EditProfile extends BaseEditProfile
{
    public function save(): void
    {
        $passwordWasChanged = filled($this->data['password'] ?? null);

        parent::save();

        if ($passwordWasChanged && auth()->check()) {
            auth()->user()->update(['must_change_password' => false]);
        }
    }
}

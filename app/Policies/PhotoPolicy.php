<?php

namespace App\Policies;

use App\Models\Photo;
use App\Models\User;

class PhotoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('photos.view');
    }

    public function view(User $user, Photo $photo): bool
    {
        return $user->can('photos.view');
    }

    public function create(User $user): bool
    {
        return $user->can('photos.create');
    }

    public function update(User $user, Photo $photo): bool
    {
        return $user->can('photos.update');
    }

    public function delete(User $user, Photo $photo): bool
    {
        return $user->can('photos.delete');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('photos.delete');
    }
}

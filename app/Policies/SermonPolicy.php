<?php

namespace App\Policies;

use App\Models\Sermon;
use App\Models\User;

class SermonPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('sermons.view');
    }

    public function view(User $user, Sermon $sermon): bool
    {
        return $user->can('sermons.view');
    }

    public function create(User $user): bool
    {
        return $user->can('sermons.create');
    }

    public function update(User $user, Sermon $sermon): bool
    {
        return $user->can('sermons.update');
    }

    public function delete(User $user, Sermon $sermon): bool
    {
        return $user->can('sermons.delete');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('sermons.delete');
    }
}

<?php

namespace App\Policies\V1;

use App\Models\User;
use App\Permissions\V1\Abilities;

class UserPolicy
{
    // May the manager create a user?
    public function store(User $user): bool
    {
        return $user->tokenCan(Abilities::CreateUser);
    }

    // May the manager update a user (PATCH)?
    public function update(User $user, User $model): bool
    {
        return $user->tokenCan(Abilities::UpdateUser);
    }

    // May the manager replace a user (PUT)?
    public function replace(User $user, User $model): bool
    {
        return $user->tokenCan(Abilities::ReplaceUser);
    }

    // May the manager delete a user?
    public function delete(User $user, User $model): bool
    {
        return $user->tokenCan(Abilities::DeleteUser);
    }
}

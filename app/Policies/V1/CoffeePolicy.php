<?php

namespace App\Policies\V1;

use App\Models\Coffee;
use App\Models\User;
use App\Permissions\V1\Abilities;

class CoffeePolicy
{
    public function store(User $user): bool
    {
        return $user->tokenCan(Abilities::CreateCoffee)
            || $user->tokenCan(Abilities::CreateOwnCoffee);
    }

    public function update(User $user, Coffee $coffee): bool
    {
        if ($user->tokenCan(Abilities::UpdateCoffee)) {
            return true;
        }

        return $user->tokenCan(Abilities::UpdateOwnCoffee)
            && (int) $user->id === (int) $coffee->user_id;
    }

    public function replace(User $user, Coffee $coffee): bool
    {
        return $user->tokenCan(Abilities::ReplaceCoffee);
    }

    public function delete(User $user, Coffee $coffee): bool
    {
        if ($user->tokenCan(Abilities::DeleteCoffee)) {
            return true;
        }

        return $user->tokenCan(Abilities::DeleteOwnCoffee)
            && (int) $user->id === (int) $coffee->user_id;
    }
}

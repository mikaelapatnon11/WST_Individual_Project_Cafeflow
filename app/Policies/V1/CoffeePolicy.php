<?php

namespace App\Policies\V1;

use App\Models\Coffee;
use App\Models\User;
use App\Permissions\V1\Abilities;

class CoffeePolicy
{
    /**
     * Can this user create coffee records?
     */
    public function store(User $user): bool
    {
        return $user->tokenCan(Abilities::CreateCoffee)
            || $user->tokenCan(Abilities::CreateOwnCoffee);
    }

    /**
     * Can this user update this coffee record?
     */
    public function update(User $user, Coffee $coffee): bool
    {
        if ($user->tokenCan(Abilities::UpdateCoffee)) {
            return true;
        }

        if ($user->tokenCan(Abilities::UpdateOwnCoffee)) {
            return (int) $user->id === (int) $coffee->user_id;
        }

        return false;
    }

    /**
     * Can this user replace this coffee record?
     */
   public function replace(User $user, Coffee $coffee): bool
{
    return $user->tokenCan(Abilities::ReplaceCoffee);
}

    /**
     * Can this user delete this coffee record?
     */
    public function delete(User $user, Coffee $coffee): bool
    {
        if ($user->tokenCan(Abilities::DeleteCoffee)) {
            return true;
        }

        if ($user->tokenCan(Abilities::DeleteOwnCoffee)) {
            return (int) $user->id === (int) $coffee->user_id;
        }

        return false;
    }
}

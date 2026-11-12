<?php

namespace App\Policies\V1;

use App\Models\Coffee;
use App\Models\User;

class CoffeePolicy
{
    /**
     * Only the owner may update the coffee.
     */
    public function update(User $user, Coffee $coffee): bool
    {
        return $user->id === $coffee->user_id;
    }
}

<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\CoffeeFilter;
use App\Http\Resources\V1\CoffeeResource;
use App\Models\Coffee;
use App\Models\User;

/**
 * Coffees that belong to one user: /api/v1/users/{user}/coffees
 */
class UserCoffeesController extends APIController
{
    /**
     * GET /api/v1/users/{user}/coffees
     *
     * Lists only this user's coffees. All CoffeeFilter parameters work here too.
     */
    public function index(User $user, CoffeeFilter $filters)
    {
        return CoffeeResource::collection(
            Coffee::where('user_id', $user->id)
                ->filter($filters)
                ->paginate()
        );
    }
}
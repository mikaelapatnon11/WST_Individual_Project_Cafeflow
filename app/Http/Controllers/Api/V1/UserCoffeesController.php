<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\CoffeeFilter;
use App\Http\Resources\V1\CoffeeResource;
use App\Models\Coffee;
use App\Models\User;

class UserCoffeesController extends APIController
{
    /**
     * GET /api/v1/users/{user}/coffees
     * Lists only this user's coffees.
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

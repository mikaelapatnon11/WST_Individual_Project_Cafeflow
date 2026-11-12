<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\User;
use App\Models\Coffee;
use App\Http\Filters\V1\CoffeeFilter;
use App\Http\Resources\V1\CoffeeResource;
use App\Http\Requests\Api\V1\StoreCoffeeRequest;
use App\Http\Requests\Api\V1\ReplaceCoffeeRequest;
use App\Http\Requests\Api\V1\UpdateCoffeeRequest;

class UserCoffeesController extends APIController
{
    /**
     * GET /api/v1/users/{user}/coffees
     */
    public function index(User $user, CoffeeFilter $filters)
    {
        return CoffeeResource::collection(
            $user->coffees()->filter($filters)->paginate()
        );
    }

    /**
     * POST /api/v1/users/{user}/coffees
     */
    public function store(StoreCoffeeRequest $request, User $user)
    {
        if ($this->isAble('store', Coffee::class)) {
            $coffee = $user->coffees()->create(
                $request->mappedAttributes()
            );

            return new CoffeeResource($coffee);
        }

        return $this->notAuthorized(
            'You are not authorized to create that resource.'
        );
    }

    /**
     * PUT /api/v1/users/{user}/coffees/{coffee}
     */
    public function replace(
        ReplaceCoffeeRequest $request,
        User $user,
        Coffee $coffee
    ) {
        if ($this->isAble('replace', $coffee)) {
            $coffee->update($request->mappedAttributes());

            return new CoffeeResource($coffee);
        }

        return $this->notAuthorized(
            'You are not authorized to replace that resource.'
        );
    }

    /**
     * PATCH /api/v1/users/{user}/coffees/{coffee}
     */
    public function update(
        UpdateCoffeeRequest $request,
        User $user,
        Coffee $coffee
    ) {
        if ($this->isAble('update', $coffee)) {
            $coffee->update($request->mappedAttributes());

            return new CoffeeResource($coffee);
        }

        return $this->notAuthorized(
            'You are not authorized to update that resource.'
        );
    }

    /**
     * DELETE /api/v1/users/{user}/coffees/{coffee}
     */
    public function destroy(User $user, Coffee $coffee)
    {
        if ($this->isAble('delete', $coffee)) {
            $coffee->delete();

            return $this->ok('Coffee successfully deleted');
        }

        return $this->notAuthorized(
            'You are not authorized to delete that resource.'
        );
    }
}

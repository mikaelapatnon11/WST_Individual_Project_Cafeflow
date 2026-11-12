<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\AuthorFilter;
use App\Http\Requests\Api\V1\ReplaceUserRequest;
use App\Http\Requests\Api\V1\StoreUserRequest;
use App\Http\Requests\Api\V1\UpdateUserRequest;
use App\Http\Resources\V1\UserResource;
use App\Models\User;

/**
 * User management for managers:
 * list, create, show, replace, update and delete users.
 */
class UserController extends APIController
{
    /**
     * GET /api/v1/users
     * Lists every user with filtering and pagination.
     */
    public function index(AuthorFilter $filters)
    {
        return UserResource::collection(
            User::filter($filters)->paginate()
        );
    }

    /**
     * POST /api/v1/users
     * Creates a user. Requires user:create ability.
     */
    public function store(StoreUserRequest $request)
    {
        if ($this->isAble('store', User::class)) {
            return new UserResource(
                User::create($request->mappedAttributes())
            );
        }

        return $this->notAuthorized(
            'You are not authorized to create that resource.'
        );
    }

    /**
     * GET /api/v1/users/{user}
     * Shows one user. ?include=coffees loads their coffee records.
     */
    public function show(User $user)
    {
        if ($this->include('coffees')) {
            return new UserResource($user->load('coffees'));
        }

        return new UserResource($user);
    }

    /**
     * PATCH /api/v1/users/{user}
     * Updates only the submitted fields.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        if ($this->isAble('update', $user)) {
            $user->update($request->mappedAttributes());

            return new UserResource($user);
        }

        return $this->notAuthorized(
            'You are not authorized to update that resource.'
        );
    }

    /**
     * PUT /api/v1/users/{user}
     * Replaces the entire user record.
     */
    public function replace(ReplaceUserRequest $request, User $user)
    {
        if ($this->isAble('replace', $user)) {
            $user->update($request->mappedAttributes());

            return new UserResource($user);
        }

        return $this->notAuthorized(
            'You are not authorized to replace that resource.'
        );
    }

    /**
     * DELETE /api/v1/users/{user}
     * Deletes a user.
     */
    public function destroy(User $user)
    {
        if ($this->isAble('delete', $user)) {
            $user->delete();

            return $this->ok('User successfully deleted');
        }

        return $this->notAuthorized(
            'You are not authorized to delete that resource.'
        );
    }
}

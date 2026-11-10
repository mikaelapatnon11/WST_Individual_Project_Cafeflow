<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\V1\UserResource;
use App\Models\User;

/**
 * Read-only view of the users who have written coffees (the "authors").
 */
class AuthorsController extends APIController
{
    /**
     * GET /api/v1/authors
     */
    public function index()
    {
        // ?include=coffees: load each author's coffees in one extra query
        if ($this->include('coffees')) {
            return UserResource::collection(
                User::has('coffees')->with('coffees')->paginate()
            );
        }

        return UserResource::collection(
            User::has('coffees')->paginate()
        );
    }

    /**
     * GET /api/v1/authors/{author}
     */
    public function show(User $author)
    {
        // ?include=coffees: load this author's coffees
        if ($this->include('coffees')) {
            return new UserResource($author->load('coffees'));
        }

        return new UserResource($author);
    }
}
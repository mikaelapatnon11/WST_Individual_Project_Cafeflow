<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\APIController;
use App\Http\Resources\V1\UserResource;
use App\Http\Filters\V1\AuthorFilter;
use App\Models\User;

class AuthorsController extends APIController
{
    public function index(AuthorFilter $filters)
    {
        return UserResource::collection(
            User::has('coffees')
                ->filter($filters)
                ->paginate(15)
        );
    }

    public function show(User $author)
    {
        if (request()->has('include')) {
            if (str_contains(request()->query('include'), 'coffees')) {
                $author->load('coffees');
            }
        }

        return new UserResource($author);
    }
}

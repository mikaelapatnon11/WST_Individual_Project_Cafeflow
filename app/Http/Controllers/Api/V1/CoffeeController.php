<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Coffee;
use App\Http\Resources\V1\CoffeeResource;

class CoffeeController extends APIController
{
    /**
     * GET /api/v1/coffees
     */
    public function index()
    {
        // ?include=author: eager load the authors in one extra query
        if ($this->include('author')) {
            return CoffeeResource::collection(
                Coffee::with('author')->paginate()
            );
        }

        return CoffeeResource::collection(Coffee::paginate());
    }

    /**
     * GET /api/v1/coffees/{coffee}
     */
    public function show(Coffee $coffee)
    {
        // ?include=author: load the author of this coffee
        if ($this->include('author')) {
            return new CoffeeResource($coffee->load('author'));
        }

        return new CoffeeResource($coffee);
    }
}
<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Coffee;
use App\Http\Resources\V1\CoffeeResource;

class CoffeeController extends Controller
{
    /**
     * GET /api/v1/coffees
     * Returns a paginated list (15 per page). Each coffee is transformed by CoffeeResource.
     */
    public function index()
    {
        return CoffeeResource::collection(Coffee::paginate(15));
    }

    /**
     * GET /api/v1/coffees/{coffee}
     * Returns one coffee. Laravel loads it from the URL (route model binding)
     * and answers 404 by itself when it does not exist.
     */
    public function show(Coffee $coffee)
    {
        return new CoffeeResource($coffee);
    }
}
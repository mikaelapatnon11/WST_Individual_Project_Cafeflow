<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Coffee;
use App\Http\Resources\V1\CoffeeResource;
use App\Http\Filters\V1\CoffeeFilter;
use Illuminate\Database\Eloquent\Builder;

class CoffeeController extends APIController
{
    /**
     * GET /api/v1/coffees
     *
     * Returns a paginated list (15 per page).
     * Each coffee is transformed by CoffeeResource.
     */
    public function index(CoffeeFilter $filters)
    {
        // Apply the filters from the URL (?status=A, ?coffee=*, 
        // ?include=author ...)
        return CoffeeResource::collection(
            Coffee::filter($filters)->paginate()
        );
    }

    /**
     * GET /api/v1/coffees/{coffee}
     *
     * Returns one coffee.
     */
    public function show(Coffee $coffee)
    {
        return new CoffeeResource($coffee);
    }

    public function scopeFilter(Builder $builder,CoffeeFilter $filters): Builder 
    {
        return $filters->apply($builder);
    }   
}
<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Coffee;
use App\Http\Resources\V1\CoffeeResource;
use App\Http\Filters\V1\CoffeeFilter;
use App\Http\Requests\Api\V1\StoreCoffeeRequest;
use App\Http\Requests\Api\V1\ReplaceCoffeeRequest;
use App\Http\Requests\Api\V1\UpdateCoffeeRequest;

class CoffeeController extends APIController
{
    // GET /api/v1/coffee
    public function index(CoffeeFilter $filters)
    {
        return CoffeeResource::collection(
            Coffee::filter($filters)->paginate()
        );
    }

    // GET /api/v1/coffee/{coffee}
    public function show(Coffee $coffee)
    {
        return new CoffeeResource($coffee);
    }

    // POST /api/v1/coffee
    public function store(StoreCoffeeRequest $request)
    {
        return new CoffeeResource(
            Coffee::create($request->mappedAttributes())
        );
    }

    public function destroy(Coffee $coffee)
    {
         $coffee->delete();

        return $this->ok('Coffee successfully deleted');
    }

    public function replace(ReplaceCoffeeRequest $request, Coffee $coffee)
    {
        $coffee->update($request->mappedAttributes());

        return new CoffeeResource($coffee);
    }


    /**
 * PATCH /api/v1/coffee/{coffee}
 *
 * Updates only the fields sent,
 * but only if the policy allows it.
 */
    public function update(
         UpdateCoffeeRequest $request,
            Coffee $coffee
    ) {
    // Ask CoffeePolicy: update()
    if ($this->isAble('update', $coffee)) {

        $coffee->update($request->mappedAttributes());

        return new CoffeeResource($coffee);
    }

    return $this->notAuthorized(
        'You are not authorized to update that resource.'
    );
}

}
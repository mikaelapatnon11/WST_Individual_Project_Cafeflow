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
    /**
     * GET /api/v1/coffee
     * List coffees with filtering and pagination.
     */
    public function index(CoffeeFilter $filters)
    {
        return CoffeeResource::collection(
            Coffee::filter($filters)->paginate()
        );
    }

    /**
     * GET /api/v1/coffee/{coffee}
     * Show one coffee.
     */
    public function show(Coffee $coffee)
    {
        if ($this->include('user')) {
            return new CoffeeResource($coffee->load('author'));
        }

        return new CoffeeResource($coffee);
    }

    /**
     * POST /api/v1/coffee
     * Create a coffee record.
     */
    public function store(StoreCoffeeRequest $request)
    {
        if ($this->isAble('store', Coffee::class)) {
            return new CoffeeResource(
                Coffee::create($request->mappedAttributes())
            );
        }

        return $this->notAuthorized(
            'You are not authorized to create that resource.'
        );
    }

    /**
     * DELETE /api/v1/coffee/{coffee}
     * Delete a coffee record.
     */
    public function destroy(Coffee $coffee)
    {
        if ($this->isAble('delete', $coffee)) {
            $coffee->delete();

            return $this->ok('Coffee successfully deleted');
        }

        return $this->notAuthorized(
            'You are not authorized to delete that resource.'
        );
    }

    /**
     * PUT /api/v1/coffee/{coffee}
     * Replace the entire coffee record.
     */
    public function replace(
        ReplaceCoffeeRequest $request,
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
     * PATCH /api/v1/coffee/{coffee}
     * Update selected coffee fields.
     */
    public function update(
        UpdateCoffeeRequest $request,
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
}

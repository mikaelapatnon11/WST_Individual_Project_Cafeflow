<?php

namespace App\Http\Requests\Api\V1;

/**
 * Validates the body of POST /coffee and POST /users/{user}/coffee.
 */
class StoreCoffeeRequest extends BaseCoffeeRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
{
    $userIdAttr = $this->routeIs('coffee.store')
        ? 'data.relationships.user.data.id'
        : 'user';

    return [
        'data' => 'required|array',
        'data.attributes' => 'required|array',
        'data.attributes.coffee' => 'required|string',
        'data.attributes.description' => 'required|string',
        'data.attributes.status' => 'required|string|in:A,C,H,X',
        $userIdAttr => 'required|integer|exists:users,id',
    ];
}

    protected function prepareForValidation(): void
    {
        if ($this->routeIs('users.coffee.store')) {
            $this->merge([
                'user' => $this->route('user')->getKey(),
            ]);
        }
    }
}

<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;

class StoreCoffeeRequest extends BaseCoffeeRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Where the author ID comes from
        $userIdAttr = $this->routeIs('coffee.store')
            ? 'data.relationships.user.data.id'
            : 'user';

        $user = $this->user();

        $userRule = 'required|integer|exists:users,id';

        $rules = [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.coffee' => 'required|string',
            'data.attributes.description' => 'required|string',
            'data.attributes.status' => 'required|string|in:A,C,H,X',

            // Default: author must be the logged-in user
            $userIdAttr => $user
                ? $userRule . '|size:' . $user->id
                : $userRule,
        ];

        // Managers may create coffee records for other users
        if ($user?->isManager) {
            $rules[$userIdAttr] = $userRule;
        }

        return $rules;
    }

    protected function prepareForValidation(): void
    {
        if ($this->routeIs('users.coffees.store')) {
            $this->merge([
                'user' => $this->route('user')->getKey(),
            ]);
        }
    }
}
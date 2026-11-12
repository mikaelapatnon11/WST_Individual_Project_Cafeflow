<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;

class StoreCoffeeRequest extends BaseCoffeeRequest
{
    public function rules(): array
    {
        $userIdAttr = $this->route('user')
            ? 'data.relationships.user.data.id'
            : 'data.relationships.user.data.id';

        $rules = [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.coffee' => 'required|string',
            'data.attributes.description' => 'required|string',
            'data.attributes.status' => 'required|string|in:A,C,H,X',
            $userIdAttr => 'required|integer|exists:users,id',
        ];

        // Regular users may only create coffee records for themselves.
        $user = $this->user();

        if ($user && $user->tokenCan(Abilities::CreateOwnCoffee)) {
            $rules[$userIdAttr] .= '|size:' . $user->id;
        }

        return $rules;
    }
}

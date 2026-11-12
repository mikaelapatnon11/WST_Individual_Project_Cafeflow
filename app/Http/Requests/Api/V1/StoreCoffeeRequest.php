<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;


class StoreCoffeeRequest extends BaseCoffeeRequest
{
    public function rules(): array
{
    $userIdAttr = 'data.relationships.user.data.id';

    $user = $this->user();

    $userRule = 'required|integer|exists:users,id';

    $rules = [
        'data' => 'required|array',
        'data.attributes' => 'required|array',
        'data.attributes.coffee' => 'required|string',
        'data.attributes.description' => 'required|string',
        'data.attributes.status' => 'required|string|in:A,C,H,X',

        // Default: the author must be the logged-in user
        $userIdAttr => $userRule . '|size:' . $user->id,
    ];

    // Only managers with the broad ability can create for another user
    if ($user->tokenCan(Abilities::CreateCoffee)) {
        $rules[$userIdAttr] = $userRule;
    }

    return $rules;
}

protected function prepareForValidation(): void
{
    $user = $this->route('user');

    $userId = is_object($user) ? $user->id : $user;

    $data = $this->input('data', []);

    $relationships = $data['relationships'] ?? [];

    $relationships['user']['data']['id'] = $userId;

    $data['relationships'] = $relationships;

    $this->merge([
        'data' => $data,
    ]);
}

    
}

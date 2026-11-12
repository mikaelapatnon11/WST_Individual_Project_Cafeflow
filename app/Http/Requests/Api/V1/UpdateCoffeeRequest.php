<?php

namespace App\Http\Requests\Api\V1;
use App\Permissions\V1\Abilities;

/**
 * Validates the body of PATCH /coffee/{coffee}:
 * only the fields sent are checked.
 */
class UpdateCoffeeRequest extends BaseCoffeeRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for updating coffee.
     * "sometimes" means validate only when the field is sent.
     */
    
    public function rules(): array
    {
        $rules = [
         'data.attributes.coffee' => 'sometimes|string',
         'data.attributes.description' => 'sometimes|string',
         'data.attributes.status' => 'sometimes|string|in:A,C,H,X',
         'data.relationships.user.data.id' => 'sometimes|integer|exists:users,id',
     ];

         // Regular users who can only update their own coffee
     // cannot change the coffee's owner.
             if ($this->user()->tokenCan(Abilities::UpdateOwnCoffee)) {
              $rules['data.relationships.user.data.id'] = 'prohibited';
    }

            return $rules;
}

}

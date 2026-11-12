<?php

namespace App\Http\Requests\Api\V1;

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
        return [
            'data' => 'required|array',
            'data.attributes' => 'required|array',

            'data.attributes.coffee' => 'sometimes|string',
            'data.attributes.description' => 'sometimes|string',
            'data.attributes.status' => 'sometimes|string|in:A,C,H,X',

            'data.relationships.user.data.id' =>
                'sometimes|integer|exists:users,id',
        ];
    }
}

<?php

namespace App\Http\Requests\Api\V1;

class ReplaceCoffeeRequest extends BaseCoffeeRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * PUT replaces the whole coffee resource,
     * so every field is required.
     */
    public function rules(): array
    {
        return [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.coffee' => 'required|string',
            'data.attributes.description' => 'required|string',
            'data.attributes.status' => 'required|string|in:A,C,H,X',
            'data.relationships' => 'required|array',
            'data.relationships.user' => 'required|array',
            'data.relationships.user.data' => 'required|array',
            'data.relationships.user.data.id' => 'required|integer|exists:users,id',
        ];
    }
}

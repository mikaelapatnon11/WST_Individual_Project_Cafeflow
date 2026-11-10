<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transforms a Coffee model into the JSON structure our API returns.
 */
class CoffeeResource extends JsonResource
{
    /**
     * Build the array that becomes the JSON response.
     */
    public function toArray(Request $request): array
    {
        return [
            // What kind of object this is
            'type' => 'coffee',
            'id' => $this->id,

            // The coffee's own fields, renamed to camelCase for the client
            'attributes' => [
                'coffee' => $this->coffee,

                // Shown on the detail page only; hidden on the list endpoints
                'description' => $this->when(
                    ! $request->routeIs(['coffees.index', 'authors.coffees.index']),
                    $this->description
                ),

                'status' => $this->status,
                'createdAt' => $this->created_at,
                'updatedAt' => $this->updated_at,
            ],

            // Related objects: for now only the id of the author
            'relationships' => [
                'author' => [
                    'data' => [
                        'type' => 'user',
                        'id' => $this->user_id,
                    ],
                    // Link to the author's own endpoint
                    'links' => [
                        'self' => route('authors.show', ['author' => $this->user_id]),
                    ],
                ],
            ],

            // The author object, present only when requested with ?include=author
            'includes' => new UserResource($this->whenLoaded('author')),

            // Link to this coffee
            'links' => [
                'self' => route('coffees.show', ['coffee' => $this->id]),
            ],
        ];
    }
}
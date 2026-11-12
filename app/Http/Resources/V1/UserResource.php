<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'type' => 'user',
            'id' => $this->id,

            'attributes' => [
                'name' => $this->name,
                'email' => $this->email,

                // True for managers, false for regular users
                'isManager' => (bool) $this->is_manager,

                // These fields appear on the authors and users endpoints
                $this->mergeWhen(
                    $request->routeIs('authors.*', 'users.*'),
                    [
                        'emailVerifiedAt' => $this->email_verified_at,
                        'createdAt' => $this->created_at,
                        'updatedAt' => $this->updated_at,
                    ]
                ),
            ],

            // Coffee records appear only when requested with ?include=coffees
            'includes' => CoffeeResource::collection(
                $this->whenLoaded('coffees')
            ),

            // Link to this user
            'links' => [
                'self' => route('users.show', ['user' => $this->id]),
            ],
        ];
    }
}

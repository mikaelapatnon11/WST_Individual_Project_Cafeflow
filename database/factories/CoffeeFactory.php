<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Builds fake Coffee rows for seeding and testing.
 *
 * @extends Factory<\App\Models\Coffee>
 */
class CoffeeFactory extends Factory
{
    /**
     * The default values of one fake coffee.
     */
    public function definition(): array
    {
        return [
            // Three random words as the coffee name
            'coffee' => fake()->words(3, true),

            // A random paragraph as the description
            'description' => fake()->paragraph(),

            // One of the four allowed status codes
            'status' => fake()->randomElement(['A', 'C', 'H', 'X']),

            // Creates a user for the coffee
            'user_id' => User::factory(),
        ];
    }
}
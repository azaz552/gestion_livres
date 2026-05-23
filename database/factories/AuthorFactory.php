<?php

namespace Database\Factories;

use App\Models\Author;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Author>
 */
class AuthorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
        public function definition()
    {
        return [
            'name' => fake()->name(),
            'biography' => fake()->text(),
            'birth_date' => fake()->date(),
            'nationality' => fake()->country(),
        ];
    }
}

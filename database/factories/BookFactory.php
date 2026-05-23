<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
{
    return [
        'title' => fake()->sentence(),
        'description' => fake()->text(),
        'image' => null,
        'isbn' => fake()->unique()->isbn13(),
        'published_at' => fake()->date(),
        'pages' => fake()->numberBetween(50, 1000),
    ];
}
}

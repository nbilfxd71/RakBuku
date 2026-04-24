<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Category;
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
    public function definition(): array
    {
        return [
            'title' => fake()->title(),
            'author' => fake()->name(),
            'isbn' => fake()->isbn13(),
            'publisher' => fake()->company(),
            'publication_year' => fake()->year(),
            'description' => fake()->paragraph(),
            'category_id' => Category::factory(),
            'total_quantity' => fake()->numberBetween(5, 20),
            'available_quantity' => fake()->numberBetween(1, 15),
        ];
    }
}

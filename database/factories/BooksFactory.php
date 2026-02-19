<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Books>
 */
class BooksFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(),
            'description' => $this->faker->sentence(),
            'ISBN' => $this->faker->isbn13(),
            'total_copies' => $this->faker->numberBetween(1, 10),
            'available_copies' => fn ($attributes) => min($attributes['total_copies'], $this->faker->numberBetween(0, $attributes['total_copies'])),
            'is_available' => $this->faker->boolean(),
        ];
    }
}

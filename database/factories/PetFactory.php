<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pet>
 */
class PetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->firstName(),
            'species' => fake()->randomElement(['Kucing', 'Anjing']),
            'breed' => fake()->word(),
            'age' => fake()->numberBetween(1, 10),
            'description' => fake()->paragraph(),
            'image' => 'https://loremflickr.com/320/240/pet', // Gambar random hewan
            'status' => 'available',
        ];
    }
}

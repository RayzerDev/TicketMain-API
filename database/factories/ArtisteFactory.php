<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Artiste>
 */
class ArtisteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => $this->faker->name,
            'genre' => $this->faker->randomElement(['POP', 'ROCK', 'CLASSIQUE', 'RAP', 'FOLK', 'SPORTIF', 'COMEDIEN', 'VARIETE']),
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Lieu;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Evenement>
 */
class EvenementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $lieu = Lieu::factory()->create();
        return [
            'titre' => $this->faker->sentence(4),
            'description' => $this->faker->text,
            'date_event' => $this->faker->dateTimeBetween('now', '+1 year'),
            'lieu_id' => $lieu->id
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Evenement;
use App\Models\Lieu;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Evenement>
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
        $lieu = Lieu::inRandomOrder()->first();
        return [
            'titre' => $this->faker->sentence(4),
            'type' => $this->faker->randomElement(['THEATRE', 'CINEMA', 'CONCERT', 'FESTIVAL', 'COMPETITION']),
            'description' => $this->faker->text,
            'date_event' => $this->faker->dateTimeBetween('now', '+1 year'),
            'lieu_id' => $lieu->id
        ];
    }
}

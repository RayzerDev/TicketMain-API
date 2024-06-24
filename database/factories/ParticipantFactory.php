<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Participant>
 */
class ParticipantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'evenement_id' => $this->faker->numberBetween(1, 10),
            'artiste_id' => $this->faker->numberBetween(1, 10),
            'ordre' => $this->faker->numberBetween(1, 10),
        ];
    }
}

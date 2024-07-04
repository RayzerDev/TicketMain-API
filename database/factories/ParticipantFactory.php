<?php

namespace Database\Factories;

use App\Models\Artiste;
use App\Models\Evenement;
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
            'evenement_id' => Evenement::inRandomOrder()->first(),
            'artiste_id' => Artiste::inRandomOrder()->first(),
            'ordre' => $this->faker->numberBetween(1, 10),
        ];
    }
}

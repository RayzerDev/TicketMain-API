<?php

namespace Database\Factories;

use App\Models\Evenement;
use App\Models\Prix;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Prix>
 */
class PrixFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $evenement = Evenement::inRandomOrder()->first();
        return [
            'categorie' => $this->faker->word,
            'nombre' => $this->faker->randomNumber(2),
            'valeur' => $this->faker->randomFloat(2, 0, 999),
            'evenement_id' => $evenement->id,
        ];
    }
}

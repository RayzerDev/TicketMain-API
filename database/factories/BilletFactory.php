<?php

namespace Database\Factories;

use App\Models\Prix;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Billet>
 */
class BilletFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $prix = Prix::inRandomOrder()->first();
        $reservation = Reservation::inRandomOrder()->first();
        return [
            'quantite' => $this->faker->randomNumber(2),
            'prix_id' => $prix->id,
            'reservation_id' => $reservation->id,
        ];
    }
}

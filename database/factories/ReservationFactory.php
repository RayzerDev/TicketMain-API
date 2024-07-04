<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Evenement;
use App\Models\Client;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Reservation>
 */
class ReservationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $evenement = Evenement::inRandomOrder()->first();
        $client = Client::inRandomOrder()->first();

        return [
            'date_res' => $this->faker->dateTime(),
            'nb_billets' => $this->faker->randomNumber(2),
            'montant' => $this->faker->randomFloat(2, 0, 999),
            'statut' => $this->faker->randomElement(['EN_ATTENTE', 'PAYE', 'ANNULE', 'BILLET_EDITE']),
            'evenement_id' => $evenement->id,
            'client_id' => $client->id,
        ];
    }
}

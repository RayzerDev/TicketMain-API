<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Client>
 */
class ClientFactory extends Factory
{

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $defaultDomainName = "gmail.com";
        $nom = $this->faker->lastName;
        $prenom = $this->faker->firstName;
        $user = User::factory([
            'name' => sprintf("%s.%s", strtolower($nom), strtolower($prenom)[0]),
            'email' => sprintf("%s.%s@%s", strtolower($prenom), strtolower($nom), $defaultDomainName),
            'role' => User::ROLE_ACTIF,
            'email_verified_at' => now(),
            'password' => Hash::make("password"),
            'remember_token' => Str::random(10),
        ])->create();

        return [
            'nom' => $nom,
            'prenom' => $prenom,
            'adresse' => $this->faker->address,
            'code_postal' => $this->faker->randomNumber(5),
            'ville' => $this->faker->city,
            'user_id' => $user->id,
        ];
    }

}

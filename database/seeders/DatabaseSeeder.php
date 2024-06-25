<?php

namespace Database\Seeders;

use App\Models\Billet;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            UserSeeder::class,
            ClientSeeder::class,
            ArtisteSeeder::class,
            BilletSeeder::class,
            EvenementSeeder::class,
            LieuSeeder::class,
            ParticipantSeeder::class,
            PrixSeeder::class,
            ReservationSeeder::class,
        ]);
    }
}

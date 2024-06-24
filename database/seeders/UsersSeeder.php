<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        $defaultDomainName= "gmail.com";

        $users = array(
            array('name'=>"admin", 'role'=>User::ROLE_ADMIN, 'mdp'=>'password'),
            array('name'=>"gestionaire", 'role'=>User::ROLE_GESTIONNAIRE, 'mdp'=>'password'),
            array('name'=>"non_actif", 'role'=>User::ROLE_NON_ACTIF, 'mdp'=>'password'),
            array('name'=>"actif", 'role'=>User::ROLE_ACTIF, 'mdp'=>'password'));

        foreach ($users as $user) {
            User::factory([
                'name' => $user["name"],
                'email' => $user["name"] . "@" . $defaultDomainName,
                'role' => $user["role"],
                'email_verified_at' => now(),
                'password' => Hash::make($user['mdp']),
                'remember_token' => Str::random(10),
            ])->create();
        }
    }
}

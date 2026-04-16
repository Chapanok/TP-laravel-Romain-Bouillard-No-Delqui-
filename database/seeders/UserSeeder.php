<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Compte Admin
        User::create([
            'name'     => 'Admin BoatCare',
            'email'    => 'admin@boatcare.fr',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);

        // Moniteurs fixes
        User::create([
            'name'     => 'Jean Moniteur',
            'email'    => 'jean@boatcare.fr',
            'password' => Hash::make('password'),
            'is_admin' => false,
        ]);

        User::create([
            'name'     => 'Sophie Moniteur',
            'email'    => 'sophie@boatcare.fr',
            'password' => Hash::make('password'),
            'is_admin' => false,
        ]);

        // 3 moniteurs aléatoires
        User::factory(3)->create(['is_admin' => false]);
    }
}

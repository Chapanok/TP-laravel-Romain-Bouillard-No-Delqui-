<?php

namespace Database\Seeders;

use App\Models\Boat;
use Illuminate\Database\Seeder;

class BoatSeeder extends Seeder
{
    public function run(): void
    {
        $boats = [
            ['name' => 'Mistral', 'registration_number' => 'MA-001-AB', 'type' => 'Voilier',     'year' => 2015],
            ['name' => 'Neptune', 'registration_number' => 'MA-002-CD', 'type' => 'Vedette',     'year' => 2018],
            ['name' => 'Liberté', 'registration_number' => 'MA-003-EF', 'type' => 'Semi-rigide', 'year' => 2020],
            ['name' => 'Horizon', 'registration_number' => 'MA-004-GH', 'type' => 'Zodiac',      'year' => 2019],
            ['name' => 'Cap Horn','registration_number' => 'MA-005-IJ', 'type' => 'Catamaran',   'year' => 2017],
        ];

        foreach ($boats as $boat) {
            Boat::create($boat);
        }
    }
}

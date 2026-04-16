<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Maintenance;
use Illuminate\Database\Seeder;

class MaintenanceSeeder extends Seeder
{
    public function run(): void
    {
        $categoryIds = Category::pluck('id')->toArray();

        Maintenance::factory(25)->create()->each(function ($maintenance) use ($categoryIds) {
            // Associe 1 à 3 catégories aléatoires à chaque fiche
            $maintenance->categories()->sync(
                collect($categoryIds)->random(rand(1, 3))->toArray()
            );
        });
    }
}

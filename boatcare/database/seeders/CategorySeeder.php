<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Moteur',    'color' => '#dc3545'],
            ['name' => 'Coque',     'color' => '#0d6efd'],
            ['name' => 'Électricité', 'color' => '#ffc107'],
            ['name' => 'Sécurité',  'color' => '#fd7e14'],
            ['name' => 'Voilure',   'color' => '#0dcaf0'],
            ['name' => 'Hydraulique', 'color' => '#6f42c1'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}

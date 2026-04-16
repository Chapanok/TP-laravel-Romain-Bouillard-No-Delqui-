<?php

namespace Database\Factories;

use App\Models\Boat;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class MaintenanceFactory extends Factory
{
    public function definition(): array
    {
        $performedAt = fake()->dateTimeBetween('-2 years', 'now');

        return [
            'boat_id'      => Boat::inRandomOrder()->first()?->id ?? Boat::factory(),
            'user_id'      => User::where('is_admin', false)->inRandomOrder()->first()?->id ?? User::factory(),
            'title'        => fake()->randomElement([
                'Vidange moteur',
                'Vérification des feux de navigation',
                'Contrôle de la coque',
                'Remplacement des filtres',
                'Vérification du matériel de sécurité',
                'Nettoyage de la cale',
                'Contrôle de la batterie',
                'Vérification des amarres',
                'Inspection du gouvernail',
                'Contrôle des extincteurs',
            ]),
            'description'  => fake()->optional(0.7)->paragraph(),
            'status'       => fake()->randomElement(['done', 'done', 'done', 'pending', 'urgent']),
            'performed_at' => $performedAt,
            'next_due_at'  => fake()->optional(0.6)->dateTimeBetween($performedAt, '+1 year'),
        ];
    }
}

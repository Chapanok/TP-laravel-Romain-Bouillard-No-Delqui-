<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BoatFactory extends Factory
{
    public function definition(): array
    {
        $types = ['Voilier', 'Zodiac', 'Vedette', 'Semi-rigide', 'Catamaran', 'Kayak'];

        return [
            'name'                => fake()->randomElement(['Neptune', 'Horizon', 'Liberté', 'Mistral', 'Tramontane', 'Cap Horn'])
                                     . ' ' . fake()->numberBetween(1, 9),
            'registration_number' => strtoupper(fake()->bothify('??-###-??')),
            'type'                => fake()->randomElement($types),
            'year'                => fake()->numberBetween(2000, 2023),
            'notes'               => fake()->optional()->sentence(),
        ];
    }
}

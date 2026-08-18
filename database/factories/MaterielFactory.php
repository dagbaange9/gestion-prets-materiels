<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class MaterielFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::inRandomOrder()->first()?->id ?? Category::factory(),
            'nom' => fake()->word() . ' ' . fake()->randomElement(['Pro', 'X', 'Lite', '2024']),
            'description' => fake()->sentence(),
            'numero_serie' => strtoupper(fake()->unique()->bothify('SN-####-????')),
            'quantite_disponible' => fake()->numberBetween(0, 10),
            'etat' => fake()->randomElement(['disponible', 'disponible', 'disponible', 'maintenance', 'hors_service']),
        ];
    }

    public function disponible(): static
    {
        return $this->state(fn () => [
            'etat' => 'disponible',
            'quantite_disponible' => fake()->numberBetween(1, 10),
        ]);
    }
}
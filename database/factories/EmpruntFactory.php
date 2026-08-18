<?php

namespace Database\Factories;

use App\Models\Materiel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmpruntFactory extends Factory
{
    public function definition(): array
    {
        $dateEmprunt = fake()->dateTimeBetween('-2 months', 'now');
        $datePrevue = (clone $dateEmprunt)->modify('+' . fake()->numberBetween(3, 21) . ' days');
        $statut = fake()->randomElement(['en_cours', 'retourne']);

        return [
            'user_id' => User::where('role', 'employe')->inRandomOrder()->first()?->id ?? User::factory(),
            'materiel_id' => Materiel::inRandomOrder()->first()?->id ?? Materiel::factory(),
            'date_emprunt' => $dateEmprunt,
            'date_prevue_retour' => $datePrevue,
            'date_effective_retour' => $statut === 'retourne'
                ? fake()->dateTimeBetween($dateEmprunt, 'now')
                : null,
            'statut' => $statut,
        ];
    }

    public function retourne(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => 'retourne',
            'date_effective_retour' => fake()->dateTimeBetween($attributes['date_emprunt'] ?? '-1 month', 'now'),
        ]);
    }

    public function enCours(): static
    {
        return $this->state(fn () => [
            'statut' => 'en_cours',
            'date_effective_retour' => null,
        ]);
    }
}
<?php

namespace Database\Factories;

use App\Models\Owner;
use App\Models\Stadium;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OwnerEarning>
 */
class OwnerEarningFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $descriptions = [
            'Location terrain - match',
            'Réservation horaire standard',
            'Location événement privé',
            'Tournoi de quartier',
            'Match amical',
            'Réservation weekend premium',
            'Location soirée',
            'Académie football - séance',
            'Entraînement équipe',
        ];

        return [
            'owner_user_id' => Owner::factory(),
            'stadium_id' => Stadium::factory(),
            'amount' => fake()->randomElement([15000, 20000, 25000, 30000, 35000, 40000, 50000]), // in centimes (150-500 MAD)
            'description' => fake()->optional(0.8)->randomElement($descriptions),
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Owner;
use App\Models\Stadium;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OwnerExpense>
 */
class OwnerExpenseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $reasons = [
            'Entretien gazon synthétique',
            'Achat équipement (ballons, chasubles)',
            'Réparation éclairage',
            'Remplacement filets',
            'Traçage terrain',
            'Produits nettoyage',
            'Installation caméra sécurité',
            'Facture eau',
            'Facture électricité',
            'Salaire gardien',
            'Peinture vestiaires',
            'Réparation douches',
            'Achat bancs joueurs',
            'Entretien climatisation',
        ];

        $notes = [
            'Payé en espèces',
            'Facture disponible',
            'Urgent - réparation immédiate',
            'Paiement mensuel',
            'Intervention technicien',
            null,
        ];

        return [
            'owner_user_id' => Owner::factory(),
            'stadium_id' => Stadium::factory(),
            'amount' => fake()->numberBetween(5000, 100000), // 50-1000 MAD in centimes
            'reason' => fake()->randomElement($reasons),
            'note' => fake()->optional(0.5)->randomElement($notes),
        ];
    }
}

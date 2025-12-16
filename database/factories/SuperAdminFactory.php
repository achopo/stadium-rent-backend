<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SuperAdmin>
 */
class SuperAdminFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->verified(),
            'roles' => fake()->randomElements(
                [
                    'gerer_proprietaires',      // manage owners
                    'gerer_stades',             // manage stadiums
                    'gerer_paiements',          // manage payments
                    'voir_rapports',            // view reports
                    'gerer_utilisateurs',       // manage users
                    'parametres_systeme',       // system settings
                ],
                fake()->numberBetween(2, 6)
            ),
        ];
    }

    /**
     * Create with all roles.
     */
    public function allRoles(): static
    {
        return $this->state(fn(array $attributes) => [
            'roles' => [
                'gerer_proprietaires',
                'gerer_stades',
                'gerer_paiements',
                'voir_rapports',
                'gerer_utilisateurs',
                'parametres_systeme',
            ],
        ]);
    }
}

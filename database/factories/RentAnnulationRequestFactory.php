<?php

namespace Database\Factories;

use App\Models\Rent;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RentAnnulationRequest>
 */
class RentAnnulationRequestFactory extends Factory
{
    /**
     * Moroccan first names for external clients
     */
    protected array $moroccanFirstNames = [
        'Mohammed',
        'Ahmed',
        'Youssef',
        'Omar',
        'Hassan',
        'Khalid',
        'Rachid',
        'Hamid',
        'Mustapha',
        'Samir',
        'Karim',
        'Nabil',
        'Mehdi',
        'Amine',
        'Adil',
        'Mounir',
        'Abdelkader',
        'Driss',
        'Jamal',
        'Reda',
    ];

    protected array $moroccanLastNames = [
        'Alami',
        'Benani',
        'Chraibi',
        'Daoudi',
        'El Fassi',
        'Filali',
        'Guessous',
        'Hajji',
        'Idrissi',
        'Jebli',
        'Kettani',
        'Lahlou',
        'Mansouri',
        'Naciri',
        'Ouazzani',
        'Qadiri',
        'Raissouni',
        'Sefrioui',
        'Tazi',
        'Zniber',
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $descriptions = [
            'Client a demandé annulation - mauvais temps',
            'Maintenance terrain requise',
            'Problème de double réservation',
            'Client ne s\'est pas présenté',
            'Annulation urgente - problème personnel du client',
            'Événement reporté',
            'Problèmes techniques avec l\'éclairage',
            'Coupure d\'électricité prévue',
            'Client malade - certificat médical fourni',
        ];

        $status = fake()->randomElement(['pending', 'approved', 'rejected']);

        return [
            'rent_id' => Rent::factory(),
            'manager_user_id' => User::factory()->verified(),
            'requested_datetime' => fake()->dateTimeBetween('-1 week', '+1 week'),
            'description' => fake()->randomElement($descriptions),
            'status' => $status,
            'decided_at' => $status !== 'pending' ? fake()->dateTimeBetween('-1 week', 'now') : null,
        ];
    }

    /**
     * Pending request.
     */
    public function pending(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'pending',
            'decided_at' => null,
        ]);
    }

    /**
     * Approved request.
     */
    public function approved(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'approved',
            'decided_at' => fake()->dateTimeBetween('-1 week', 'now'),
        ]);
    }

    /**
     * Rejected request.
     */
    public function rejected(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'rejected',
            'decided_at' => fake()->dateTimeBetween('-1 week', 'now'),
        ]);
    }
}

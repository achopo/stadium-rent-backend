<?php

namespace Database\Factories;

use App\Models\Stadium;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Rent>
 */
class RentFactory extends Factory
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
     * Generate Moroccan phone number (+212 format)
     */
    protected function generateMoroccanPhone(): string
    {
        $prefixes = ['6', '7'];
        $prefix = fake()->randomElement($prefixes);
        return '+212' . $prefix . fake()->numerify('########');
    }

    /**
     * Generate random datetime with :00 minutes (on the hour)
     */
    protected function generateRentDatetime($startDate, $endDate): string
    {
        $date = fake()->dateTimeBetween($startDate, $endDate);
        $hour = fake()->numberBetween(8, 22); // Hours between 8 AM and 10 PM
        return Carbon::parse($date)->setTime($hour, 0, 0)->format('Y-m-d H:i:s');
    }

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $isExternalClient = fake()->boolean(30); // 30% chance of external client

        $externalName = $isExternalClient
            ? fake()->randomElement($this->moroccanFirstNames) . ' ' . fake()->randomElement($this->moroccanLastNames)
            : null;

        return [
            'client_user_id' => $isExternalClient ? null : User::factory()->verified(),
            'stadium_id' => Stadium::factory(),
            'manager_user_id' => fake()->optional(0.7)->passthrough(User::factory()->verified()),
            'rent_datetime' => $this->generateRentDatetime('-1 month', '+1 month'),
            'status' => fake()->randomElement(['reserved', 'pending', 'played', 'no_show', 'annulled']),
            'external_client_name' => $externalName,
            'external_client_phone' => $isExternalClient ? $this->generateMoroccanPhone() : null,
        ];
    }

    /**
     * Rent with a registered client.
     */
    public function registeredClient(): static
    {
        return $this->state(fn(array $attributes) => [
            'client_user_id' => User::factory()->verified(),
            'external_client_name' => null,
            'external_client_phone' => null,
        ]);
    }

    /**
     * Rent with an external client.
     */
    public function externalClient(): static
    {
        $name = fake()->randomElement($this->moroccanFirstNames) . ' ' . fake()->randomElement($this->moroccanLastNames);

        return $this->state(fn(array $attributes) => [
            'client_user_id' => null,
            'external_client_name' => $name,
            'external_client_phone' => $this->generateMoroccanPhone(),
        ]);
    }

    /**
     * Reserved rent.
     */
    public function reserved(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'reserved',
        ]);
    }

    /**
     * Played rent.
     */
    public function played(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'played',
            'rent_datetime' => $this->generateRentDatetime('-1 month', '-1 day'),
        ]);
    }
}
<?php

namespace Database\Factories;

use App\Models\Stadium;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ManagerSession>
 */
class ManagerSessionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $checkIn = fake()->dateTimeBetween('-1 month', 'now');
        $hasCheckedOut = fake()->boolean(70); // 70% chance of having checked out

        return [
            'manager_user_id' => User::factory()->verified(),
            'stadium_id' => Stadium::factory(),
            'check_in_time' => $checkIn,
            'check_out_time' => $hasCheckedOut
                ? fake()->dateTimeBetween($checkIn, (clone $checkIn)->modify('+12 hours'))
                : null,
        ];
    }

    /**
     * Active session (no check out).
     */
    public function active(): static
    {
        return $this->state(fn(array $attributes) => [
            'check_in_time' => now(),
            'check_out_time' => null,
        ]);
    }

    /**
     * Completed session.
     */
    public function completed(): static
    {
        $checkIn = fake()->dateTimeBetween('-1 month', '-1 day');

        return $this->state(fn(array $attributes) => [
            'check_in_time' => $checkIn,
            'check_out_time' => fake()->dateTimeBetween($checkIn, (clone $checkIn)->modify('+8 hours')),
        ]);
    }
}

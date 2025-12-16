<?php

namespace Database\Factories;

use App\Models\SuperAdmin;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Owner>
 */
class OwnerFactory extends Factory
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
            'number_stadiums' => fake()->numberBetween(0, 5),
            'subscription_end' => fake()->optional(0.8)->dateTimeBetween('now', '+1 year'),
            'added_by_super_admin' => SuperAdmin::factory(),
        ];
    }

    /**
     * Owner with active subscription.
     */
    public function activeSubscription(): static
    {
        return $this->state(fn(array $attributes) => [
            'subscription_end' => fake()->dateTimeBetween('+1 month', '+1 year'),
        ]);
    }

    /**
     * Owner with expired subscription.
     */
    public function expiredSubscription(): static
    {
        return $this->state(fn(array $attributes) => [
            'subscription_end' => fake()->dateTimeBetween('-1 year', '-1 day'),
        ]);
    }
}

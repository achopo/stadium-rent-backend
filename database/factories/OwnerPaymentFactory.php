<?php

namespace Database\Factories;

use App\Models\Owner;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OwnerPayment>
 */
class OwnerPaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'owner_user_id' => Owner::factory(),
            'image_proof' => fake()->imageUrl(800, 600, 'business'),
            'total_amount' => fake()->numberBetween(10000, 100000), // 100.00 to 1000.00 in cents
            'status' => fake()->randomElement(['pending', 'accepted', 'rejected']),
        ];
    }

    /**
     * Pending payment.
     */
    public function pending(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'pending',
        ]);
    }

    /**
     * Accepted payment.
     */
    public function accepted(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'accepted',
        ]);
    }

    /**
     * Rejected payment.
     */
    public function rejected(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'rejected',
        ]);
    }
}

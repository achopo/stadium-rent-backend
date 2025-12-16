<?php

namespace Database\Seeders;

use App\Models\Owner;
use App\Models\OwnerPayment;
use Illuminate\Database\Seeder;

class OwnerPaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $owners = Owner::all();

        if ($owners->isEmpty()) {
            $this->command->warn('No Owners found. Creating payments with new owners...');
            OwnerPayment::factory()->count(10)->create();
            return;
        }

        foreach ($owners as $owner) {
            // Create accepted payments (subscription payments)
            OwnerPayment::factory()
                ->accepted()
                ->count(fake()->numberBetween(1, 3))
                ->create(['owner_user_id' => $owner->user_id]);

            // Create pending payments
            OwnerPayment::factory()
                ->pending()
                ->count(fake()->numberBetween(0, 2))
                ->create(['owner_user_id' => $owner->user_id]);

            // Create some rejected payments
            if (fake()->boolean(30)) {
                OwnerPayment::factory()
                    ->rejected()
                    ->create(['owner_user_id' => $owner->user_id]);
            }
        }
    }
}

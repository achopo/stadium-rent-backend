<?php

namespace Database\Seeders;

use App\Models\Owner;
use App\Models\SuperAdmin;
use App\Models\User;
use Illuminate\Database\Seeder;

class OwnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superAdmin = SuperAdmin::first();

        if (!$superAdmin) {
            $this->command->warn('No SuperAdmin found. Creating one...');
            $superAdmin = SuperAdmin::factory()->create();
        }

        // Get some existing verified users to be owners
        $verifiedUsers = User::where('status', 'verified')
            ->whereDoesntHave('superAdmin')
            ->whereDoesntHave('owner')
            ->take(5)
            ->get();

        foreach ($verifiedUsers as $user) {
            Owner::factory()->activeSubscription()->create([
                'user_id' => $user->id,
                'added_by_super_admin' => $superAdmin->user_id,
            ]);
        }

        // Create additional owners with new users
        Owner::factory()->activeSubscription()->count(3)->create([
            'added_by_super_admin' => $superAdmin->user_id,
        ]);

        // Create some owners with expired subscriptions
        Owner::factory()->expiredSubscription()->count(2)->create([
            'added_by_super_admin' => $superAdmin->user_id,
        ]);
    }
}

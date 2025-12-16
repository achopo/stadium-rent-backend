<?php

namespace Database\Seeders;

use App\Models\Stadium;
use App\Models\StadiumManager;
use App\Models\User;
use Illuminate\Database\Seeder;

class StadiumManagerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stadiums = Stadium::all();

        if ($stadiums->isEmpty()) {
            $this->command->warn('No Stadiums found. Creating stadium managers with new stadiums...');
            StadiumManager::factory()->count(5)->create();
            return;
        }

        // Get verified users who are not owners or super admins
        $availableUsers = User::where('status', 'verified')
            ->whereDoesntHave('superAdmin')
            ->whereDoesntHave('owner')
            ->get();

        foreach ($stadiums as $stadium) {
            // Each stadium gets 1-2 managers
            $managerCount = fake()->numberBetween(1, 2);

            for ($i = 0; $i < $managerCount; $i++) {
                if ($availableUsers->isEmpty()) {
                    // Create new user if no available users
                    StadiumManager::factory()->create([
                        'stadium_id' => $stadium->id,
                    ]);
                } else {
                    // Use existing user
                    $user = $availableUsers->random();

                    // Check if this user is already a manager for this stadium
                    $exists = StadiumManager::where('user_id', $user->id)
                        ->where('stadium_id', $stadium->id)
                        ->exists();

                    if (!$exists) {
                        StadiumManager::create([
                            'user_id' => $user->id,
                            'stadium_id' => $stadium->id,
                        ]);
                    }
                }
            }
        }
    }
}

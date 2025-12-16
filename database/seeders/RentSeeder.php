<?php

namespace Database\Seeders;

use App\Models\Rent;
use App\Models\Stadium;
use App\Models\StadiumManager;
use App\Models\User;
use Illuminate\Database\Seeder;

class RentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stadiums = Stadium::all();

        if ($stadiums->isEmpty()) {
            $this->command->warn('No Stadiums found. Creating rents with new stadiums...');
            Rent::factory()->count(20)->create();
            return;
        }

        // Get verified users for clients
        $clients = User::where('status', 'verified')
            ->whereDoesntHave('superAdmin')
            ->whereDoesntHave('owner')
            ->get();

        foreach ($stadiums as $stadium) {
            // Get managers for this stadium
            $managers = StadiumManager::where('stadium_id', $stadium->id)->get();
            $managerUserId = $managers->isNotEmpty() ? $managers->random()->user_id : null;

            // Create past played rents
            Rent::factory()
                ->played()
                ->count(fake()->numberBetween(5, 10))
                ->create([
                    'stadium_id' => $stadium->id,
                    'manager_user_id' => $managerUserId,
                    'client_user_id' => $clients->isNotEmpty() ? $clients->random()->id : null,
                ]);

            // Create upcoming reserved rents
            Rent::factory()
                ->reserved()
                ->count(fake()->numberBetween(3, 8))
                ->create([
                    'stadium_id' => $stadium->id,
                    'manager_user_id' => $managerUserId,
                    'client_user_id' => $clients->isNotEmpty() ? $clients->random()->id : null,
                ]);

            // Create some external client rents
            Rent::factory()
                ->externalClient()
                ->count(fake()->numberBetween(2, 5))
                ->create([
                    'stadium_id' => $stadium->id,
                    'manager_user_id' => $managerUserId,
                ]);
        }
    }
}

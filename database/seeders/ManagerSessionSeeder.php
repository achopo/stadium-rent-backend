<?php

namespace Database\Seeders;

use App\Models\ManagerSession;
use App\Models\Stadium;
use App\Models\StadiumManager;
use Illuminate\Database\Seeder;

class ManagerSessionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stadiumManagers = StadiumManager::all();

        if ($stadiumManagers->isEmpty()) {
            $this->command->warn('No Stadium Managers found. Creating sessions with new managers...');
            ManagerSession::factory()->count(20)->create();
            return;
        }

        foreach ($stadiumManagers as $manager) {
            // Create completed sessions (past work shifts)
            ManagerSession::factory()
                ->completed()
                ->count(fake()->numberBetween(10, 20))
                ->create([
                    'manager_user_id' => $manager->user_id,
                    'stadium_id' => $manager->stadium_id,
                ]);

            // Maybe create an active session (currently working)
            if (fake()->boolean(20)) {
                ManagerSession::factory()
                    ->active()
                    ->create([
                        'manager_user_id' => $manager->user_id,
                        'stadium_id' => $manager->stadium_id,
                    ]);
            }
        }
    }
}

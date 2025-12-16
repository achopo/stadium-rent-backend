<?php

namespace Database\Seeders;

use App\Models\Owner;
use App\Models\OwnerEarning;
use App\Models\Stadium;
use Illuminate\Database\Seeder;

class OwnerEarningSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $owners = Owner::with('stadiums')->get();

        if ($owners->isEmpty()) {
            $this->command->warn('No Owners found. Creating earnings with new owners...');
            OwnerEarning::factory()->count(20)->create();
            return;
        }

        foreach ($owners as $owner) {
            foreach ($owner->stadiums as $stadium) {
                // Create earnings for each stadium (simulating rental income)
                OwnerEarning::factory()
                    ->count(fake()->numberBetween(10, 25))
                    ->create([
                        'owner_user_id' => $owner->user_id,
                        'stadium_id' => $stadium->id,
                    ]);
            }
        }
    }
}

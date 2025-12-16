<?php

namespace Database\Seeders;

use App\Models\Owner;
use App\Models\Stadium;
use Illuminate\Database\Seeder;

class StadiumSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $owners = Owner::all();

        if ($owners->isEmpty()) {
            $this->command->warn('No Owners found. Creating stadiums with new owners...');
            Stadium::factory()->count(10)->create();
            return;
        }

        // Create stadiums for each owner
        foreach ($owners as $owner) {
            $stadiumCount = fake()->numberBetween(1, 3);

            // Mix of grass and ground stadiums
            Stadium::factory()
                ->grass()
                ->count(ceil($stadiumCount / 2))
                ->create(['owner_user_id' => $owner->user_id]);

            Stadium::factory()
                ->ground()
                ->count(floor($stadiumCount / 2))
                ->create(['owner_user_id' => $owner->user_id]);

            // Update owner's stadium count
            $owner->update([
                'number_stadiums' => $owner->stadiums()->count(),
            ]);
        }
    }
}

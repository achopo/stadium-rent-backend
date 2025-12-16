<?php

namespace Database\Seeders;

use App\Models\Owner;
use App\Models\OwnerExpense;
use Illuminate\Database\Seeder;

class OwnerExpenseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $owners = Owner::with('stadiums')->get();

        if ($owners->isEmpty()) {
            $this->command->warn('No Owners found. Creating expenses with new owners...');
            OwnerExpense::factory()->count(20)->create();
            return;
        }

        foreach ($owners as $owner) {
            foreach ($owner->stadiums as $stadium) {
                // Create expenses for each stadium (maintenance, repairs, etc.)
                OwnerExpense::factory()
                    ->count(fake()->numberBetween(3, 10))
                    ->create([
                        'owner_user_id' => $owner->user_id,
                        'stadium_id' => $stadium->id,
                    ]);
            }
        }
    }
}

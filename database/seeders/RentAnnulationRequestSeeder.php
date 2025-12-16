<?php

namespace Database\Seeders;

use App\Models\Rent;
use App\Models\RentAnnulationRequest;
use App\Models\StadiumManager;
use Illuminate\Database\Seeder;

class RentAnnulationRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get rents that could be annulled (reserved or pending)
        $rents = Rent::whereIn('status', ['reserved', 'pending', 'annulled'])->get();

        if ($rents->isEmpty()) {
            $this->command->warn('No eligible Rents found. Creating annulation requests with new rents...');
            RentAnnulationRequest::factory()->count(10)->create();
            return;
        }

        // Create annulation requests for some rents
        $rentsToAnnul = $rents->random(min(10, $rents->count()));

        foreach ($rentsToAnnul as $rent) {
            // Get a manager for this stadium
            $manager = StadiumManager::where('stadium_id', $rent->stadium_id)->first();

            if (!$manager) {
                continue;
            }

            // Create annulation request
            $status = fake()->randomElement(['pending', 'approved', 'rejected']);

            RentAnnulationRequest::factory()
                ->state(['status' => $status])
                ->create([
                    'rent_id' => $rent->id,
                    'manager_user_id' => $manager->user_id,
                    'decided_at' => $status !== 'pending' ? now() : null,
                ]);

            // If approved, update the rent status
            if ($status === 'approved') {
                $rent->update(['status' => 'annulled']);
            }
        }
    }
}

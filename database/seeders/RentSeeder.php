<?php

namespace Database\Seeders;

use App\Models\Rent;
use App\Models\Stadium;
use App\Models\StadiumManager;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class RentSeeder extends Seeder
{
    /**
     * Generate random datetime with :00 minutes (on the hour)
     */
    protected function generateRentDatetime($date, $hour): string
    {
        return Carbon::parse($date)->setTime($hour, 0, 0)->format('Y-m-d H:i:s');
    }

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

        // Today is 23/12/2025
        $today = Carbon::create(2025, 12, 23);

        foreach ($stadiums as $stadium) {
            // Get managers for this stadium
            $managers = StadiumManager::where('stadium_id', $stadium->id)->get();
            $managerUserId = $managers->isNotEmpty() ? $managers->random()->user_id : null;

            // Create past played rents (last 30 days)
            for ($i = 0; $i < fake()->numberBetween(8, 15); $i++) {
                $daysAgo = fake()->numberBetween(1, 30);
                $pastDate = $today->copy()->subDays($daysAgo);
                $hour = fake()->numberBetween(8, 22);

                Rent::factory()
                    ->create([
                        'stadium_id' => $stadium->id,
                        'manager_user_id' => $managerUserId,
                        'client_user_id' => $clients->isNotEmpty() ? $clients->random()->id : null,
                        'status' => 'played',
                        'rent_datetime' => $this->generateRentDatetime($pastDate, $hour),
                    ]);
            }

            // Create TODAY's bookings (23/12/2025)
            $todayHours = [9, 11, 14, 16, 18, 20]; // Some booked slots for today
            foreach (fake()->randomElements($todayHours, fake()->numberBetween(2, 4)) as $hour) {
                Rent::factory()
                    ->create([
                        'stadium_id' => $stadium->id,
                        'manager_user_id' => $managerUserId,
                        'client_user_id' => $clients->isNotEmpty() ? $clients->random()->id : null,
                        'status' => 'reserved',
                        'rent_datetime' => $this->generateRentDatetime($today, $hour),
                    ]);
            }

            // Create TOMORROW's bookings (24/12/2025)
            $tomorrow = $today->copy()->addDay();
            $tomorrowHours = [10, 12, 15, 17, 19, 21];
            foreach (fake()->randomElements($tomorrowHours, fake()->numberBetween(2, 4)) as $hour) {
                Rent::factory()
                    ->create([
                        'stadium_id' => $stadium->id,
                        'manager_user_id' => $managerUserId,
                        'client_user_id' => $clients->isNotEmpty() ? $clients->random()->id : null,
                        'status' => 'reserved',
                        'rent_datetime' => $this->generateRentDatetime($tomorrow, $hour),
                    ]);
            }

            // Create future reserved rents (next 30 days)
            for ($i = 0; $i < fake()->numberBetween(5, 10); $i++) {
                $daysAhead = fake()->numberBetween(2, 30);
                $futureDate = $today->copy()->addDays($daysAhead);
                $hour = fake()->numberBetween(8, 22);

                Rent::factory()
                    ->create([
                        'stadium_id' => $stadium->id,
                        'manager_user_id' => $managerUserId,
                        'client_user_id' => $clients->isNotEmpty() ? $clients->random()->id : null,
                        'status' => fake()->randomElement(['reserved', 'pending']),
                        'rent_datetime' => $this->generateRentDatetime($futureDate, $hour),
                    ]);
            }

            // Create some external client rents
            for ($i = 0; $i < fake()->numberBetween(3, 6); $i++) {
                $daysAhead = fake()->numberBetween(1, 20);
                $futureDate = $today->copy()->addDays($daysAhead);
                $hour = fake()->numberBetween(8, 22);

                Rent::factory()
                    ->externalClient()
                    ->create([
                        'stadium_id' => $stadium->id,
                        'manager_user_id' => $managerUserId,
                        'status' => fake()->randomElement(['reserved', 'pending']),
                        'rent_datetime' => $this->generateRentDatetime($futureDate, $hour),
                    ]);
            }
        }
    }
}
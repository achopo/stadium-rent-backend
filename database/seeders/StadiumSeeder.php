<?php

namespace Database\Seeders;

use App\Models\Owner;
use App\Models\Stadium;
use Illuminate\Database\Seeder;

class StadiumSeeder extends Seeder
{
    /**
     * Moroccan cities for distribution
     */
    protected array $cities = [
        'Tangier',
        'Casablanca',
        'Rabat',
        'Marrakech',
        'Agadir',
        'Fes',
        'Meknes',
        'Oujda',
        'Kenitra',
        'Tetouan',
        'Sale',
        'Mohammedia',
        'El Jadida',
        'Beni Mellal',
        'Khemisset',
        'Settat'
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $owners = Owner::all();

        if ($owners->isEmpty()) {
            $this->command->warn('No Owners found. Creating stadiums with new owners...');
            
            // Create stadiums distributed across cities
            foreach ($this->cities as $city) {
                Stadium::factory()
                    ->grass()
                    ->inCity($city)
                    ->count(2)
                    ->create();

                Stadium::factory()
                    ->ground()
                    ->inCity($city)
                    ->count(1)
                    ->create();
            }
            
            return;
        }

        // Create stadiums for each owner
        foreach ($owners as $owner) {
            $stadiumCount = fake()->numberBetween(1, 3);
            $city = fake()->randomElement($this->cities);

            // Mix of grass and ground stadiums
            $grassCount = ceil($stadiumCount / 2);
            $groundCount = floor($stadiumCount / 2);

            if ($grassCount > 0) {
                Stadium::factory()
                    ->grass()
                    ->inCity($city)
                    ->count($grassCount)
                    ->create(['owner_user_id' => $owner->user_id]);
            }

            if ($groundCount > 0) {
                Stadium::factory()
                    ->ground()
                    ->inCity($city)
                    ->count($groundCount)
                    ->create(['owner_user_id' => $owner->user_id]);
            }

            // Update owner's stadium count
            $owner->update([
                'number_stadiums' => $owner->stadiums()->count(),
            ]);
        }

        $this->command->info('Stadiums created successfully with city distribution!');
    }
}
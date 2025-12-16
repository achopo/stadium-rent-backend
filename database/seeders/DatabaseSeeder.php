<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('🌱 Starting database seeding...');

        // Order matters due to foreign key dependencies
        $this->call([
            UserSeeder::class,           // Create users first
            SuperAdminSeeder::class,     // Then super admins (depends on users)
            OwnerSeeder::class,          // Then owners (depends on users and super admins)
            StadiumSeeder::class,        // Then stadiums (depends on owners)
            StadiumManagerSeeder::class, // Then stadium managers (depends on users and stadiums)
            RentSeeder::class,           // Then rents (depends on users and stadiums)
            OwnerPaymentSeeder::class,   // Then owner payments (depends on owners)
            OwnerEarningSeeder::class,   // Then owner earnings (depends on owners and stadiums)
            OwnerExpenseSeeder::class,   // Then owner expenses (depends on owners and stadiums)
            ManagerSessionSeeder::class, // Then manager sessions (depends on users and stadiums)
            RentAnnulationRequestSeeder::class, // Finally annulation requests (depends on rents and users)
        ]);

        $this->command->info('✅ Database seeding completed!');
        $this->command->newLine();
        $this->command->info('📊 Summary:');
        $this->command->table(
            ['Model', 'Count'],
            [
                ['Users', \App\Models\User::count()],
                ['Super Admins', \App\Models\SuperAdmin::count()],
                ['Owners', \App\Models\Owner::count()],
                ['Stadiums', \App\Models\Stadium::count()],
                ['Stadium Managers', \App\Models\StadiumManager::count()],
                ['Rents', \App\Models\Rent::count()],
                ['Owner Payments', \App\Models\OwnerPayment::count()],
                ['Owner Earnings', \App\Models\OwnerEarning::count()],
                ['Owner Expenses', \App\Models\OwnerExpense::count()],
                ['Manager Sessions', \App\Models\ManagerSession::count()],
                ['Rent Annulation Requests', \App\Models\RentAnnulationRequest::count()],
            ]
        );
    }
}

<?php

namespace Database\Seeders;

use App\Models\SuperAdmin;
use App\Models\User;
use Illuminate\Database\Seeder;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the first verified user to be super admin
        $adminUser = User::where('cin', 'AD000001')->first();

        if ($adminUser) {
            SuperAdmin::factory()->allRoles()->create([
                'user_id' => $adminUser->id,
            ]);
        }

        // Create additional super admins
        SuperAdmin::factory()->count(2)->create();
    }
}

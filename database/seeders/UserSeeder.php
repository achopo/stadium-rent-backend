<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin test user
        User::factory()->verified()->create([
            'name' => 'Admin',
            'last_name' => 'User',
            'cin' => 'AD000001',
            'phone_number' => '+212600000001',
            'password' => Hash::make('password'),
        ]);

        // Create regular verified users
        User::factory()->verified()->count(20)->create();

        // Create pending users
        User::factory()->pending()->count(5)->create();

        // Create blocked users
        User::factory()->blocked()->count(3)->create();
    }
}

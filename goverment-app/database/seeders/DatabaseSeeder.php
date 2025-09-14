<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name' => 'Admin',
            'email' => 'admin123@kecamatan.com',
            'password' => Hash::make('admin1234'), 
            'role' => 'admin',
            'email_verified_at' => now(),
            'phone' => null,
            'address' => null,
            'profile_picture' => null, 
            'created_at' => now(),
            'updated_at' => now(),
            'remember_token' => null,
        ]);
    }
}

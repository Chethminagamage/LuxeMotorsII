<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if admin already exists
        $adminExists = User::where('email', 'admin@luxemotors.com')->exists();
        
        if (!$adminExists) {
            User::create([
                'name' => 'LuxeMotors Admin',
                'email' => 'admin@luxemotors.com',
                'password' => Hash::make('Admin@123'),
                'user_type' => 'admin',
                'email_verified_at' => now(),
            ]);
            
            echo "Admin user created successfully!\n";
            echo "Email: admin@luxemotors.com\n";
            echo "Password: Admin@123\n";
        } else {
            echo "Admin user already exists!\n";
        }
    }
}
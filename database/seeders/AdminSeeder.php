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
        // Delete existing admin if exists and recreate
        User::where('email', 'admin@luxemotors.com')->delete();
        
        // Create fresh admin user
        $admin = User::create([
            'name' => 'LuxeMotors Admin',
            'email' => 'admin@luxemotors.com',
            'password' => Hash::make('password'),
            'user_type' => 'admin',
            'email_verified_at' => now(),
            'failed_login_attempts' => 0,
            'locked_until' => null,
        ]);
        
        echo "Fresh admin user created successfully!\n";
        echo "Email: admin@luxemotors.com\n";
        echo "Password: password\n";
    }
}
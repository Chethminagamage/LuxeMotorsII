<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin;
use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DevelopmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user if not exists
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@luxemotors.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        
        // Set user type after creation
        if (!$adminUser->user_type) {
            $adminUser->user_type = 'admin';
            $adminUser->save();
        }

        Admin::firstOrCreate(
            ['user_id' => $adminUser->id],
            [
                'first_name' => 'Admin',
                'last_name' => 'User',
                'email' => 'admin@luxemotors.com',
                'role' => 'super_admin',
            ]
        );

        // Create customer user if not exists
        $customerUser = User::firstOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'John Doe',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        
        // Set user type after creation
        if (!$customerUser->user_type) {
            $customerUser->user_type = 'customer';
            $customerUser->save();
        }

        Customer::firstOrCreate(
            ['user_id' => $customerUser->id],
            [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'customer@example.com',
                'phone' => '+1234567890',
                'date_of_birth' => '1990-01-01',
            ]
        );

        // Create sample products
        $products = [
            [
                'brand' => 'BMW',
                'model' => 'X5',
                'year' => 2023,
                'price' => 75000,
                'odometer_km' => 5000,
                'status' => 'available'
            ],
            [
                'brand' => 'Mercedes',
                'model' => 'C-Class',
                'year' => 2022,
                'price' => 55000,
                'odometer_km' => 15000,
                'status' => 'available'
            ],
            [
                'brand' => 'Audi',
                'model' => 'A4',
                'year' => 2023,
                'price' => 48000,
                'odometer_km' => 8000,
                'status' => 'available'
            ],
            [
                'brand' => 'Toyota',
                'model' => 'Camry',
                'year' => 2021,
                'price' => 28000,
                'odometer_km' => 35000,
                'status' => 'available'
            ]
        ];

        foreach ($products as $productData) {
            $product = Product::create($productData);
            
            // Create a sample product image
            ProductImage::create([
                'product_id' => $product->id,
                'file_path' => 'https://via.placeholder.com/800x600.png?text=' . urlencode($product->brand . ' ' . $product->model),
                'alt_text' => $product->brand . ' ' . $product->model,
                'is_primary' => true,
                'sort_order' => 1
            ]);
        }

        $this->command->info('Development data seeded successfully!');
    }
}
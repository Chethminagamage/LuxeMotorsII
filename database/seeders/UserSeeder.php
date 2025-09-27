<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Admin;
use App\Models\Customer;
use App\Models\Cart;
use App\Models\Wishlist;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin users
        $adminUser = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@luxemotors.com',
            'password' => bcrypt('password'),
        ]);

        Admin::factory()->create([
            'user_id' => $adminUser->id,
        ]);

        // Create demo customer
        $customerUser = User::factory()->create([
            'name' => 'Demo Customer',
            'email' => 'customer@example.com',
            'password' => bcrypt('password'),
        ]);

        $customer = Customer::factory()->create([
            'user_id' => $customerUser->id,
        ]);

        // Create cart and wishlist for customer
        Cart::create(['customer_id' => $customer->id]);
        Wishlist::create(['customer_id' => $customer->id]);

        // Create additional test users
        $customers = User::factory(10)
            ->has(Customer::factory())
            ->create();

        // Create carts and wishlists for all customers
        foreach ($customers as $user) {
            if ($user->customer) {
                Cart::create(['customer_id' => $user->customer->id]);
                Wishlist::create(['customer_id' => $user->customer->id]);
            }
        }

        // Create 2 more admins
        $admins = User::factory(2)
            ->has(Admin::factory())
            ->create();

        $this->command->info('Users, Admins, Customers, Carts, and Wishlists seeded!');
    }
}
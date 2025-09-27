<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class VehicleSeeder extends Seeder
{
    public function run()
    {
        $vehicles = [
            [
                'brand' => 'BMW',
                'model' => 'X5',
                'year' => 2022,
                'price' => 89900,
                'status' => 'available',
                'mileage' => 15000,
                'engine' => '3.0L I6 Turbo',
                'fuel_type' => 'Petrol',
                'gearbox' => 'Automatic',
                'drive' => 'AWD',
                'color' => 'Alpine White',
                'doors' => 5,
                'seats' => 7,
                'body_type' => 'SUV',
                'description' => 'Luxury SUV with premium features, panoramic sunroof, leather interior, and advanced safety systems. Perfect for family adventures.',
                'location' => 'Sydney, NSW',
                'publish_on_site' => true,
                'feature_vehicle' => true,
            ],
            [
                'brand' => 'Mercedes-Benz',
                'model' => 'C-Class AMG',
                'year' => 2023,
                'price' => 95500,
                'status' => 'available',
                'mileage' => 8500,
                'engine' => '2.0L I4 Turbo',
                'fuel_type' => 'Petrol',
                'gearbox' => 'Automatic',
                'drive' => 'RWD',
                'color' => 'Obsidian Black',
                'doors' => 4,
                'seats' => 5,
                'body_type' => 'Sedan',
                'description' => 'High-performance sedan with AMG styling, sport suspension, and premium Burmester sound system.',
                'location' => 'Melbourne, VIC',
                'publish_on_site' => true,
                'feature_vehicle' => false,
            ],
            [
                'brand' => 'Audi',
                'model' => 'RS6 Avant',
                'year' => 2023,
                'price' => 165000,
                'status' => 'available',
                'mileage' => 3200,
                'engine' => '4.0L V8 Twin-Turbo',
                'fuel_type' => 'Petrol',
                'gearbox' => 'Automatic',
                'drive' => 'AWD',
                'color' => 'Nardo Grey',
                'doors' => 5,
                'seats' => 5,
                'body_type' => 'Wagon',
                'description' => 'Ultimate performance wagon combining supercar performance with practical versatility. Carbon fiber accents throughout.',
                'location' => 'Perth, WA',
                'publish_on_site' => true,
                'feature_vehicle' => true,
            ],
            [
                'brand' => 'Porsche',
                'model' => '911 Turbo S',
                'year' => 2022,
                'price' => 298000,
                'status' => 'reserved',
                'mileage' => 12500,
                'engine' => '3.8L H6 Twin-Turbo',
                'fuel_type' => 'Petrol',
                'gearbox' => 'Automatic',
                'drive' => 'AWD',
                'color' => 'Guards Red',
                'doors' => 2,
                'seats' => 4,
                'body_type' => 'Coupe',
                'description' => 'Iconic sports car with legendary performance, adaptive aerodynamics, and timeless design.',
                'location' => 'Brisbane, QLD',
                'publish_on_site' => true,
                'feature_vehicle' => true,
            ],
            [
                'brand' => 'Tesla',
                'model' => 'Model S Plaid',
                'year' => 2023,
                'price' => 179900,
                'status' => 'sold',
                'mileage' => 5800,
                'engine' => 'Triple Electric Motor',
                'fuel_type' => 'Electric',
                'gearbox' => 'Automatic',
                'drive' => 'AWD',
                'color' => 'Pearl White',
                'doors' => 4,
                'seats' => 5,
                'body_type' => 'Sedan',
                'description' => 'Revolutionary electric sedan with ludicrous acceleration, autopilot capabilities, and cutting-edge technology.',
                'location' => 'Adelaide, SA',
                'publish_on_site' => false,
                'feature_vehicle' => false,
            ]
        ];

        foreach ($vehicles as $vehicle) {
            Product::create($vehicle);
        }
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MongoDB\Product as MongoProduct;

class BrandProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sampleProducts = [
            // Porsche products (like in the screenshot)
            [
                'brand' => 'Porsche',
                'model' => 'Cayenne Turbo GT',
                'year' => 2022,
                'price' => 140000,
                'mileage' => 12000,
                'fuel_type' => 'gasoline',
                'gearbox' => 'automatic',
                'engine' => '4.0L V8 Turbo',
                'color' => 'Black',
                'doors' => 5,
                'seats' => 5,
                'body_type' => 'SUV',
                'status' => 'available',
                'publish_on_site' => true,
                'feature_vehicle' => true,
                'description' => 'Porsche Cayenne Turbo GT - The ultimate performance SUV'
            ],
            [
                'brand' => 'Porsche',
                'model' => '911 Carrera 4S',
                'year' => 2004,
                'price' => 45100,
                'mileage' => 75000,
                'fuel_type' => 'gasoline',
                'gearbox' => 'manual',
                'engine' => '3.6L H6',
                'color' => 'Silver',
                'doors' => 2,
                'seats' => 4,
                'body_type' => 'Coupe',
                'status' => 'available',
                'publish_on_site' => true,
                'description' => 'Classic 911 Carrera 4S with manual transmission'
            ],
            [
                'brand' => 'Porsche',
                'model' => '911 GT2 RS',
                'year' => 2018,
                'price' => 370100,
                'mileage' => 4500,
                'fuel_type' => 'gasoline',
                'gearbox' => 'automatic',
                'engine' => '3.8L H6 Twin Turbo',
                'color' => 'White',
                'doors' => 2,
                'seats' => 2,
                'body_type' => 'Coupe',
                'status' => 'available',
                'publish_on_site' => true,
                'feature_vehicle' => true,
                'description' => 'Porsche 911 GT2 RS - Track-focused supercar'
            ],
            [
                'brand' => 'Porsche',
                'model' => 'Macan',
                'year' => 2021,
                'price' => 28500,
                'mileage' => 18000,
                'fuel_type' => 'gasoline',
                'gearbox' => 'automatic',
                'engine' => '2.0L Turbo',
                'color' => 'Blue',
                'doors' => 5,
                'seats' => 5,
                'body_type' => 'SUV',
                'status' => 'available',
                'publish_on_site' => true,
                'description' => 'Compact luxury SUV with sporty performance'
            ],
            [
                'brand' => 'Porsche',
                'model' => 'Boxster',
                'year' => 2019,
                'price' => 43000,
                'mileage' => 22000,
                'fuel_type' => 'gasoline',
                'gearbox' => 'automatic',
                'engine' => '2.5L H4 Turbo',
                'color' => 'White',
                'doors' => 2,
                'seats' => 2,
                'body_type' => 'Convertible',
                'status' => 'available',
                'publish_on_site' => true,
                'description' => 'Mid-engine roadster with perfect balance'
            ],
            [
                'brand' => 'Porsche',
                'model' => 'Cayman',
                'year' => 2015,
                'price' => 62380,
                'mileage' => 35000,
                'fuel_type' => 'gasoline',
                'gearbox' => 'manual',
                'engine' => '2.7L H6',
                'color' => 'Yellow',
                'doors' => 2,
                'seats' => 2,
                'body_type' => 'Coupe',
                'status' => 'available',
                'publish_on_site' => true,
                'description' => 'Pure driving pleasure in a mid-engine coupe'
            ],
            // BMW products
            [
                'brand' => 'BMW',
                'model' => 'X5 M',
                'year' => 2023,
                'price' => 105000,
                'mileage' => 5000,
                'fuel_type' => 'gasoline',
                'gearbox' => 'automatic',
                'engine' => '4.4L V8 Twin Turbo',
                'color' => 'Black',
                'doors' => 5,
                'seats' => 5,
                'body_type' => 'SUV',
                'status' => 'available',
                'publish_on_site' => true,
                'feature_vehicle' => true,
                'description' => 'BMW X5 M - High-performance luxury SUV'
            ],
            [
                'brand' => 'BMW',
                'model' => 'M3 Competition',
                'year' => 2022,
                'price' => 78000,
                'mileage' => 8000,
                'fuel_type' => 'gasoline',
                'gearbox' => 'automatic',
                'engine' => '3.0L I6 Twin Turbo',
                'color' => 'White',
                'doors' => 4,
                'seats' => 5,
                'body_type' => 'Sedan',
                'status' => 'available',
                'publish_on_site' => true,
                'description' => 'BMW M3 Competition - Ultimate driving machine'
            ],
            // Mercedes-Benz products
            [
                'brand' => 'Mercedes-Benz',
                'model' => 'AMG GT 63 S',
                'year' => 2023,
                'price' => 165000,
                'mileage' => 3000,
                'fuel_type' => 'gasoline',
                'gearbox' => 'automatic',
                'engine' => '4.0L V8 Biturbo',
                'color' => 'Silver',
                'doors' => 4,
                'seats' => 4,
                'body_type' => 'Coupe',
                'status' => 'available',
                'publish_on_site' => true,
                'feature_vehicle' => true,
                'description' => 'Mercedes-AMG GT 63 S - Performance luxury'
            ],
            [
                'brand' => 'Mercedes-Benz',
                'model' => 'S-Class',
                'year' => 2021,
                'price' => 95000,
                'mileage' => 15000,
                'fuel_type' => 'gasoline',
                'gearbox' => 'automatic',
                'engine' => '3.0L I6 Turbo',
                'color' => 'Black',
                'doors' => 4,
                'seats' => 5,
                'body_type' => 'Sedan',
                'status' => 'available',
                'publish_on_site' => true,
                'description' => 'Mercedes-Benz S-Class - Luxury redefined'
            ],
            // Ferrari products
            [
                'brand' => 'Ferrari',
                'model' => 'F8 Tributo',
                'year' => 2021,
                'price' => 285000,
                'mileage' => 2500,
                'fuel_type' => 'gasoline',
                'gearbox' => 'automatic',
                'engine' => '3.9L V8 Turbo',
                'color' => 'Red',
                'doors' => 2,
                'seats' => 2,
                'body_type' => 'Coupe',
                'status' => 'available',
                'publish_on_site' => true,
                'feature_vehicle' => true,
                'description' => 'Ferrari F8 Tributo - Italian excellence'
            ],
            // Lamborghini products
            [
                'brand' => 'Lamborghini',
                'model' => 'Huracán EVO',
                'year' => 2022,
                'price' => 245000,
                'mileage' => 1800,
                'fuel_type' => 'gasoline',
                'gearbox' => 'automatic',
                'engine' => '5.2L V10',
                'color' => 'Orange',
                'doors' => 2,
                'seats' => 2,
                'body_type' => 'Coupe',
                'status' => 'available',
                'publish_on_site' => true,
                'feature_vehicle' => true,
                'description' => 'Lamborghini Huracán EVO - Pure adrenaline'
            ],
            // Audi products
            [
                'brand' => 'Audi',
                'model' => 'RS6 Avant',
                'year' => 2022,
                'price' => 125000,
                'mileage' => 6500,
                'fuel_type' => 'gasoline',
                'gearbox' => 'automatic',
                'engine' => '4.0L V8 Twin Turbo',
                'color' => 'Gray',
                'doors' => 5,
                'seats' => 5,
                'body_type' => 'Wagon',
                'status' => 'available',
                'publish_on_site' => true,
                'description' => 'Audi RS6 Avant - Performance meets practicality'
            ],
        ];

        foreach ($sampleProducts as $productData) {
            // Add MongoDB analytics fields
            $productData['view_count'] = 0;
            $productData['inquiry_count'] = 0;
            $productData['average_rating'] = 0.0;
            $productData['review_count'] = 0;
            $productData['admin_id'] = 1; // Assuming admin ID 1 exists
            $productData['location'] = 'Showroom';
            $productData['drive'] = 'AWD';

            MongoProduct::create($productData);
        }
    }
}
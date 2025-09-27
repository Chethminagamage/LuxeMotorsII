<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Admin;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Create luxury car products with realistic data
        $products = [
            [
                'brand' => 'Ferrari',
                'model' => '488 GTB',
                'year' => 2022,
                'price' => 280000,
                'odometer_km' => 2500,
                'status' => 'available',
            ],
            [
                'brand' => 'Lamborghini', 
                'model' => 'Huracán',
                'year' => 2023,
                'price' => 220000,
                'odometer_km' => 1200,
                'status' => 'available',
            ],
            [
                'brand' => 'Porsche',
                'model' => '911 Carrera 4S',
                'year' => 2024,
                'price' => 125000,
                'odometer_km' => 0,
                'status' => 'available',
            ],
            [
                'brand' => 'McLaren',
                'model' => '720S',
                'year' => 2022,
                'price' => 449000,
                'odometer_km' => 3100,
                'status' => 'available',
            ],
            [
                'brand' => 'Bugatti',
                'model' => 'Chiron',
                'year' => 2024,
                'price' => 3800000,
                'odometer_km' => 0,
                'status' => 'available',
            ],
        ];

        foreach ($products as $productData) {
            $product = Product::create([
                'admin_id' => Admin::inRandomOrder()->first()?->id,
                ...$productData
            ]);

            // Create primary image for each product
            ProductImage::create([
                'product_id' => $product->id,
                'file_path' => 'products/' . strtolower($productData['brand']) . '-' . str_replace(' ', '-', strtolower($productData['model'])) . '.jpg',
                'alt_text' => $productData['year'] . ' ' . $productData['brand'] . ' ' . $productData['model'],
                'is_primary' => true,
                'sort_order' => 0,
            ]);

            // Add 2-4 additional images per product
            $imageCount = rand(2, 4);
            for ($i = 1; $i <= $imageCount; $i++) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'file_path' => 'products/' . strtolower($productData['brand']) . '-' . str_replace(' ', '-', strtolower($productData['model'])) . '-' . $i . '.jpg',
                    'alt_text' => $productData['brand'] . ' ' . $productData['model'] . ' - Image ' . $i,
                    'is_primary' => false,
                    'sort_order' => $i,
                ]);
            }
        }

        // Generate additional random products using factory
        $additionalProducts = Product::factory(25)->create();

        // Add images for factory-created products
        foreach ($additionalProducts as $product) {
            // Primary image
            ProductImage::factory()->primary()->create([
                'product_id' => $product->id,
            ]);

            // 1-3 additional images
            ProductImage::factory(rand(1, 3))->create([
                'product_id' => $product->id,
            ]);
        }

        $this->command->info('Products and Product Images seeded!');
    }
}
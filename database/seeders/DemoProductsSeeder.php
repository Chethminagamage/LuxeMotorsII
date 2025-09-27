<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductImage;

class DemoProductsSeeder extends Seeder
{
    public function run(): void
    {
        // create a product
        $p = Product::create([
            'brand'        => 'Mercedes-Benz',
            'model'        => 'S-Class',
            'year'         => 2020,
            'price'        => 32500000,
            'odometer_km'  => 21000,
            'status'       => 'available',
            // 'admin_id' => 1, // set this if you linked to an Admin
        ]);

        // add a primary image
        ProductImage::create([
            'product_id' => $p->id,
            'file_path'  => 'products/sclass-cover.jpg',
            'alt_text'   => '2020 S-Class Front',
            'is_primary' => true,
            'sort_order' => 0,
        ]);
    }
}
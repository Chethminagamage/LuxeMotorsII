<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\MongoDB\Product as MongoProduct;

class AddBrandVehicle extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'brands:add-vehicle {brand} {model} {year} {price} {--mileage=0} {--fuel-type=gasoline} {--status=available}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Add a new vehicle to a specific brand';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $brand = $this->argument('brand');
        $model = $this->argument('model');
        $year = (int) $this->argument('year');
        $price = (float) $this->argument('price');
        
        $mileage = (int) $this->option('mileage');
        $fuelType = $this->option('fuel-type');
        $status = $this->option('status');

        // Define all luxury car brands
        $luxuryBrands = [
            'Acura', 'Alfa Romeo', 'Audi', 'BMW', 'Bentley',
            'Cadillac', 'Chevrolet', 'Chrysler', 'Dodge', 'Ferrari',
            'Ford', 'Genesis', 'GMC', 'Honda', 'Jaguar',
            'Jeep', 'Koenigsegg', 'Lamborghini', 'Land Rover', 'Lexus',
            'Lincoln', 'McLaren', 'Maserati', 'Mercedes-Benz', 'MINI',
            'Porsche', 'Pagani', 'Rolls-Royce', 'Tesla', 'Volvo',
            'Volkswagen'
        ];

        // Normalize brand name
        $normalizedBrand = ucwords(strtolower($brand));
        if ($normalizedBrand === 'Mercedes') {
            $normalizedBrand = 'Mercedes-Benz';
        }

        if (!in_array($normalizedBrand, $luxuryBrands)) {
            $this->error("Brand '$brand' is not in the luxury brands list.");
            $this->info("Available brands: " . implode(', ', $luxuryBrands));
            return;
        }

        $productData = [
            'brand' => $normalizedBrand,
            'model' => $model,
            'year' => $year,
            'price' => $price,
            'mileage' => $mileage,
            'fuel_type' => $fuelType,
            'gearbox' => 'automatic',
            'engine' => '2.0L Turbo', // Default
            'color' => 'Black', // Default
            'doors' => 4, // Default
            'seats' => 5, // Default
            'body_type' => 'Sedan', // Default
            'status' => $status,
            'publish_on_site' => true,
            'feature_vehicle' => false,
            'description' => "$normalizedBrand $model - Luxury vehicle",
            'view_count' => 0,
            'inquiry_count' => 0,
            'average_rating' => 0.0,
            'review_count' => 0,
            'admin_id' => 1,
            'location' => 'Showroom',
            'drive' => 'AWD',
            'main_image' => 'images/cars/' . strtolower(str_replace([' ', '-'], '-', $normalizedBrand)) . '-' . strtolower(str_replace(' ', '-', $model)) . '.jpg'
        ];

        try {
            $product = MongoProduct::create($productData);
            
            $this->info("✓ Successfully added $normalizedBrand $model ($year) for $" . number_format($price));
            $this->info("  Product ID: " . $product->_id);
            $this->info("  Mileage: " . number_format($mileage) . " km");
            $this->info("  Fuel Type: $fuelType");
            $this->info("  Status: $status");
            
            // Show updated brand statistics
            $brandCount = MongoProduct::where('brand', $normalizedBrand)
                ->where('publish_on_site', true)
                ->where('status', 'available')
                ->count();
                
            $this->info("  $normalizedBrand now has $brandCount available vehicle(s)");
            
        } catch (\Exception $e) {
            $this->error("Failed to add vehicle: " . $e->getMessage());
        }
    }
}
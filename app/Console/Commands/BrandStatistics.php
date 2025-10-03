<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\MongoDB\Product as MongoProduct;

class BrandStatistics extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'brands:stats';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Display brand statistics and product counts';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('LuxeMotors Brand Statistics');
        $this->info('==========================');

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

        $totalVehicles = 0;
        $brandsWithVehicles = 0;
        
        $headers = ['Brand', 'Available Vehicles', 'Total Vehicles', 'Status'];
        $rows = [];

        foreach ($luxuryBrands as $brand) {
            $availableCount = MongoProduct::where('brand', $brand)
                ->where('publish_on_site', true)
                ->where('status', 'available')
                ->count();

            $totalCount = MongoProduct::where('brand', $brand)
                ->where('publish_on_site', true)
                ->count();

            $status = $availableCount > 0 ? '✓ Active' : '○ Empty';
            
            if ($availableCount > 0) {
                $brandsWithVehicles++;
            }
            
            $totalVehicles += $availableCount;

            $rows[] = [
                $brand,
                $availableCount,
                $totalCount,
                $status
            ];
        }

        $this->table($headers, $rows);

        $this->info("\nSummary:");
        $this->info("Total Luxury Brands: " . count($luxuryBrands));
        $this->info("Brands with Vehicles: $brandsWithVehicles");
        $this->info("Brands without Vehicles: " . (count($luxuryBrands) - $brandsWithVehicles));
        $this->info("Total Available Vehicles: $totalVehicles");
    }
}
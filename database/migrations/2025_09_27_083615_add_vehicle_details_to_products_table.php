<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Vehicle specifications (model already exists)
            $table->integer('mileage')->nullable()->after('odometer_km'); // Mileage in KM
            $table->string('engine')->nullable(); // e.g., "4.4L V8", "3.6L"
            $table->string('fuel_type')->nullable(); // Petrol, Diesel, Electric, Hybrid
            $table->string('gearbox')->nullable(); // Manual, Automatic, CVT
            $table->string('drive')->nullable(); // FWD, RWD, AWD, 4WD
            
            // Images
            $table->string('main_image')->nullable(); // Primary vehicle image
            $table->json('gallery_images')->nullable(); // Array of additional images
            
            // Vehicle features and details
            $table->text('description')->nullable(); // Vehicle description
            $table->string('location')->default('Colombo, Sri Lanka'); // Vehicle location
            $table->boolean('publish_on_site')->default(true); // Publish visibility
            $table->boolean('feature_vehicle')->default(false); // Featured vehicle
            
            // Additional vehicle info
            $table->string('color')->nullable(); // Vehicle color
            $table->integer('doors')->nullable(); // Number of doors
            $table->integer('seats')->nullable(); // Number of seats
            $table->string('body_type')->nullable(); // Sedan, SUV, Hatchback, etc.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'mileage', 'engine', 'fuel_type', 'gearbox', 'drive',
                'main_image', 'gallery_images', 'description', 'location',
                'publish_on_site', 'feature_vehicle', 'color', 'doors', 'seats', 'body_type'
            ]);
        });
    }
};

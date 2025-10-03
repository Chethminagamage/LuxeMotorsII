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
        Schema::table('order_items', function (Blueprint $table) {
            $table->string('mongo_product_id')->nullable()->after('product_id')->comment('MongoDB product reference');
            $table->json('product_snapshot')->nullable()->after('mongo_product_id')->comment('Product data snapshot at order time');
            
            // Add index for MongoDB product ID
            $table->index('mongo_product_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropIndex(['mongo_product_id']);
            $table->dropColumn(['mongo_product_id', 'product_snapshot']);
        });
    }
};

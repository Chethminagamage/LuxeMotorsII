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
            // Drop foreign key constraint first
            $table->dropForeign(['product_id']);
            
            // Change product_id to string(24) to accommodate MongoDB ObjectIds
            $table->string('product_id', 24)->nullable()->change();
            
            // Add index for better performance
            $table->index('product_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            // Remove index
            $table->dropIndex(['product_id']);
            
            // Revert to original integer type
            $table->unsignedBigInteger('product_id')->nullable(false)->change();
            
            // Restore foreign key (assuming products table exists)
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
        });
    }
};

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
        // Try to drop foreign key constraint if it exists
        try {
            Schema::table('wishlist_items', function (Blueprint $t) {
                $t->dropForeign(['product_id']);
            });
        } catch (\Exception $e) {
            // Constraint might not exist, continue
        }
        
        // Try to drop unique index if it exists
        try {
            Schema::table('wishlist_items', function (Blueprint $t) {
                $t->dropUnique(['wishlist_id','product_id']);
            });
        } catch (\Exception $e) {
            // Index might not exist, continue
        }
        
        Schema::table('wishlist_items', function (Blueprint $t) {
            // Change product_id to string to store MongoDB ObjectId
            $t->string('product_id', 24)->change(); // MongoDB ObjectId is 24 characters
        });
        
        // Try to create unique index if it doesn't exist
        try {
            Schema::table('wishlist_items', function (Blueprint $t) {
                $t->unique(['wishlist_id','product_id']);
            });
        } catch (\Exception $e) {
            // Index already exists, continue
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wishlist_items', function (Blueprint $t) {
            // Drop the unique index
            $t->dropUnique(['wishlist_id','product_id']);
            
            // Change back to unsigned big integer
            $t->unsignedBigInteger('product_id')->change();
            
            // Recreate foreign key constraint (this will fail if there are MongoDB IDs)
            $t->foreign('product_id')->references('id')->on('products')->cascadeOnDelete();
            $t->unique(['wishlist_id','product_id']);
        });
    }
};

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
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('subtotal', 10, 2)->after('total')->nullable();
            $table->decimal('tax_amount', 10, 2)->after('subtotal')->default(0);
            $table->decimal('shipping_amount', 10, 2)->after('tax_amount')->default(0);
            $table->unsignedBigInteger('shipping_address_id')->after('shipping_amount')->nullable();
            $table->string('status')->after('shipping_address_id')->default('pending');
            $table->string('email')->after('status')->nullable();
            $table->string('phone', 20)->after('email')->nullable();
            $table->text('special_instructions')->after('phone')->nullable();
            
            $table->foreign('shipping_address_id')->references('id')->on('addresses')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['shipping_address_id']);
            $table->dropColumn([
                'subtotal',
                'tax_amount', 
                'shipping_amount',
                'shipping_address_id',
                'status',
                'email',
                'phone',
                'special_instructions'
            ]);
        });
    }
};

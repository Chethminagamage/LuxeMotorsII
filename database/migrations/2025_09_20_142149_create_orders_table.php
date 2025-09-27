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
        Schema::create('orders', function (Blueprint $t) {
            $t->id();                                // Order_ID
            $t->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $t->foreignId('address_id')->nullable()->constrained('addresses')->nullOnDelete(); // bills_to
            $t->dateTime('order_date')->useCurrent();
            $t->integer('total')->default(0);        // Total
            $t->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

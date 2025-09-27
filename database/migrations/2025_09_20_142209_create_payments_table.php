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
        Schema::create('payments', function (Blueprint $t) {
            $t->id();  // Payment_ID
            $t->foreignId('order_id')->constrained('orders')->restrictOnDelete(); // settles
            $t->integer('amount');   // Amount
            $t->string('method');    // Method
            $t->timestamps();        // Timestamps in ERD
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

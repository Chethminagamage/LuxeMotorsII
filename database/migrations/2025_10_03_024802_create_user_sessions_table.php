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
        Schema::create('user_sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('guard')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity');
            $table->string('device_type')->nullable(); // mobile, desktop, tablet
            $table->string('device_name')->nullable(); // Chrome, Safari, etc.
            $table->string('platform')->nullable(); // Windows, macOS, iOS, Android
            $table->string('location')->nullable(); // City, Country
            $table->boolean('is_current')->default(false);
            $table->timestamp('created_at')->useCurrent();
            
            // Indexes for efficient querying
            $table->index(['user_id', 'last_activity']);
            $table->index(['last_activity']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_sessions');
    }
};

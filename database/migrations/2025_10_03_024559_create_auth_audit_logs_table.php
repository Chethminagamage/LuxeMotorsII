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
        Schema::create('auth_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('email')->nullable(); // For failed attempts where user doesn't exist
            $table->enum('event_type', [
                'login_success',
                'login_failed', 
                'logout',
                'password_changed',
                'two_factor_enabled',
                'two_factor_disabled',
                'password_reset_requested',
                'password_reset_completed',
                'email_verified',
                'account_locked',
                'account_unlocked',
                'suspicious_activity'
            ]);
            $table->string('ip_address');
            $table->text('user_agent');
            $table->json('metadata')->nullable(); // Additional context
            $table->string('guard')->nullable(); // Which guard was used
            $table->enum('risk_level', ['low', 'medium', 'high'])->default('low');
            $table->timestamps();
            
            // Indexes for efficient querying
            $table->index(['user_id', 'event_type', 'created_at']);
            $table->index(['email', 'event_type', 'created_at']);
            $table->index(['ip_address', 'created_at']);
            $table->index('risk_level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auth_audit_logs');
    }
};

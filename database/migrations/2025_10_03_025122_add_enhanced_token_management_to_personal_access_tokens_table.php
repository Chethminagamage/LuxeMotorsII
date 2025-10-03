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
        // Add columns one by one and handle existing columns gracefully
        try {
            Schema::table('personal_access_tokens', function (Blueprint $table) {
                $table->string('device_name')->nullable();
            });
        } catch (\Exception $e) {
            // Column might already exist, continue
        }
        
        try {
            Schema::table('personal_access_tokens', function (Blueprint $table) {
                $table->string('ip_address', 45)->nullable();
            });
        } catch (\Exception $e) {
            // Column might already exist, continue
        }
        
        try {
            Schema::table('personal_access_tokens', function (Blueprint $table) {
                $table->integer('usage_count')->default(0);
            });
        } catch (\Exception $e) {
            // Column might already exist, continue
        }
        
        try {
            Schema::table('personal_access_tokens', function (Blueprint $table) {
                $table->json('metadata')->nullable();
            });
        } catch (\Exception $e) {
            // Column might already exist, continue
        }
        
        try {
            Schema::table('personal_access_tokens', function (Blueprint $table) {
                $table->boolean('is_revoked')->default(false);
            });
        } catch (\Exception $e) {
            // Column might already exist, continue
        }
        
        try {
            Schema::table('personal_access_tokens', function (Blueprint $table) {
                $table->enum('token_type', ['api', 'admin', 'temporary'])->default('api');
            });
        } catch (\Exception $e) {
            // Column might already exist, continue
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('personal_access_tokens', function (Blueprint $table) {
            $table->dropColumn([
                'device_name',
                'ip_address', 
                'usage_count',
                'metadata',
                'is_revoked',
                'token_type'
            ]);
        });
    }
};

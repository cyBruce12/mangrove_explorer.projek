<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('advisories', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['tidal', 'closure', 'weather', 'info']);
            // UBAH BARIS DI BAWAH INI MENJADI 'low'
            $table->enum('severity', ['low', 'medium', 'high', 'critical'])->default('low'); 
            
            $table->string('title', 200);
            $table->text('body');
            $table->foreignId('route_id')->nullable()->constrained('routes')->nullOnDelete();
            $table->foreignId('hazard_zone_id')->nullable()->constrained('hazard_zones')->nullOnDelete();
            $table->timestamp('starts_at');
            $table->timestamp('ends_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['is_active', 'starts_at', 'ends_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('advisories');
    }
};
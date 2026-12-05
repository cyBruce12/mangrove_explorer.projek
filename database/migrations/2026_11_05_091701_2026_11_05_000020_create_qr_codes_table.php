<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('qr_codes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gate_id')->nullable()->constrained('gates')->nullOnDelete();
            $table->foreignId('poi_id')->nullable()->constrained('pois')->nullOnDelete();
            $table->char('token_hash', 64)->unique();
            $table->char('nonce', 36);
            $table->timestamp('expires_at')->index();
            $table->boolean('is_active')->default(true)->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['gate_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qr_codes');
    }
};
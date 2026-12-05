<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scan_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_session_id')->nullable()->constrained('visit_sessions')->nullOnDelete();
            $table->string('image_url', 500)->nullable();
            $table->foreignId('species_id')->nullable()->constrained('species')->nullOnDelete();
            $table->decimal('confidence', 4, 3)->nullable();
            $table->enum('source', ['ondevice', 'cloud'])->default('ondevice');
            $table->char('client_uuid', 36)->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scan_logs');
    }
};
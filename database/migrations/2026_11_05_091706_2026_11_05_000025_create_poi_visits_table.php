<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('poi_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_session_id')->constrained('visit_sessions')->cascadeOnDelete();
            $table->foreignId('poi_id')->constrained('pois')->cascadeOnDelete();
            $table->char('client_uuid', 36)->unique();
            $table->enum('method', ['geofence', 'qr_checkpoint', 'manual'])->default('geofence');
            $table->timestamp('visited_at');
            $table->timestamps();

            $table->unique(['visit_session_id', 'poi_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('poi_visits');
    }
};
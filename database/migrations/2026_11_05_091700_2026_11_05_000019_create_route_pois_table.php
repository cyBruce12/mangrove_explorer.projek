<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('route_pois', function (Blueprint $table) {
            $table->id();
            $table->foreignId('route_id')->constrained('routes')->cascadeOnDelete();
            $table->foreignId('poi_id')->constrained('pois')->cascadeOnDelete();
            $table->unsignedSmallInteger('sequence');
            $table->decimal('distance_from_start_m', 8, 2)->default(0);
            $table->timestamps();

            $table->unique(['route_id', 'sequence']);
            $table->index(['route_id', 'poi_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('route_pois');
    }
};
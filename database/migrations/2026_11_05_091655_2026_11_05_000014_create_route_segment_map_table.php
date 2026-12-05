<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('route_segment_map', function (Blueprint $table) {
            $table->id();
            $table->foreignId('route_id')->constrained('routes')->cascadeOnDelete();
            $table->foreignId('route_segment_id')->constrained('route_segments')->cascadeOnDelete();
            $table->unsignedSmallInteger('sequence');
            $table->boolean('is_reverse')->default(false);
            $table->timestamps();

            $table->unique(['route_id', 'sequence']);
            $table->index(['route_id', 'route_segment_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('route_segment_map');
    }
};
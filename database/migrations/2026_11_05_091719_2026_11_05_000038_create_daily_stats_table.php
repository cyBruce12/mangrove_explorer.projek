<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_stats', function (Blueprint $table) {
            $table->id();
            $table->date('stat_date');
            $table->foreignId('route_id')->nullable()->constrained('routes')->nullOnDelete();
            $table->unsignedInteger('total_visits')->default(0);
            $table->unsignedInteger('total_distance_m')->default(0);
            $table->unsignedInteger('total_duration_min')->default(0);
            $table->timestamps();

            $table->unique(['stat_date', 'route_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_stats');
    }
};
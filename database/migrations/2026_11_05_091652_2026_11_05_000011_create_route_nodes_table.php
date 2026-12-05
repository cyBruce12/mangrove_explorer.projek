<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('route_nodes', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            // NOT NULL agar bisa diberi spatial index
            $table->geometry('location', subtype: 'point', srid: 4326);
            $table->enum('kind', ['junction', 'waypoint', 'gate', 'poi'])->default('junction');
            $table->timestamps();

            $table->spatialIndex('location');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('route_nodes');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('route_segments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_node_id')->constrained('route_nodes')->restrictOnDelete();
            $table->foreignId('to_node_id')->constrained('route_nodes')->restrictOnDelete();
            $table->geometry('geometry', subtype: 'linestring', srid: 4326);
            $table->decimal('length_m', 8, 2);
            $table->enum('surface', ['boardwalk', 'dirt', 'mixed'])->default('boardwalk');
            $table->boolean('tidal_restricted')->default(false);
            $table->boolean('is_oneway')->default(false);
            $table->timestamps();

            $table->spatialIndex('geometry');
        });

        DB::statement('ALTER TABLE route_segments ADD CONSTRAINT chk_seg_nodes CHECK (from_node_id <> to_node_id)');
    }

    public function down(): void
    {
        Schema::dropIfExists('route_segments');
    }
};
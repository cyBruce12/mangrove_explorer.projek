<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gates', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 120);
            $table->string('description', 255)->nullable();
            // Kolom spasial nullable TIDAK diberi spatial index
            $table->geometry('location', subtype: 'point', srid: 4326)->nullable();
            $table->unsignedSmallInteger('capacity_per_day')->default(0); 
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gates');
    }
};
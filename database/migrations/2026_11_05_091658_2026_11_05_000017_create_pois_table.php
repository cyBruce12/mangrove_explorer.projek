<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pois', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->geometry('location', subtype: 'point', srid: 4326);
            $table->decimal('radius_m', 5, 2)->default(20); 
            $table->enum('category', ['edukasi', 'ekologi', 'riset', 'safety'])->default('edukasi');
            $table->foreignId('species_id')->nullable()->constrained('species')->nullOnDelete();
            $table->string('cover_url', 500)->nullable();
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft')->index();
            $table->timestamps();
            $table->softDeletes();

            $table->spatialIndex('location');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pois');
    }
};
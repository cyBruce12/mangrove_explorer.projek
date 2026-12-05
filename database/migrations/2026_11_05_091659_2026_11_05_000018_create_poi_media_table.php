<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('poi_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('poi_id')->constrained('pois')->cascadeOnDelete();
            $table->enum('type', ['image', 'audio', 'video'])->default('image');
            $table->string('url', 500);
            $table->string('caption', 255)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->unsignedInteger('size_bytes')->nullable();
            $table->string('mime_type', 100)->nullable();
            $table->timestamps();

            $table->index(['poi_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('poi_media');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('species', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('scientific_name', 150);
            $table->string('common_name', 150)->nullable();
            $table->string('family', 100)->nullable();
            $table->text('description')->nullable();
            $table->string('photo_url', 500)->nullable();
            $table->enum('status', ['draft', 'published'])->default('published')->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('species');
    }
};
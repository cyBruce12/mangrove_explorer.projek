<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('research_exports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requested_by')->constrained('users')->restrictOnDelete();
            $table->enum('type', ['visits', 'spatial', 'sensors']);
            $table->enum('format', ['csv', 'geojson']);
            $table->json('filters')->nullable();
            $table->enum('status', ['queued', 'running', 'ready', 'failed'])->default('queued')->index();
            $table->string('file_path', 500)->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('research_exports');
    }
};
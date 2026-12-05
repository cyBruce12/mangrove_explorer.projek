<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offline_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('route_id')->nullable()->constrained('routes')->nullOnDelete();
            $table->unsignedInteger('version');
            $table->string('file_path', 500);
            $table->unsignedBigInteger('size_bytes')->default(0);
            $table->char('sha256', 64);
            $table->json('manifest')->nullable();
            $table->enum('status', ['building', 'ready', 'failed'])->default('building')->index();
            $table->timestamp('built_at')->nullable();
            $table->timestamps();

            $table->unique(['route_id', 'version']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offline_packages');
    }
};
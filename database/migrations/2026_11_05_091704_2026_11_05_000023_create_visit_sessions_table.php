<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visit_sessions', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('gate_id')->constrained('gates')->restrictOnDelete();
            $table->foreignId('route_id')->nullable()->constrained('routes')->nullOnDelete();
            $table->enum('status', [
                'checked_in', 'in_progress', 'completed', 'abandoned', 'emergency',
            ])->default('checked_in')->index();
            $table->unsignedInteger('package_version')->nullable();
            $table->unsignedTinyInteger('party_size')->default(1);
            $table->timestamp('checked_in_at');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->unsignedInteger('distance_m')->default(0);
            $table->geometry('last_position', subtype: 'point', srid: 4326)->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->json('device_info')->nullable();
            $table->timestamps();

            $table->index(['status', 'last_seen_at']);
            $table->index(['user_id', 'checked_in_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visit_sessions');
    }
};
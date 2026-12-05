<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('consents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('type', ['location', 'terms', 'privacy'])->index();
            $table->string('version', 20);
            $table->boolean('granted')->default(true);
            $table->timestamp('granted_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->char('ip_hash', 64)->nullable();
            $table->timestamps();
            $table->index(['user_id', 'type', 'granted']);
        });
    }
    public function down(): void { Schema::dropIfExists('consents'); }
};
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('otp_codes', function (Blueprint $table) {
            $table->id();
            $table->string('recipient', 190)->index();
            $table->char('code_hash', 64);
            $table->enum('purpose', ['login', 'reset', 'verify'])->default('login');
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('expires_at');
            $table->timestamp('consumed_at')->nullable();
            $table->timestamps();
            $table->index(['recipient', 'purpose', 'consumed_at']);
        });
    }
    public function down(): void { Schema::dropIfExists('otp_codes'); }
};
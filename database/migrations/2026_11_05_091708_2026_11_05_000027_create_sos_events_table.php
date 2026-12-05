<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sos_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_session_id')->constrained('visit_sessions')->cascadeOnDelete();
            $table->foreignId('alert_id')->nullable()->constrained('alerts')->nullOnDelete();
            $table->uuid('client_uuid')->unique();
            $table->geometry('location', subtype: 'point', srid: 4326)->nullable();
            $table->decimal('accuracy_m', 6, 2)->nullable();
            $table->enum('category', ['injury', 'lost', 'tidal', 'other'])->nullable();
            $table->string('message', 500)->nullable();
            $table->enum('status', ['open', 'dispatched', 'resolved', 'false_alarm'])->default('open')->index();
            $table->timestamp('triggered_at');
            $table->timestamp('received_at')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('resolution_note')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'received_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sos_events');
    }
};
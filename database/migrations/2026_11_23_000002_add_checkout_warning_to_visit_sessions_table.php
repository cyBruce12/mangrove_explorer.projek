<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('visit_sessions', function (Blueprint $table) {
            $table->timestamp('checkout_warning_at')->nullable()->after('ended_at');
            $table->string('checkout_warning_message', 500)->nullable()->after('checkout_warning_at');
        });
    }

    public function down(): void
    {
        Schema::table('visit_sessions', function (Blueprint $table) {
            $table->dropColumn(['checkout_warning_at', 'checkout_warning_message']);
        });
    }
};

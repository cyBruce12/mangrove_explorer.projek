<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('qr_codes', function (Blueprint $table) {
            $table->string('plain_token', 128)->nullable()->after('token_hash');
            $table->timestamp('used_at')->nullable()->after('is_active');
            $table->foreignId('used_by_user_id')->nullable()->after('used_at')->constrained('users')->nullOnDelete();
            $table->foreignId('used_by_session_id')->nullable()->after('used_by_user_id')->constrained('visit_sessions')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('qr_codes', function (Blueprint $table) {
            $table->dropForeign(['used_by_user_id']);
            $table->dropForeign(['used_by_session_id']);
            $table->dropColumn(['plain_token', 'used_at', 'used_by_user_id', 'used_by_session_id']);
        });
    }
};

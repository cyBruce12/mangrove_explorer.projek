<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('visit_sessions', function (Blueprint $table) {
            if (!Schema::hasColumn('visit_sessions', 'group_members')) {
                $table->json('group_members')->nullable()->after('party_size');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'group_members')) {
                $table->json('group_members')->nullable()->after('organization');
            }
        });
    }

    public function down(): void
    {
        Schema::table('visit_sessions', function (Blueprint $table) {
            if (Schema::hasColumn('visit_sessions', 'group_members')) {
                $table->dropColumn('group_members');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'group_members')) {
                $table->dropColumn('group_members');
            }
        });
    }
};

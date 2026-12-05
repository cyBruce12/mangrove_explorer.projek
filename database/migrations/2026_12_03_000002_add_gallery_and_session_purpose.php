<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('routes') && !Schema::hasColumn('routes', 'gallery_images')) {
            Schema::table('routes', function (Blueprint $table) {
                $table->json('gallery_images')->nullable()->after('cover_url');
            });
        }

        if (Schema::hasTable('visit_sessions') && !Schema::hasColumn('visit_sessions', 'visit_purpose_id')) {
            Schema::table('visit_sessions', function (Blueprint $table) {
                $table->foreignId('visit_purpose_id')
                    ->nullable()
                    ->after('route_id')
                    ->constrained('visit_purposes')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('routes') && Schema::hasColumn('routes', 'gallery_images')) {
            Schema::table('routes', function (Blueprint $table) {
                $table->dropColumn('gallery_images');
            });
        }

        if (Schema::hasTable('visit_sessions') && Schema::hasColumn('visit_sessions', 'visit_purpose_id')) {
            Schema::table('visit_sessions', function (Blueprint $table) {
                $table->dropConstrainedForeignId('visit_purpose_id');
            });
        }
    }
};

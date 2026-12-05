<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            CREATE TABLE location_logs (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                visit_session_id BIGINT UNSIGNED NOT NULL,
                client_uuid CHAR(36) NOT NULL,
                location POINT NOT NULL SRID 4326,
                accuracy_m DECIMAL(6,2) NULL,
                speed_mps DECIMAL(5,2) NULL,
                snapped_progress_m INT UNSIGNED NULL,
                recorded_at DATETIME NOT NULL,
                received_at DATETIME NOT NULL,
                PRIMARY KEY (id),
                UNIQUE KEY uq_loc_client (client_uuid, recorded_at),
                KEY idx_loc_session (visit_session_id, recorded_at),
                KEY idx_loc_recorded_at (recorded_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci
        ");
    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS location_logs');
    }
};
<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class CleanOperationalData extends Command
{
    protected $signature = 'mangrove:clean-data {--force : Jalankan pembersihan tanpa konfirmasi interaktif}';

    protected $description = 'Membersihkan data uji coba (daftar kunjungan, statistik, SOS darurat, peringatan, dan pengunjung dummy) sebelum hosting tanpa menghapus data master & akun admin.';

    public function handle(): int
    {
        if (!$this->option('force') && !$this->confirm('Apakah Anda yakin ingin membersihkan seluruh data kunjungan, statistik, SOS darurat, dan peringatan? Data admin, rute, dan POI akan tetap dipertahankan.')) {
            $this->warn('Pembersihan dibatalkan.');
            return self::INVALID;
        }

        $tablesToClear = [
            'notification_logs',
            'sos_events',
            'alerts',
            'location_logs',
            'poi_visits',
            'scan_logs',
            'chat_logs',
            'user_achievements',
            'daily_stats',
            'research_exports',
            'visit_sessions',
        ];

        $beforeCounts = [];
        foreach ($tablesToClear as $table) {
            if (Schema::hasTable($table)) {
                $beforeCounts[$table] = DB::table($table)->count();
            }
        }

        $visitorUserIds = [];
        if (Schema::hasTable('users') && Schema::hasTable('roles')) {
            $visitorRoleId = DB::table('roles')->where('code', 'visitor')->value('id');
            if ($visitorRoleId) {
                $visitorUserIds = DB::table('users')
                    ->where('role_id', $visitorRoleId)
                    ->pluck('id')
                    ->all();
            }
        }
        $beforeCounts['visitor_users'] = count($visitorUserIds);

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        try {
            foreach ($tablesToClear as $table) {
                if (Schema::hasTable($table)) {
                    DB::table($table)->truncate();
                }
            }

            if (Schema::hasTable('qr_codes')) {
                DB::table('qr_codes')->truncate();
            }

            if (!empty($visitorUserIds)) {
                if (Schema::hasTable('consents')) {
                    DB::table('consents')->whereIn('user_id', $visitorUserIds)->delete();
                }
                if (Schema::hasTable('personal_access_tokens')) {
                    DB::table('personal_access_tokens')
                        ->where('tokenable_type', 'App\\Models\\User')
                        ->whereIn('tokenable_id', $visitorUserIds)
                        ->delete();
                }
                if (Schema::hasTable('api_tokens')) {
                    DB::table('api_tokens')
                        ->where('tokenable_type', 'App\\Models\\User')
                        ->whereIn('tokenable_id', $visitorUserIds)
                        ->delete();
                }
                DB::table('users')->whereIn('id', $visitorUserIds)->delete();
            }
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        }

        // Bersihkan file sementara hasil ekspor di storage/app/exports
        $exportsDir = storage_path('app/exports');
        $deletedFiles = 0;
        if (is_dir($exportsDir)) {
            foreach (File::files($exportsDir) as $file) {
                if ($file->getFilename() !== '.gitignore') {
                    @unlink($file->getPathname());
                    $deletedFiles++;
                }
            }
        }

        $this->info('Pembersihan data operasional selesai:');
        foreach ($tablesToClear as $table) {
            if (Schema::hasTable($table)) {
                $after = DB::table($table)->count();
                $this->line(sprintf(' - %-22s: %d -> %d baris', $table, $beforeCounts[$table] ?? 0, $after));
            }
        }
        $remainingVisitors = isset($visitorRoleId)
            ? DB::table('users')->where('role_id', $visitorRoleId)->count()
            : 0;
        $this->line(sprintf(' - %-22s: %d -> %d akun', 'visitor_users', $beforeCounts['visitor_users'], $remainingVisitors));
        $this->line(" - File ekspor sementara dihapus: {$deletedFiles} file");

        return self::SUCCESS;
    }
}

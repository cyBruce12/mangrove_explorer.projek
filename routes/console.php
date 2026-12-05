<?php

use Illuminate\Support\Facades\Schedule;

/**
 * ============================================================
 * JADWAL OTOMATIS MANGROVE EXPLORE
 * ============================================================
 */

// 1. Rules Engine Alert (Berjalan setiap menit)
// Mengevaluasi sesi aktif: idle, overdue, off-route, dll.
Schedule::command('alerts:evaluate')
    ->everyMinute()
    ->withoutOverlapping();

// 2. Menutup Sesi Menggantung (Setiap jam)
// Sesi tanpa posisi > 6 jam akan ditandai 'abandoned'
Schedule::command('visits:close-stale')
    ->hourly()
    ->withoutOverlapping();

// 3. Agregasi Daily Stats (Setiap hari jam 01:00)
// Mengisi tabel daily_stats untuk laporan
Schedule::command('stats:build-daily')
    ->dailyAt('01:00')
    ->withoutOverlapping();

// 4. Pruning location_logs (Setiap hari jam 02:00)
// Menambah partisi bulan depan & menghapus log > 90 hari
Schedule::command('tracking:prune')
    ->dailyAt('02:00')
    ->withoutOverlapping();

// 5. Membersihkan token kedaluwarsa (Setiap hari jam 03:00)
Schedule::command('sanctum:prune-expired')
    ->dailyAt('03:00');

// 6. Menghapus file ekspor riset > 7 hari (Setiap hari jam 03:30)
Schedule::command('research:prune-exports')
    ->dailyAt('03:30')
    ->withoutOverlapping();
-- ============================================================================
-- Skrip Pembersihan Data Uji Coba Sebelum Hosting (`mangrove`)
-- ============================================================================
-- Membersihkan:
--   1. Daftar Kunjungan & Pelacakan (`visit_sessions`, `location_logs`, `poi_visits`, `scan_logs`, `chat_logs`)
--   2. Rekap & Statistik (`daily_stats`, `research_exports`, `user_achievements`)
--   3. SOS Darurat (`sos_events`, `notification_logs`)
--   4. Peringatan (`alerts`)
--   5. Token QR terpakai (`qr_codes`) & akun pengunjung uji coba (`users` role `visitor`)
--
-- TETAP DIPERTAHANKAN:
--   - Akun Admin / Super Admin / Ranger (`users`, `passkeys`, `roles`, `permissions`)
--   - Data Master Rute, Titik POI, Media, Gerbang, Spesies, Tujuan Kunjungan, Pengaturan
-- ============================================================================

USE `mangrove`;

SET FOREIGN_KEY_CHECKS = 0;

TRUNCATE TABLE `notification_logs`;
TRUNCATE TABLE `sos_events`;
TRUNCATE TABLE `alerts`;
TRUNCATE TABLE `location_logs`;
TRUNCATE TABLE `poi_visits`;
TRUNCATE TABLE `scan_logs`;
TRUNCATE TABLE `chat_logs`;
TRUNCATE TABLE `user_achievements`;
TRUNCATE TABLE `daily_stats`;
TRUNCATE TABLE `research_exports`;
TRUNCATE TABLE `visit_sessions`;
TRUNCATE TABLE `qr_codes`;

-- Hapus consent, token API, dan akun pengunjung dummy (admin tetap aman)
DELETE c FROM `consents` c
INNER JOIN `users` u ON u.`id` = c.`user_id`
INNER JOIN `roles` r ON r.`id` = u.`role_id`
WHERE r.`code` = 'visitor';

DELETE pat FROM `personal_access_tokens` pat
INNER JOIN `users` u ON u.`id` = pat.`tokenable_id` AND pat.`tokenable_type` = 'App\\Models\\User'
INNER JOIN `roles` r ON r.`id` = u.`role_id`
WHERE r.`code` = 'visitor';

DELETE atok FROM `api_tokens` atok
INNER JOIN `users` u ON u.`id` = atok.`tokenable_id` AND atok.`tokenable_type` = 'App\\Models\\User'
INNER JOIN `roles` r ON r.`id` = u.`role_id`
WHERE r.`code` = 'visitor';

DELETE u FROM `users` u
INNER JOIN `roles` r ON r.`id` = u.`role_id`
WHERE r.`code` = 'visitor';

SET FOREIGN_KEY_CHECKS = 1;

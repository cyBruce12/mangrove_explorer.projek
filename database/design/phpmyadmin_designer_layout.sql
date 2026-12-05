-- ============================================================================
-- Tata Letak Rapi Desainer phpMyAdmin untuk Database `mangrove`
-- ============================================================================
-- Cara Pakai:
-- 1. Buka phpMyAdmin -> pilih database `phpmyadmin` (atau tab SQL di phpMyAdmin).
-- 2. Pastikan fitur Configuration Storage (`pma__pdf_pages`, `pma__table_coords`)
--    sudah aktif di phpMyAdmin Anda (bawaan Laragon/XAMPP/Herd phpMyAdmin).
-- 3. Impor atau jalankan seluruh SQL ini di tab SQL.
-- 4. Buka database `mangrove` -> klik tab **Desainer (Designer)**.
-- 5. Klik ikon **Muat halaman (Load page)** lalu pilih:
--    "Mangrove Explorer - Tata Letak Rapi".
--    (Jika ingin langsung otomatis tampil, jalankan query `UPDATE` opsional
--     atau pilih halaman tersebut dari toolbar Desainer phpMyAdmin).
-- ============================================================================

USE `phpmyadmin`;

SET @target_db = 'mangrove';
SET @layout_name = 'Mangrove Explorer - Tata Letak Rapi';

-- Hapus tata letak lama dengan nama yang sama agar bisa diimpor ulang dengan bersih
DELETE tc
FROM `pma__table_coords` tc
INNER JOIN `pma__pdf_pages` pp
    ON tc.`db_name` = pp.`db_name`
   AND tc.`pdf_page_number` = pp.`page_nr`
WHERE pp.`db_name` = @target_db
  AND pp.`page_descr` = @layout_name;

DELETE FROM `pma__pdf_pages`
WHERE `db_name` = @target_db
  AND `page_descr` = @layout_name;

-- Buat halaman Desainer baru
INSERT INTO `pma__pdf_pages` (`db_name`, `page_descr`)
VALUES (@target_db, @layout_name);

SET @page_id = LAST_INSERT_ID();

-- ============================================================================
-- KOORDINAT TABEL TERSTRUKTUR (6 KLASTER DOMAIN, BEBAS TUMPUK)
-- Jarak antar kolom ~320-340px, jarak vertikal disesuaikan jumlah kolom tabel
-- ============================================================================
INSERT INTO `pma__table_coords` (`db_name`, `table_name`, `pdf_page_number`, `x`, `y`) VALUES
-- --------------------------------------------------------------------------
-- KLASTER 1: AUTENTIKASI, PERAN & PENGGUNA (Kiri Atas)
-- --------------------------------------------------------------------------
(@target_db, 'roles',                  @page_id,   40,   40),
(@target_db, 'role_permission',        @page_id,   40,  260),
(@target_db, 'permissions',            @page_id,   40,  480),
(@target_db, 'visit_purposes',         @page_id,   40,  700),
(@target_db, 'api_tokens',             @page_id,   40, 1000),

(@target_db, 'users',                  @page_id,  360,   40),
(@target_db, 'passkeys',               @page_id,  360,  640),
(@target_db, 'consents',               @page_id,  360,  960),

(@target_db, 'sessions',               @page_id,  700,   40),
(@target_db, 'audit_logs',             @page_id,  700,  260),
(@target_db, 'password_reset_tokens',  @page_id,  700,  580),
(@target_db, 'otp_codes',              @page_id,  700,  740),
(@target_db, 'personal_access_tokens', @page_id,  700, 1000),

-- --------------------------------------------------------------------------
-- KLASTER 2: RUTE, NAVIGASI SPASIAL & GERBANG (Tengah Atas)
-- --------------------------------------------------------------------------
(@target_db, 'gates',                  @page_id, 1040,   40),
(@target_db, 'routes',                 @page_id, 1040,  340),
(@target_db, 'route_segment_map',      @page_id, 1040,  800),

(@target_db, 'offline_packages',       @page_id, 1380,   40),
(@target_db, 'daily_stats',            @page_id, 1380,  360),
(@target_db, 'route_segments',         @page_id, 1380,  600),
(@target_db, 'route_nodes',            @page_id, 1380,  900),

-- --------------------------------------------------------------------------
-- KLASTER 3: POI, SPESIES & QR EDUKASI (Kanan Atas)
-- --------------------------------------------------------------------------
(@target_db, 'qr_codes',               @page_id, 1720,   40),
(@target_db, 'route_pois',             @page_id, 1720,  450),
(@target_db, 'pois',                   @page_id, 1720,  690),

(@target_db, 'poi_media',              @page_id, 2060,   40),
(@target_db, 'species',                @page_id, 2060,  340),
(@target_db, 'knowledge_chunks',       @page_id, 2060,  660),

-- --------------------------------------------------------------------------
-- KLASTER 4: KUNJUNGAN, TRACKING & INTERAKSI PENGUNJUNG (Kiri Bawah)
-- --------------------------------------------------------------------------
(@target_db, 'location_logs',          @page_id,   40, 1300),
(@target_db, 'poi_visits',             @page_id,   40, 1600),

(@target_db, 'visit_sessions',         @page_id,  360, 1300),

(@target_db, 'scan_logs',              @page_id,  700, 1300),
(@target_db, 'chat_logs',              @page_id,  700, 1580),

-- --------------------------------------------------------------------------
-- KLASTER 5: KESELAMATAN, PERINGATAN & SOS (Tengah Bawah)
-- --------------------------------------------------------------------------
(@target_db, 'alerts',                 @page_id, 1040, 1300),
(@target_db, 'sos_events',             @page_id, 1040, 1720),

(@target_db, 'advisories',             @page_id, 1380, 1300),
(@target_db, 'hazard_zones',           @page_id, 1380, 1680),
(@target_db, 'notification_logs',      @page_id, 1380, 1980),

-- --------------------------------------------------------------------------
-- KLASTER 6: GAMIFIKASI, SENSOR IoT & SISTEM / RISET (Kanan Bawah)
-- --------------------------------------------------------------------------
(@target_db, 'user_achievements',      @page_id, 1720, 1300),
(@target_db, 'achievements',           @page_id, 1720, 1500),
(@target_db, 'research_exports',       @page_id, 1720, 1780),
(@target_db, 'migrations',             @page_id, 1720, 2060),

(@target_db, 'sensors',                @page_id, 2060, 1300),
(@target_db, 'sensor_readings',        @page_id, 2060, 1520),
(@target_db, 'settings',               @page_id, 2060, 1780),
(@target_db, 'jobs',                   @page_id, 2060, 2020);

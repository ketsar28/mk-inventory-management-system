-- Fix database structure by dropping unnecessary tables and columns
-- Run this script to clean up the database structure
-- Drop activity log table if exists
DROP TABLE IF EXISTS tb_activity_log;
-- Drop settings table if exists
DROP TABLE IF EXISTS tb_settings;
-- Remove min_stock column from inventory table if exists
SET @var = NULL;
SELECT COUNT(*) INTO @var
FROM information_schema.columns
WHERE table_schema = DATABASE()
    AND table_name = 'tb_inventory'
    AND column_name = 'min_stock';
SET @sql = IF(
        @var > 0,
        'ALTER TABLE tb_inventory DROP COLUMN min_stock',
        'SELECT 1'
    );
PREPARE stmt
FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
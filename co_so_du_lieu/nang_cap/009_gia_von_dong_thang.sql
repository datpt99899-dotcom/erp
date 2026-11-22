-- Giá vốn bình quân gia quyền di động và khóa sổ theo tháng. Chạy được nhiều lần.
SET NAMES utf8mb4;

SET @c = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'ton_kho' AND COLUMN_NAME = 'gia_von');
SET @s = IF(@c = 0, 'ALTER TABLE `ton_kho` ADD COLUMN `gia_von` DECIMAL(18,4) NOT NULL DEFAULT 0', 'SELECT 1');
PREPARE q FROM @s; EXECUTE q; DEALLOCATE PREPARE q;

SET @c = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'so_kho' AND COLUMN_NAME = 'gia_von');
SET @s = IF(@c = 0, 'ALTER TABLE `so_kho` ADD COLUMN `gia_von` DECIMAL(18,4) NULL COMMENT ''giá vốn đơn vị của dòng sổ''', 'SELECT 1');
PREPARE q FROM @s; EXECUTE q; DEALLOCATE PREPARE q;

CREATE TABLE IF NOT EXISTS `ky_khoa_so` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `nam` SMALLINT NOT NULL,
  `thang` TINYINT NOT NULL,
  `da_dong` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_dong_id` BIGINT UNSIGNED NULL,
  `ngay_dong` DATETIME NULL,
  `nguoi_mo_id` BIGINT UNSIGNED NULL,
  `ngay_mo` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ux_kks` (`cong_ty_id`, `nam`, `thang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

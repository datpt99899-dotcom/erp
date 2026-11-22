-- Chụp số lượng và giá vốn tồn kho cuối tháng khi đóng tháng. Chạy được nhiều lần.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `ky_khoa_so_ton` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `nam` SMALLINT NOT NULL,
  `thang` TINYINT NOT NULL,
  `kho_id` BIGINT UNSIGNED NOT NULL,
  `mat_hang_id` BIGINT UNSIGNED NOT NULL,
  `so_luong` DECIMAL(18,3) NOT NULL,
  `gia_von` DECIMAL(18,4) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ux_kkst` (`cong_ty_id`, `nam`, `thang`, `kho_id`, `mat_hang_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

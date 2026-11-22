-- Đa tiền tệ ở mức đơn hàng: danh mục tiền tệ, tỷ giá theo ngày, đơn hàng bán/mua có thể lập bằng ngoại tệ (sổ sách vẫn bằng VND). Chạy được nhiều lần.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `tien_te` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ma` VARCHAR(40) NOT NULL,
  `ten` VARCHAR(150) NOT NULL,
  `ky_hieu` VARCHAR(10) NULL,
  `mo_ta` VARCHAR(500) NULL,
  `thu_tu` INT NOT NULL DEFAULT 0,
  `la_mac_dinh` TINYINT(1) NOT NULL DEFAULT 0,
  `la_he_thong` TINYINT(1) NOT NULL DEFAULT 0,
  `dang_hoat_dong` TINYINT(1) NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_tien_te_ma` (`cong_ty_id`,`ma`),
  CONSTRAINT `fk_tien_te_ct` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ty_gia` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `tien_te_id` BIGINT UNSIGNED NOT NULL,
  `ngay` DATE NOT NULL,
  `ty_gia` DECIMAL(18,4) NOT NULL COMMENT 'số VND cho 1 đơn vị ngoại tệ',
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_ty_gia` (`cong_ty_id`,`tien_te_id`,`ngay`),
  CONSTRAINT `fk_ty_gia_tt` FOREIGN KEY (`tien_te_id`) REFERENCES `tien_te` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `don_hang_khach` ADD COLUMN IF NOT EXISTS `tien_te_id` BIGINT UNSIGNED NULL AFTER `tong_thanh_toan`;
ALTER TABLE `don_hang_khach` ADD COLUMN IF NOT EXISTS `ty_gia` DECIMAL(18,4) NOT NULL DEFAULT 1 AFTER `tien_te_id`;
ALTER TABLE `don_dat_ncc` ADD COLUMN IF NOT EXISTS `tien_te_id` BIGINT UNSIGNED NULL AFTER `tong_thanh_toan`;
ALTER TABLE `don_dat_ncc` ADD COLUMN IF NOT EXISTS `ty_gia` DECIMAL(18,4) NOT NULL DEFAULT 1 AFTER `tien_te_id`;
ALTER TABLE `don_hang_khach_dong` ADD COLUMN IF NOT EXISTS `don_gia_ngoai_te` DECIMAL(18,4) NULL AFTER `don_gia`;
ALTER TABLE `don_dat_ncc_dong` ADD COLUMN IF NOT EXISTS `don_gia_ngoai_te` DECIMAL(18,4) NULL AFTER `don_gia`;

INSERT IGNORE INTO `tien_te` (cong_ty_id, ma, ten, ky_hieu, thu_tu, la_he_thong)
SELECT c.id, v.ma, v.ten, v.kh, v.tt, 0 FROM cong_ty c JOIN (
  SELECT 'USD' ma, 'Đô la Mỹ' ten, '$' kh, 1 tt UNION ALL SELECT 'EUR', 'Euro', '€', 2 UNION ALL SELECT 'JPY', 'Yên Nhật', '¥', 3
) v;

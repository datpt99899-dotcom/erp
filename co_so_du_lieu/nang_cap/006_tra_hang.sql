-- Giai đoạn 10: trả lại hàng (khách và nhà cung cấp). Chạy được nhiều lần.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `tra_lai_hang_khach` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `so` VARCHAR(30) NOT NULL,
  `ngay` DATE NOT NULL,
  `chi_nhanh_id` BIGINT UNSIGNED NOT NULL,
  `kho_id` BIGINT UNSIGNED NOT NULL,
  `don_id` BIGINT UNSIGNED NOT NULL,
  `doi_tac_id` BIGINT UNSIGNED NOT NULL,
  `ly_do` VARCHAR(500) NULL,
  `tong_tien_hang` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `tong_chiet_khau` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `tong_thue` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `tong_thanh_toan` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `da_ghi_so` TINYINT(1) NOT NULL DEFAULT 0,
  `phien_ban` INT NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_sua` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ux_tra_lai_hang_khach_so` (`cong_ty_id`, `so`),
  KEY `ix_tra_lai_hang_khach_don` (`cong_ty_id`, `don_id`),
  KEY `ix_tra_lai_hang_khach_dt` (`cong_ty_id`, `doi_tac_id`),
  CONSTRAINT `fk_tra_lai_hang_khach_dt` FOREIGN KEY (`doi_tac_id`) REFERENCES `doi_tac` (`id`),
  CONSTRAINT `fk_tra_lai_hang_khach_cn` FOREIGN KEY (`chi_nhanh_id`) REFERENCES `chi_nhanh` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tra_lai_hang_khach_dong` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `phieu_id` BIGINT UNSIGNED NOT NULL,
  `so_dong` INT NOT NULL,
  `don_dong_id` BIGINT UNSIGNED NOT NULL,
  `mat_hang_id` BIGINT UNSIGNED NOT NULL,
  `so_luong` DECIMAL(18,3) NOT NULL,
  `thanh_tien` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `tien_thue` DECIMAL(18,2) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `ix_tra_lai_hang_khach_d` (`cong_ty_id`, `phieu_id`),
  KEY `ix_tra_lai_hang_khach_dd` (`don_dong_id`),
  CONSTRAINT `fk_tra_lai_hang_khach_dp` FOREIGN KEY (`phieu_id`) REFERENCES `tra_lai_hang_khach` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tra_lai_hang_ncc` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `so` VARCHAR(30) NOT NULL,
  `ngay` DATE NOT NULL,
  `chi_nhanh_id` BIGINT UNSIGNED NOT NULL,
  `kho_id` BIGINT UNSIGNED NOT NULL,
  `don_id` BIGINT UNSIGNED NOT NULL,
  `doi_tac_id` BIGINT UNSIGNED NOT NULL,
  `ly_do` VARCHAR(500) NULL,
  `tong_tien_hang` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `tong_chiet_khau` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `tong_thue` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `tong_thanh_toan` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `da_ghi_so` TINYINT(1) NOT NULL DEFAULT 0,
  `phien_ban` INT NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_sua` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ux_tra_lai_hang_ncc_so` (`cong_ty_id`, `so`),
  KEY `ix_tra_lai_hang_ncc_don` (`cong_ty_id`, `don_id`),
  KEY `ix_tra_lai_hang_ncc_dt` (`cong_ty_id`, `doi_tac_id`),
  CONSTRAINT `fk_tra_lai_hang_ncc_dt` FOREIGN KEY (`doi_tac_id`) REFERENCES `doi_tac` (`id`),
  CONSTRAINT `fk_tra_lai_hang_ncc_cn` FOREIGN KEY (`chi_nhanh_id`) REFERENCES `chi_nhanh` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tra_lai_hang_ncc_dong` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `phieu_id` BIGINT UNSIGNED NOT NULL,
  `so_dong` INT NOT NULL,
  `don_dong_id` BIGINT UNSIGNED NOT NULL,
  `mat_hang_id` BIGINT UNSIGNED NOT NULL,
  `so_luong` DECIMAL(18,3) NOT NULL,
  `thanh_tien` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `tien_thue` DECIMAL(18,2) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `ix_tra_lai_hang_ncc_d` (`cong_ty_id`, `phieu_id`),
  KEY `ix_tra_lai_hang_ncc_dd` (`don_dong_id`),
  CONSTRAINT `fk_tra_lai_hang_ncc_dp` FOREIGN KEY (`phieu_id`) REFERENCES `tra_lai_hang_ncc` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Giá trị hàng trả lại đã ghi sổ của từng đơn (giá trị ròng = tong_thanh_toan - tong_tra_lai).
ALTER TABLE `don_hang_khach` ADD COLUMN IF NOT EXISTS `tong_tra_lai` DECIMAL(18,2) NOT NULL DEFAULT 0 AFTER `tong_thanh_toan`;
ALTER TABLE `don_dat_ncc` ADD COLUMN IF NOT EXISTS `tong_tra_lai` DECIMAL(18,2) NOT NULL DEFAULT 0 AFTER `tong_thanh_toan`;

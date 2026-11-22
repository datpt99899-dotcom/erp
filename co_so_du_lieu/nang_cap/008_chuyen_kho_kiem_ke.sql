-- Phiếu chuyển kho và phiếu kiểm kê. Chạy được nhiều lần.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `phieu_chuyen_kho` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `so` VARCHAR(30) NOT NULL,
  `ngay` DATE NOT NULL,
  `chi_nhanh_id` BIGINT UNSIGNED NOT NULL,
  `kho_di_id` BIGINT UNSIGNED NOT NULL,
  `kho_den_id` BIGINT UNSIGNED NOT NULL,
  `ly_do` VARCHAR(255) NULL,
  `da_ghi_so` TINYINT(1) NOT NULL DEFAULT 0,
  `phien_ban` INT NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_sua` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ux_pck_so` (`cong_ty_id`, `so`),
  KEY `ix_pck_ngay` (`cong_ty_id`, `ngay`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `phieu_chuyen_kho_dong` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `phieu_id` BIGINT UNSIGNED NOT NULL,
  `so_dong` INT NOT NULL,
  `mat_hang_id` BIGINT UNSIGNED NOT NULL,
  `so_luong` DECIMAL(18,3) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `ix_pckd` (`cong_ty_id`, `phieu_id`),
  CONSTRAINT `fk_pckd_phieu` FOREIGN KEY (`phieu_id`) REFERENCES `phieu_chuyen_kho` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `phieu_kiem_ke` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `so` VARCHAR(30) NOT NULL,
  `ngay` DATE NOT NULL,
  `chi_nhanh_id` BIGINT UNSIGNED NOT NULL,
  `kho_id` BIGINT UNSIGNED NOT NULL,
  `ly_do` VARCHAR(255) NULL,
  `da_ghi_so` TINYINT(1) NOT NULL DEFAULT 0,
  `phien_ban` INT NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_sua` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ux_pkk_so` (`cong_ty_id`, `so`),
  KEY `ix_pkk_ngay` (`cong_ty_id`, `ngay`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `phieu_kiem_ke_dong` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `phieu_id` BIGINT UNSIGNED NOT NULL,
  `so_dong` INT NOT NULL,
  `mat_hang_id` BIGINT UNSIGNED NOT NULL,
  `so_luong_thuc_te` DECIMAL(18,3) NOT NULL,
  `so_luong_so_sach` DECIMAL(18,3) NULL COMMENT 'chốt tại thời điểm ghi sổ',
  `chenh_lech` DECIMAL(18,3) NULL,
  PRIMARY KEY (`id`),
  KEY `ix_pkkd` (`cong_ty_id`, `phieu_id`),
  CONSTRAINT `fk_pkkd_phieu` FOREIGN KEY (`phieu_id`) REFERENCES `phieu_kiem_ke` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

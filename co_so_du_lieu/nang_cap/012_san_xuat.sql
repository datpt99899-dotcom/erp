-- Sản xuất: định mức nguyên vật liệu và lệnh sản xuất. Chạy được nhiều lần.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `dinh_muc` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ma` VARCHAR(30) NOT NULL,
  `ten` VARCHAR(200) NOT NULL,
  `thanh_pham_id` BIGINT UNSIGNED NOT NULL,
  `so_luong_ra` DECIMAL(18,3) NOT NULL DEFAULT 1 COMMENT 'số thành phẩm làm ra từ một mẻ',
  `chi_phi_khac` DECIMAL(18,2) NOT NULL DEFAULT 0 COMMENT 'nhân công, chi phí chung cho một mẻ',
  `dang_hoat_dong` TINYINT(1) NOT NULL DEFAULT 1,
  `ghi_chu` VARCHAR(500) NULL,
  `phien_ban` INT NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_sua` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ux_dm_ma` (`cong_ty_id`, `ma`),
  CONSTRAINT `fk_dm_tp` FOREIGN KEY (`thanh_pham_id`) REFERENCES `mat_hang` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `dinh_muc_dong` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `dinh_muc_id` BIGINT UNSIGNED NOT NULL,
  `so_dong` INT NOT NULL,
  `mat_hang_id` BIGINT UNSIGNED NOT NULL,
  `so_luong` DECIMAL(18,3) NOT NULL COMMENT 'nguyên vật liệu cho một mẻ',
  PRIMARY KEY (`id`),
  KEY `ix_dmd` (`cong_ty_id`, `dinh_muc_id`),
  CONSTRAINT `fk_dmd_dm` FOREIGN KEY (`dinh_muc_id`) REFERENCES `dinh_muc` (`id`),
  CONSTRAINT `fk_dmd_mh` FOREIGN KEY (`mat_hang_id`) REFERENCES `mat_hang` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `lenh_san_xuat` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `so` VARCHAR(30) NOT NULL,
  `ngay` DATE NOT NULL,
  `chi_nhanh_id` BIGINT UNSIGNED NOT NULL,
  `dinh_muc_id` BIGINT UNSIGNED NOT NULL,
  `so_me` DECIMAL(18,3) NOT NULL,
  `thanh_pham_id` BIGINT UNSIGNED NOT NULL,
  `so_luong_tp` DECIMAL(18,3) NOT NULL,
  `chi_phi_khac` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `kho_nvl_id` BIGINT UNSIGNED NOT NULL,
  `kho_tp_id` BIGINT UNSIGNED NOT NULL,
  `ghi_chu` VARCHAR(500) NULL,
  `gia_thanh_don_vi` DECIMAL(18,4) NULL COMMENT 'giá thành thực tế khi ghi sổ',
  `da_ghi_so` TINYINT(1) NOT NULL DEFAULT 0,
  `phien_ban` INT NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_sua` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ux_lsx_so` (`cong_ty_id`, `so`),
  KEY `ix_lsx_ngay` (`cong_ty_id`, `ngay`),
  CONSTRAINT `fk_lsx_dm` FOREIGN KEY (`dinh_muc_id`) REFERENCES `dinh_muc` (`id`),
  CONSTRAINT `fk_lsx_cn` FOREIGN KEY (`chi_nhanh_id`) REFERENCES `chi_nhanh` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `lenh_san_xuat_dong` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `lenh_id` BIGINT UNSIGNED NOT NULL,
  `so_dong` INT NOT NULL,
  `mat_hang_id` BIGINT UNSIGNED NOT NULL,
  `so_luong` DECIMAL(18,3) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `ix_lsxd` (`cong_ty_id`, `lenh_id`),
  CONSTRAINT `fk_lsxd_lenh` FOREIGN KEY (`lenh_id`) REFERENCES `lenh_san_xuat` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO day_so_chung_tu (cong_ty_id, loai_chung_tu, ten, tien_to, do_dai_so, dat_lai_theo_nam)
SELECT id, 'dinh_muc', 'Định mức sản xuất', 'DM-', 4, 0 FROM cong_ty;
INSERT IGNORE INTO day_so_chung_tu (cong_ty_id, loai_chung_tu, ten, tien_to, do_dai_so, dat_lai_theo_nam)
SELECT id, 'lenh_san_xuat', 'Lệnh sản xuất', 'LSX-', 6, 0 FROM cong_ty;

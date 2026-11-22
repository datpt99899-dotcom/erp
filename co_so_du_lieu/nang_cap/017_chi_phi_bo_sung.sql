-- Chi phí bổ sung (vận chuyển, bốc xếp, thuế nhập khẩu...) phân bổ vào giá vốn hàng của hóa đơn nhận hàng. Chạy được nhiều lần.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `chi_phi_bo_sung` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `so` VARCHAR(30) NOT NULL,
  `ngay` DATE NOT NULL,
  `hoa_don_id` BIGINT UNSIGNED NOT NULL,
  `chi_nhanh_id` BIGINT UNSIGNED NOT NULL,
  `ten_chi_phi` VARCHAR(200) NOT NULL,
  `so_tien` DECIMAL(18,2) NOT NULL,
  `cach_phan_bo` ENUM('gia_tri','so_luong') NOT NULL DEFAULT 'gia_tri',
  `ghi_chu` VARCHAR(500) NULL,
  `da_ghi_so` TINYINT(1) NOT NULL DEFAULT 0,
  `phien_ban` INT NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_sua` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ux_cpbs_so` (`cong_ty_id`, `so`),
  KEY `ix_cpbs_hd` (`cong_ty_id`, `hoa_don_id`),
  CONSTRAINT `fk_cpbs_hd` FOREIGN KEY (`hoa_don_id`) REFERENCES `hoa_don_nhan_hang` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `chi_phi_bo_sung_dong` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `chi_phi_id` BIGINT UNSIGNED NOT NULL,
  `kho_id` BIGINT UNSIGNED NOT NULL,
  `mat_hang_id` BIGINT UNSIGNED NOT NULL,
  `so_tien` DECIMAL(18,2) NOT NULL COMMENT 'phần chi phí phân bổ cho mặt hàng',
  `tang_gia_von` DECIMAL(18,4) NOT NULL COMMENT 'giá vốn đơn vị đã cộng thêm khi ghi sổ',
  PRIMARY KEY (`id`),
  KEY `ix_cpbsd` (`cong_ty_id`, `chi_phi_id`),
  CONSTRAINT `fk_cpbsd_cp` FOREIGN KEY (`chi_phi_id`) REFERENCES `chi_phi_bo_sung` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO day_so_chung_tu (cong_ty_id, loai_chung_tu, ten, tien_to, do_dai_so, dat_lai_theo_nam)
SELECT id, 'chi_phi_bo_sung', 'Chi phí bổ sung', 'CPB-', 6, 0 FROM cong_ty;

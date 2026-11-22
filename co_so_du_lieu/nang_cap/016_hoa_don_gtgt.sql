-- Hóa đơn GTGT đầu ra lập từ đơn hàng của khách. Chạy được nhiều lần.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `hoa_don_gtgt` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `so` VARCHAR(30) NULL COMMENT 'cấp khi phát hành',
  `ky_hieu` VARCHAR(20) NULL,
  `ngay` DATE NOT NULL,
  `don_hang_id` BIGINT UNSIGNED NOT NULL,
  `chi_nhanh_id` BIGINT UNSIGNED NOT NULL,
  `khach_hang_id` BIGINT UNSIGNED NOT NULL,
  `ten_nguoi_mua` VARCHAR(255) NOT NULL,
  `ma_so_thue` VARCHAR(14) NULL,
  `dia_chi` VARCHAR(300) NULL,
  `trang_thai` ENUM('nhap','da_phat_hanh','da_huy') NOT NULL DEFAULT 'nhap',
  `ngay_phat_hanh` DATETIME NULL,
  `ly_do_huy` VARCHAR(300) NULL,
  `tong_tien_hang` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `tong_chiet_khau` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `tong_thue` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `tong_thanh_toan` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `ghi_chu` VARCHAR(500) NULL,
  `phien_ban` INT NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_sua` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ux_hdg_so` (`cong_ty_id`, `so`),
  KEY `ix_hdg_don` (`cong_ty_id`, `don_hang_id`),
  KEY `ix_hdg_ngay` (`cong_ty_id`, `ngay`),
  CONSTRAINT `fk_hdg_don` FOREIGN KEY (`don_hang_id`) REFERENCES `don_hang_khach` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `hoa_don_gtgt_dong` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `hoa_don_id` BIGINT UNSIGNED NOT NULL,
  `so_dong` INT NOT NULL,
  `ma_mat_hang` VARCHAR(50) NULL,
  `ten_hang` VARCHAR(500) NOT NULL,
  `don_vi` VARCHAR(50) NULL,
  `so_luong` DECIMAL(18,3) NOT NULL,
  `don_gia` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `chiet_khau_phan_tram` DECIMAL(5,2) NOT NULL DEFAULT 0,
  `thue_gtgt` DECIMAL(5,2) NOT NULL DEFAULT 0,
  `thanh_tien` DECIMAL(18,2) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `ix_hdgd_hd` (`cong_ty_id`, `hoa_don_id`),
  CONSTRAINT `fk_hdgd_hd` FOREIGN KEY (`hoa_don_id`) REFERENCES `hoa_don_gtgt` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO day_so_chung_tu (cong_ty_id, loai_chung_tu, ten, tien_to, do_dai_so, dat_lai_theo_nam)
SELECT id, 'hoa_don_gtgt', 'Hóa đơn GTGT', 'HDG-', 6, 0 FROM cong_ty;

-- Tiền lương: nhân viên, thông số lương, bảng lương. Chạy được nhiều lần.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `nhan_vien` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ma` VARCHAR(30) NOT NULL,
  `ho_ten` VARCHAR(150) NOT NULL,
  `chuc_vu` VARCHAR(100) NULL,
  `chi_nhanh_id` BIGINT UNSIGNED NOT NULL,
  `ngay_vao_lam` DATE NULL,
  `dien_thoai` VARCHAR(30) NULL,
  `luong_co_ban` DECIMAL(18,2) NOT NULL DEFAULT 0 COMMENT 'lương theo tháng, cũng là mức đóng bảo hiểm',
  `phu_cap` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `so_nguoi_phu_thuoc` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `dong_bao_hiem` TINYINT(1) NOT NULL DEFAULT 1,
  `dang_lam` TINYINT(1) NOT NULL DEFAULT 1,
  `ghi_chu` VARCHAR(500) NULL,
  `phien_ban` INT NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_sua` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ux_nv_ma` (`cong_ty_id`, `ma`),
  KEY `ix_nv_cn` (`cong_ty_id`, `chi_nhanh_id`, `dang_lam`),
  CONSTRAINT `fk_nv_cn` FOREIGN KEY (`chi_nhanh_id`) REFERENCES `chi_nhanh` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cau_hinh_luong` (
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ngay_cong_chuan` DECIMAL(5,2) NOT NULL DEFAULT 26,
  `giam_tru_ban_than` DECIMAL(18,2) NOT NULL DEFAULT 15500000,
  `giam_tru_phu_thuoc` DECIMAL(18,2) NOT NULL DEFAULT 6200000,
  `ty_le_bh` DECIMAL(5,2) NOT NULL DEFAULT 10.5 COMMENT 'phần người lao động đóng: BHXH 8 + BHYT 1,5 + BHTN 1',
  `tran_bh` DECIMAL(18,2) NOT NULL DEFAULT 50600000 COMMENT 'mức lương tối đa tính bảo hiểm',
  PRIMARY KEY (`cong_ty_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `bang_luong` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `so` VARCHAR(30) NOT NULL,
  `nam` SMALLINT UNSIGNED NOT NULL,
  `thang` TINYINT UNSIGNED NOT NULL,
  `chi_nhanh_id` BIGINT UNSIGNED NOT NULL,
  `ngay_cong_chuan` DECIMAL(5,2) NOT NULL,
  `giam_tru_ban_than` DECIMAL(18,2) NOT NULL,
  `giam_tru_phu_thuoc` DECIMAL(18,2) NOT NULL,
  `ty_le_bh` DECIMAL(5,2) NOT NULL,
  `tran_bh` DECIMAL(18,2) NOT NULL,
  `ghi_chu` VARCHAR(500) NULL,
  `tong_thu_nhap` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `tong_bh` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `tong_thue` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `tong_thuc_linh` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `phieu_chi_id` BIGINT UNSIGNED NULL,
  `da_ghi_so` TINYINT(1) NOT NULL DEFAULT 0,
  `phien_ban` INT NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_sua` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ux_bl_so` (`cong_ty_id`, `so`),
  KEY `ix_bl_ky` (`cong_ty_id`, `nam`, `thang`, `chi_nhanh_id`),
  CONSTRAINT `fk_bl_cn` FOREIGN KEY (`chi_nhanh_id`) REFERENCES `chi_nhanh` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `bang_luong_dong` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `bang_luong_id` BIGINT UNSIGNED NOT NULL,
  `so_dong` INT NOT NULL,
  `nhan_vien_id` BIGINT UNSIGNED NOT NULL,
  `ma_nv` VARCHAR(30) NOT NULL,
  `ho_ten` VARCHAR(150) NOT NULL,
  `so_nguoi_phu_thuoc` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `dong_bao_hiem` TINYINT(1) NOT NULL DEFAULT 1,
  `luong_co_ban` DECIMAL(18,2) NOT NULL,
  `phu_cap` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `ngay_cong` DECIMAL(5,2) NOT NULL DEFAULT 0,
  `thuong` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `khau_tru_khac` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `luong_theo_cong` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `tong_thu_nhap` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `bh_nv` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `thu_nhap_tinh_thue` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `thue_tncn` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `thuc_linh` DECIMAL(18,2) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `ix_bld` (`cong_ty_id`, `bang_luong_id`),
  CONSTRAINT `fk_bld_bl` FOREIGN KEY (`bang_luong_id`) REFERENCES `bang_luong` (`id`),
  CONSTRAINT `fk_bld_nv` FOREIGN KEY (`nhan_vien_id`) REFERENCES `nhan_vien` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO day_so_chung_tu (cong_ty_id, loai_chung_tu, ten, tien_to, do_dai_so, dat_lai_theo_nam)
SELECT id, 'nhan_vien', 'Mã nhân viên', 'NV', 4, 0 FROM cong_ty;
INSERT IGNORE INTO day_so_chung_tu (cong_ty_id, loai_chung_tu, ten, tien_to, do_dai_so, dat_lai_theo_nam)
SELECT id, 'bang_luong', 'Bảng lương', 'BL-', 6, 0 FROM cong_ty;
INSERT IGNORE INTO cau_hinh_luong (cong_ty_id) SELECT id FROM cong_ty;

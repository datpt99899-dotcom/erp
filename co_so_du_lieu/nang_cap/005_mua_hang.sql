-- =====================================================================
-- Giai đoạn 9: mua hàng (đơn đặt NCC, hóa đơn nhận hàng, trả tiền NCC)
-- Chạy được nhiều lần. Cài mới đã gộp sẵn trong cau_truc.sql.
-- =====================================================================
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `don_dat_ncc` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `so` VARCHAR(30) NOT NULL,
  `ngay` DATE NOT NULL,
  `chi_nhanh_id` BIGINT UNSIGNED NOT NULL,
  `nha_cung_cap_id` BIGINT UNSIGNED NOT NULL,
  `trang_thai` ENUM('nhap','dang_xu_ly','da_nhan_hang','hoan_tat','da_huy') NOT NULL DEFAULT 'nhap',
  `kho_id` BIGINT UNSIGNED NULL,
  `ngay_nhan_du_kien` DATE NULL,
  `dieu_khoan_id` BIGINT UNSIGNED NULL,
  `han_thanh_toan_ngay` INT NULL,
  `ngay_den_han` DATE NULL,
  `nguoi_phu_trach_id` BIGINT UNSIGNED NOT NULL,
  `tong_tien_hang` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `tong_chiet_khau` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `tong_thue` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `tong_thanh_toan` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `tinh_trang_nhan` ENUM('chua','mot_phan','du') NOT NULL DEFAULT 'chua',
  `tinh_trang_thanh_toan` ENUM('chua','mot_phan','du') NOT NULL DEFAULT 'chua',
  `da_ghi_so` TINYINT(1) NOT NULL DEFAULT 0,
  `ghi_chu` TEXT NULL,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `phien_ban` INT NOT NULL DEFAULT 1,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_dnc_so` (`cong_ty_id`, `so`),
  KEY `ix_dnc_ngay` (`cong_ty_id`, `ngay`, `nha_cung_cap_id`),
  KEY `ix_dnc_ncc` (`nha_cung_cap_id`),
  CONSTRAINT `fk_dnc_cong_ty` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`),
  CONSTRAINT `fk_dnc_ncc` FOREIGN KEY (`nha_cung_cap_id`) REFERENCES `doi_tac` (`id`),
  CONSTRAINT `fk_dnc_chi_nhanh` FOREIGN KEY (`chi_nhanh_id`) REFERENCES `chi_nhanh` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `don_dat_ncc_dong` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `don_id` BIGINT UNSIGNED NOT NULL,
  `so_dong` INT NOT NULL,
  `mat_hang_id` BIGINT UNSIGNED NOT NULL,
  `mo_ta` VARCHAR(500) NULL,
  `so_luong` DECIMAL(18,3) NOT NULL,
  `don_vi_id` BIGINT UNSIGNED NOT NULL,
  `don_gia` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `chiet_khau_phan_tram` DECIMAL(5,2) NOT NULL DEFAULT 0,
  `thue_suat_id` BIGINT UNSIGNED NULL,
  `thue_gtgt` DECIMAL(5,2) NOT NULL DEFAULT 0,
  `thanh_tien` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `so_luong_da_nhan` DECIMAL(18,3) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `ix_dncd_don` (`cong_ty_id`, `don_id`),
  KEY `ix_dncd_mat_hang` (`mat_hang_id`),
  CONSTRAINT `fk_dncd_don` FOREIGN KEY (`don_id`) REFERENCES `don_dat_ncc` (`id`),
  CONSTRAINT `fk_dncd_mat_hang` FOREIGN KEY (`mat_hang_id`) REFERENCES `mat_hang` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `hoa_don_nhan_hang` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `so` VARCHAR(30) NOT NULL,
  `ngay` DATE NOT NULL,
  `chi_nhanh_id` BIGINT UNSIGNED NOT NULL,
  `kho_id` BIGINT UNSIGNED NOT NULL,
  `don_id` BIGINT UNSIGNED NOT NULL,
  `nha_cung_cap_id` BIGINT UNSIGNED NOT NULL,
  `so_hoa_don_ncc` VARCHAR(50) NULL,
  `tong_tien_hang` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `tong_chiet_khau` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `tong_thue` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `tong_thanh_toan` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `ghi_chu` VARCHAR(500) NULL,
  `da_ghi_so` TINYINT(1) NOT NULL DEFAULT 0,
  `phien_ban` INT NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_sua` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ux_hnh_so` (`cong_ty_id`, `so`),
  KEY `ix_hnh_don` (`cong_ty_id`, `don_id`),
  KEY `ix_hnh_ncc` (`cong_ty_id`, `nha_cung_cap_id`),
  CONSTRAINT `fk_hnh_don` FOREIGN KEY (`don_id`) REFERENCES `don_dat_ncc` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `hoa_don_nhan_hang_dong` (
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
  KEY `ix_hnhd` (`cong_ty_id`, `phieu_id`),
  CONSTRAINT `fk_hnhd_phieu` FOREIGN KEY (`phieu_id`) REFERENCES `hoa_don_nhan_hang` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Phiếu chi trả nhà cung cấp: gắn đơn đặt NCC và tách sổ công nợ phải thu / phải trả.
ALTER TABLE `phieu_thu_chi` ADD COLUMN IF NOT EXISTS `don_dat_ncc_id` BIGINT UNSIGNED NULL AFTER `don_hang_id`;
ALTER TABLE `phieu_thu_chi` ADD COLUMN IF NOT EXISTS `nhom_cong_no` ENUM('khach_hang','nha_cung_cap') NOT NULL DEFAULT 'khach_hang' AFTER `don_dat_ncc_id`;

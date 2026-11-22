-- =====================================================================
-- Giai đoạn 5-6: đối tác (khách hàng, nhà cung cấp), mặt hàng, kho, đơn hàng của khách
-- Chạy được nhiều lần (IF NOT EXISTS). Cài mới đã gộp sẵn trong cau_truc.sql.
-- =====================================================================
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS `kho` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `chi_nhanh_id` BIGINT UNSIGNED NOT NULL,
  `ma` VARCHAR(30) NOT NULL,
  `ten` VARCHAR(150) NOT NULL,
  `dia_chi` VARCHAR(300) NULL,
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
  UNIQUE KEY `uq_kho_ma` (`cong_ty_id`, `ma`),
  KEY `ix_kho_chi_nhanh` (`chi_nhanh_id`),
  CONSTRAINT `fk_kho_cong_ty` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`),
  CONSTRAINT `fk_kho_chi_nhanh` FOREIGN KEY (`chi_nhanh_id`) REFERENCES `chi_nhanh` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `doi_tac` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ma` VARCHAR(30) NOT NULL,
  `ten` VARCHAR(255) NOT NULL,
  `ten_day_du` VARCHAR(255) NULL,
  `la_khach_hang` TINYINT(1) NOT NULL DEFAULT 1,
  `la_nha_cung_cap` TINYINT(1) NOT NULL DEFAULT 0,
  `la_doi_tac_khac` TINYINT(1) NOT NULL DEFAULT 0,
  `ma_so_thue` VARCHAR(14) NULL,
  `nhom_id` BIGINT UNSIGNED NULL,
  `phan_khuc_id` BIGINT UNSIGNED NULL,
  `nguon_id` BIGINT UNSIGNED NULL,
  `nguoi_phu_trach_id` BIGINT UNSIGNED NULL,
  `nguoi_lien_he_chinh_id` BIGINT UNSIGNED NULL,
  `dia_chi` VARCHAR(500) NULL,
  `dien_thoai` VARCHAR(30) NULL,
  `email` VARCHAR(150) NULL,
  `website` VARCHAR(200) NULL,
  `dieu_khoan_id` BIGINT UNSIGNED NULL,
  `han_thanh_toan_ngay` INT NULL,
  `han_muc_cong_no` DECIMAL(18,2) NULL,
  `ghi_chu` TEXT NULL,
  `dang_hoat_dong` TINYINT(1) NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `phien_ban` INT NOT NULL DEFAULT 1,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_doi_tac_ma` (`cong_ty_id`, `ma`),
  KEY `ix_doi_tac_mst` (`cong_ty_id`, `ma_so_thue`),
  KEY `ix_doi_tac_ten` (`cong_ty_id`, `ten`),
  KEY `ix_doi_tac_nhom` (`nhom_id`),
  KEY `ix_doi_tac_phu_trach` (`nguoi_phu_trach_id`),
  CONSTRAINT `fk_doi_tac_cong_ty` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `nguoi_lien_he` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `doi_tac_id` BIGINT UNSIGNED NOT NULL,
  `ho_ten` VARCHAR(150) NOT NULL,
  `chuc_vu` VARCHAR(100) NULL,
  `dien_thoai` VARCHAR(30) NULL,
  `email` VARCHAR(150) NULL,
  `la_chinh` TINYINT(1) NOT NULL DEFAULT 0,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ix_lien_he_doi_tac` (`cong_ty_id`, `doi_tac_id`),
  CONSTRAINT `fk_lien_he_doi_tac` FOREIGN KEY (`doi_tac_id`) REFERENCES `doi_tac` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `doi_tac_nhan` (
  `doi_tac_id` BIGINT UNSIGNED NOT NULL,
  `nhan_id` BIGINT UNSIGNED NOT NULL,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`doi_tac_id`, `nhan_id`),
  KEY `ix_doi_tac_nhan_nhan` (`nhan_id`),
  CONSTRAINT `fk_dtn_doi_tac` FOREIGN KEY (`doi_tac_id`) REFERENCES `doi_tac` (`id`),
  CONSTRAINT `fk_dtn_nhan` FOREIGN KEY (`nhan_id`) REFERENCES `nhan_danh_dau` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `mat_hang` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ma` VARCHAR(30) NOT NULL,
  `ten` VARCHAR(255) NOT NULL,
  `loai` ENUM('hang_hoa','dich_vu') NOT NULL DEFAULT 'hang_hoa',
  `nhom_id` BIGINT UNSIGNED NULL,
  `don_vi_id` BIGINT UNSIGNED NOT NULL,
  `gia_ban` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `gia_mua` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `thue_suat_id` BIGINT UNSIGNED NULL,
  `ton_toi_thieu` DECIMAL(18,3) NOT NULL DEFAULT 0,
  `ma_vach` VARCHAR(50) NULL,
  `mo_ta` TEXT NULL,
  `dang_hoat_dong` TINYINT(1) NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `phien_ban` INT NOT NULL DEFAULT 1,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_mat_hang_ma` (`cong_ty_id`, `ma`),
  UNIQUE KEY `uq_mat_hang_ma_vach` (`cong_ty_id`, `ma_vach`),
  KEY `ix_mat_hang_ten` (`cong_ty_id`, `ten`),
  KEY `ix_mat_hang_nhom` (`nhom_id`),
  CONSTRAINT `fk_mat_hang_cong_ty` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `don_hang_khach` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `so` VARCHAR(30) NOT NULL,
  `ngay` DATE NOT NULL,
  `chi_nhanh_id` BIGINT UNSIGNED NOT NULL,
  `khach_hang_id` BIGINT UNSIGNED NOT NULL,
  `dang_don_hang` ENUM('thuong_mai','san_xuat_rieng') NOT NULL DEFAULT 'thuong_mai',
  `trang_thai` ENUM('nhap','dang_xu_ly','da_san_xuat_xong','da_giao_hang','hoan_tat','da_huy') NOT NULL DEFAULT 'nhap',
  `kho_id` BIGINT UNSIGNED NULL,
  `ngay_giao_du_kien` DATE NULL,
  `dieu_khoan_id` BIGINT UNSIGNED NULL,
  `han_thanh_toan_ngay` INT NULL,
  `ngay_den_han` DATE NULL,
  `nguoi_phu_trach_id` BIGINT UNSIGNED NOT NULL,
  `co_hoi_id` BIGINT UNSIGNED NULL,
  `tong_tien_hang` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `tong_chiet_khau` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `tong_thue` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `tong_thanh_toan` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `tinh_trang_giao` ENUM('chua','mot_phan','du') NOT NULL DEFAULT 'chua',
  `tinh_trang_thanh_toan` ENUM('chua','mot_phan','du') NOT NULL DEFAULT 'chua',
  `da_ghi_so` TINYINT(1) NOT NULL DEFAULT 0,
  `ghi_chu` TEXT NULL,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `phien_ban` INT NOT NULL DEFAULT 1,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_dhk_so` (`cong_ty_id`, `so`),
  KEY `ix_dhk_ngay` (`cong_ty_id`, `ngay`, `khach_hang_id`),
  KEY `ix_dhk_khach` (`khach_hang_id`),
  KEY `ix_dhk_phu_trach` (`nguoi_phu_trach_id`),
  CONSTRAINT `fk_dhk_cong_ty` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`),
  CONSTRAINT `fk_dhk_khach` FOREIGN KEY (`khach_hang_id`) REFERENCES `doi_tac` (`id`),
  CONSTRAINT `fk_dhk_chi_nhanh` FOREIGN KEY (`chi_nhanh_id`) REFERENCES `chi_nhanh` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `don_hang_khach_dong` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `don_hang_id` BIGINT UNSIGNED NOT NULL,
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
  `so_luong_da_giao` DECIMAL(18,3) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `ix_dhk_dong_don` (`cong_ty_id`, `don_hang_id`),
  KEY `ix_dhk_dong_mat_hang` (`mat_hang_id`),
  CONSTRAINT `fk_dhkd_don` FOREIGN KEY (`don_hang_id`) REFERENCES `don_hang_khach` (`id`),
  CONSTRAINT `fk_dhkd_mat_hang` FOREIGN KEY (`mat_hang_id`) REFERENCES `mat_hang` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- Dãy số mới cho các công ty đã có sẵn (công ty tạo mới được khởi tạo bằng mã PHP)
INSERT IGNORE INTO day_so_chung_tu (cong_ty_id, loai_chung_tu, ten, tien_to, do_dai_so, dat_lai_theo_nam)
SELECT id, 'khach_hang', 'Mã khách hàng', 'KH', 4, 0 FROM cong_ty;
INSERT IGNORE INTO day_so_chung_tu (cong_ty_id, loai_chung_tu, ten, tien_to, do_dai_so, dat_lai_theo_nam)
SELECT id, 'nha_cung_cap', 'Mã nhà cung cấp', 'NCC', 4, 0 FROM cong_ty;
INSERT IGNORE INTO day_so_chung_tu (cong_ty_id, loai_chung_tu, ten, tien_to, do_dai_so, dat_lai_theo_nam)
SELECT id, 'mat_hang', 'Mã mặt hàng', 'SP', 4, 0 FROM cong_ty;

-- Kho chính cho các công ty đã có sẵn nhưng chưa có kho nào
INSERT INTO kho (cong_ty_id, chi_nhanh_id, ma, ten, thu_tu, la_mac_dinh, la_he_thong)
SELECT cn.cong_ty_id, cn.id, 'chinh', 'Kho chính', 1, 1, 1 FROM chi_nhanh cn
 WHERE cn.la_chinh = 1 AND cn.da_xoa = 0 AND NOT EXISTS (SELECT 1 FROM kho k WHERE k.cong_ty_id = cn.cong_ty_id);

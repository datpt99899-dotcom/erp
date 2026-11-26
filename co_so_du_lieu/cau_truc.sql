-- =====================================================================
-- CẤU TRÚC CƠ SỞ DỮ LIỆU ERP NHIỀU CÔNG TY (MySQL / MariaDB, utf8mb4)
-- Giai đoạn 1-4: nền tảng, nhiều công ty, đăng nhập và phân quyền, danh mục dùng chung.
-- Mọi bảng nghiệp vụ có cong_ty_id để tách dữ liệu giữa các công ty.
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- 1. Bảng dùng chung toàn hệ thống (không có cong_ty_id)
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `goi_dich_vu` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ma` VARCHAR(30) NOT NULL,
  `ten` VARCHAR(100) NOT NULL,
  `so_nguoi_dung_toi_da` INT NULL COMMENT 'NULL = không giới hạn',
  `so_chi_nhanh_toi_da` INT NULL COMMENT 'NULL = không giới hạn',
  `dung_luong_tep_mb` INT NULL COMMENT 'NULL = không giới hạn',
  `so_ngay_dung` INT NULL COMMENT 'NULL = không hết hạn',
  `gia` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `mo_ta` VARCHAR(500) NULL,
  `thu_tu` INT NOT NULL DEFAULT 0,
  `dang_hoat_dong` TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1 = đang bán',
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_goi_ma` (`ma`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cong_ty` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ma_cong_ty` VARCHAR(20) NOT NULL COMMENT 'Mã dùng khi đăng nhập, chữ thường không dấu',
  `ten` VARCHAR(200) NOT NULL,
  `ten_hien_thi` VARCHAR(200) NULL,
  `ma_so_thue` VARCHAR(14) NULL,
  `dia_chi` VARCHAR(300) NULL,
  `dien_thoai` VARCHAR(30) NULL,
  `email` VARCHAR(150) NULL,
  `logo` VARCHAR(200) NULL,
  `goi_id` BIGINT UNSIGNED NULL,
  `ngay_het_han` DATE NULL,
  `trang_thai` ENUM('cho_duyet','hoat_dong','tam_khoa','ngung') NOT NULL DEFAULT 'hoat_dong',
  `ten_mien_phu` VARCHAR(100) NULL COMMENT 'Dành cho giai đoạn đưa lên mạng',
  `du_lieu_dang_ky` TEXT NULL COMMENT 'JSON thông tin quản trị khi công ty tự đăng ký, chờ duyệt',
  `ghi_chu` VARCHAR(500) NULL,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_cong_ty_ma` (`ma_cong_ty`),
  UNIQUE KEY `uq_cong_ty_mien` (`ten_mien_phu`),
  KEY `ix_cong_ty_goi` (`goi_id`),
  CONSTRAINT `fk_cong_ty_goi` FOREIGN KEY (`goi_id`) REFERENCES `goi_dich_vu` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `quan_tri_vien_he_thong` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ten_dang_nhap` VARCHAR(50) NOT NULL,
  `mat_khau_bam` VARCHAR(255) NOT NULL,
  `ho_ten` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NULL,
  `dang_hoat_dong` TINYINT(1) NOT NULL DEFAULT 1,
  `so_lan_sai` INT NOT NULL DEFAULT 0,
  `khoa_den` DATETIME NULL,
  `lan_dang_nhap_cuoi` DATETIME NULL,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_qtv_ten` (`ten_dang_nhap`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cai_dat_he_thong` (
  `khoa` VARCHAR(80) NOT NULL,
  `gia_tri` TEXT NULL,
  `ngay_cap_nhat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`khoa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `thong_bao_he_thong` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tieu_de` VARCHAR(200) NOT NULL,
  `noi_dung` VARCHAR(1000) NULL,
  `tu_ngay` DATE NOT NULL,
  `den_ngay` DATE NOT NULL,
  `cong_ty_id` BIGINT UNSIGNED NULL COMMENT 'NULL = gửi mọi công ty',
  `dang_hoat_dong` TINYINT(1) NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ix_tbht_ngay` (`tu_ngay`,`den_ngay`),
  CONSTRAINT `fk_tbht_cong_ty` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `lan_dang_ky` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `dia_chi_ip` VARCHAR(45) NOT NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ix_ldk_ip` (`dia_chi_ip`,`ngay_tao`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `lan_dang_nhap_sai` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `dia_chi_ip` VARCHAR(45) NOT NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ix_ldns_ip` (`dia_chi_ip`,`ngay_tao`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `quyen` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ma` VARCHAR(100) NOT NULL COMMENT 'Dạng phan_he.hanh_dong, ví dụ khach_hang.xem',
  `phan_he` VARCHAR(80) NOT NULL,
  `hanh_dong` VARCHAR(30) NOT NULL,
  `ten` VARCHAR(150) NOT NULL,
  `nhom` VARCHAR(60) NOT NULL,
  `thu_tu` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_quyen_ma` (`ma`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 2. Dữ liệu của từng công ty
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `chi_nhanh` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ma` VARCHAR(30) NOT NULL,
  `ten` VARCHAR(150) NOT NULL,
  `dia_chi` VARCHAR(300) NULL,
  `la_chinh` TINYINT(1) NOT NULL DEFAULT 0,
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
  UNIQUE KEY `uq_chi_nhanh_ma` (`cong_ty_id`,`ma`),
  CONSTRAINT `fk_chi_nhanh_ct` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `vai_tro` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ma` VARCHAR(40) NOT NULL,
  `ten` VARCHAR(100) NOT NULL,
  `mo_ta` VARCHAR(300) NULL,
  `pham_vi_du_lieu` ENUM('cua_minh','chi_nhanh','tat_ca') NOT NULL DEFAULT 'tat_ca',
  `la_quan_tri` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Vai trò quản trị công ty: luôn đủ quyền, không sửa, không xóa',
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_vai_tro_ma` (`cong_ty_id`,`ma`),
  CONSTRAINT `fk_vai_tro_ct` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `vai_tro_quyen` (
  `vai_tro_id` BIGINT UNSIGNED NOT NULL,
  `quyen_id` BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`vai_tro_id`,`quyen_id`),
  KEY `ix_vtq_quyen` (`quyen_id`),
  CONSTRAINT `fk_vtq_vai_tro` FOREIGN KEY (`vai_tro_id`) REFERENCES `vai_tro` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_vtq_quyen` FOREIGN KEY (`quyen_id`) REFERENCES `quyen` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `nguoi_dung` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ten_dang_nhap` VARCHAR(50) NOT NULL,
  `mat_khau_bam` VARCHAR(255) NOT NULL,
  `ho_ten` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NULL,
  `dien_thoai` VARCHAR(30) NULL,
  `vai_tro_id` BIGINT UNSIGNED NOT NULL,
  `dang_hoat_dong` TINYINT(1) NOT NULL DEFAULT 1,
  `phai_doi_mat_khau` TINYINT(1) NOT NULL DEFAULT 0,
  `la_nguoi_tao_cong_ty` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Quản trị đầu tiên: không xóa, không khóa, không đổi vai trò',
  `so_lan_sai` INT NOT NULL DEFAULT 0,
  `khoa_den` DATETIME NULL,
  `lan_dang_nhap_cuoi` DATETIME NULL,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_nguoi_dung_ten` (`cong_ty_id`,`ten_dang_nhap`),
  KEY `ix_nguoi_dung_vai_tro` (`vai_tro_id`),
  CONSTRAINT `fk_nguoi_dung_ct` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`),
  CONSTRAINT `fk_nguoi_dung_vt` FOREIGN KEY (`vai_tro_id`) REFERENCES `vai_tro` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `nguoi_dung_chi_nhanh` (
  `nguoi_dung_id` BIGINT UNSIGNED NOT NULL,
  `chi_nhanh_id` BIGINT UNSIGNED NOT NULL,
  `la_mac_dinh` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`nguoi_dung_id`,`chi_nhanh_id`),
  KEY `ix_ndcn_chi_nhanh` (`chi_nhanh_id`),
  CONSTRAINT `fk_ndcn_nd` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ndcn_cn` FOREIGN KEY (`chi_nhanh_id`) REFERENCES `chi_nhanh` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `muc_yeu_thich` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `nguoi_dung_id` BIGINT UNSIGNED NOT NULL,
  `khoa_menu` VARCHAR(80) NOT NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_yeu_thich` (`nguoi_dung_id`,`khoa_menu`),
  KEY `ix_yeu_thich_ct` (`cong_ty_id`),
  CONSTRAINT `fk_yeu_thich_nd` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `lich_su_truy_cap` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `nguoi_dung_id` BIGINT UNSIGNED NOT NULL,
  `tieu_de` VARCHAR(150) NOT NULL,
  `duong_dan` VARCHAR(300) NOT NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_lich_su` (`nguoi_dung_id`,`duong_dan`(190)),
  KEY `ix_lich_su_ct` (`cong_ty_id`),
  CONSTRAINT `fk_lich_su_nd` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `thong_bao` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `nguoi_dung_id` BIGINT UNSIGNED NOT NULL,
  `tieu_de` VARCHAR(200) NOT NULL,
  `noi_dung` VARCHAR(1000) NULL,
  `duong_dan` VARCHAR(300) NULL,
  `da_doc` TINYINT(1) NOT NULL DEFAULT 0,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ix_thong_bao_nd` (`nguoi_dung_id`,`da_doc`),
  CONSTRAINT `fk_thong_bao_nd` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `nhat_ky` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NULL,
  `nguoi_dung_id` BIGINT UNSIGNED NULL,
  `quan_tri_id` BIGINT UNSIGNED NULL COMMENT 'Quản trị viên hệ thống thực hiện',
  `hanh_dong` VARCHAR(60) NOT NULL,
  `ten_bang` VARCHAR(80) NULL,
  `ban_ghi_id` BIGINT UNSIGNED NULL,
  `du_lieu_cu` MEDIUMTEXT NULL,
  `du_lieu_moi` MEDIUMTEXT NULL,
  `dia_chi_ip` VARCHAR(45) NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ix_nhat_ky_ct` (`cong_ty_id`,`ngay_tao`),
  KEY `ix_nhat_ky_nd` (`nguoi_dung_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cai_dat` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `khoa` VARCHAR(80) NOT NULL,
  `gia_tri` TEXT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_cai_dat` (`cong_ty_id`,`khoa`),
  CONSTRAINT `fk_cai_dat_ct` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `day_so_chung_tu` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `loai_chung_tu` VARCHAR(60) NOT NULL,
  `ten` VARCHAR(150) NOT NULL,
  `tien_to` VARCHAR(10) NOT NULL,
  `do_dai_so` TINYINT NOT NULL DEFAULT 6,
  `dat_lai_theo_nam` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_day_so` (`cong_ty_id`,`loai_chung_tu`),
  CONSTRAINT `fk_day_so_ct` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `bo_dem_chung_tu` (
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `loai_chung_tu` VARCHAR(60) NOT NULL,
  `nam` SMALLINT NOT NULL DEFAULT 0 COMMENT '0 = không đặt lại theo năm',
  `so_cuoi` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`cong_ty_id`,`loai_chung_tu`,`nam`),
  CONSTRAINT `fk_bo_dem_ct` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 3. Danh mục chung (quản trị công ty tự thêm, sửa, xóa)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `don_vi_tinh` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ma` VARCHAR(40) NOT NULL,
  `ten` VARCHAR(150) NOT NULL,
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
  UNIQUE KEY `uq_don_vi_tinh_ma` (`cong_ty_id`,`ma`),
  CONSTRAINT `fk_don_vi_tinh_ct` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `thue_suat` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ma` VARCHAR(40) NOT NULL,
  `ten` VARCHAR(150) NOT NULL,
  `mo_ta` VARCHAR(500) NULL,
  `ty_le` DECIMAL(6,2) NOT NULL DEFAULT 0,
  `chiu_thue` TINYINT(1) NOT NULL DEFAULT 1,
  `thu_tu` INT NOT NULL DEFAULT 0,
  `la_mac_dinh` TINYINT(1) NOT NULL DEFAULT 0,
  `la_he_thong` TINYINT(1) NOT NULL DEFAULT 0,
  `dang_hoat_dong` TINYINT(1) NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_thue_suat_ma` (`cong_ty_id`,`ma`),
  CONSTRAINT `fk_thue_suat_ct` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `dieu_khoan_thanh_toan` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ma` VARCHAR(40) NOT NULL,
  `ten` VARCHAR(150) NOT NULL,
  `mo_ta` VARCHAR(500) NULL,
  `so_ngay` INT NOT NULL DEFAULT 0,
  `thu_tu` INT NOT NULL DEFAULT 0,
  `la_mac_dinh` TINYINT(1) NOT NULL DEFAULT 0,
  `la_he_thong` TINYINT(1) NOT NULL DEFAULT 0,
  `dang_hoat_dong` TINYINT(1) NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_dieu_khoan_thanh_toan_ma` (`cong_ty_id`,`ma`),
  CONSTRAINT `fk_dieu_khoan_thanh_toan_ct` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ngan_hang` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ma` VARCHAR(40) NOT NULL,
  `ten` VARCHAR(150) NOT NULL,
  `mo_ta` VARCHAR(500) NULL,
  `ten_viet_tat` VARCHAR(30) NULL,
  `thu_tu` INT NOT NULL DEFAULT 0,
  `la_mac_dinh` TINYINT(1) NOT NULL DEFAULT 0,
  `la_he_thong` TINYINT(1) NOT NULL DEFAULT 0,
  `dang_hoat_dong` TINYINT(1) NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_ngan_hang_ma` (`cong_ty_id`,`ma`),
  CONSTRAINT `fk_ngan_hang_ct` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `nhom_doi_tac` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ma` VARCHAR(40) NOT NULL,
  `ten` VARCHAR(150) NOT NULL,
  `mo_ta` VARCHAR(500) NULL,
  `nhom_cha_id` BIGINT UNSIGNED NULL,
  `thu_tu` INT NOT NULL DEFAULT 0,
  `la_mac_dinh` TINYINT(1) NOT NULL DEFAULT 0,
  `la_he_thong` TINYINT(1) NOT NULL DEFAULT 0,
  `dang_hoat_dong` TINYINT(1) NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_nhom_doi_tac_ma` (`cong_ty_id`,`ma`),
  CONSTRAINT `fk_nhom_doi_tac_ct` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`),
  KEY `ix_nhom_doi_tac_cha` (`nhom_cha_id`),
  CONSTRAINT `fk_nhom_doi_tac_cha` FOREIGN KEY (`nhom_cha_id`) REFERENCES `nhom_doi_tac` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `phan_khuc` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ma` VARCHAR(40) NOT NULL,
  `ten` VARCHAR(150) NOT NULL,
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
  UNIQUE KEY `uq_phan_khuc_ma` (`cong_ty_id`,`ma`),
  CONSTRAINT `fk_phan_khuc_ct` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `nguon_khach_hang` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ma` VARCHAR(40) NOT NULL,
  `ten` VARCHAR(150) NOT NULL,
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
  UNIQUE KEY `uq_nguon_khach_hang_ma` (`cong_ty_id`,`ma`),
  CONSTRAINT `fk_nguon_khach_hang_ct` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `nhan_danh_dau` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ma` VARCHAR(40) NOT NULL,
  `ten` VARCHAR(150) NOT NULL,
  `mo_ta` VARCHAR(500) NULL,
  `mau` VARCHAR(9) NOT NULL DEFAULT '#7A1C2E',
  `thu_tu` INT NOT NULL DEFAULT 0,
  `la_mac_dinh` TINYINT(1) NOT NULL DEFAULT 0,
  `la_he_thong` TINYINT(1) NOT NULL DEFAULT 0,
  `dang_hoat_dong` TINYINT(1) NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_nhan_danh_dau_ma` (`cong_ty_id`,`ma`),
  CONSTRAINT `fk_nhan_danh_dau_ct` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `nhom_mat_hang` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ma` VARCHAR(40) NOT NULL,
  `ten` VARCHAR(150) NOT NULL,
  `mo_ta` VARCHAR(500) NULL,
  `nhom_cha_id` BIGINT UNSIGNED NULL,
  `thu_tu` INT NOT NULL DEFAULT 0,
  `la_mac_dinh` TINYINT(1) NOT NULL DEFAULT 0,
  `la_he_thong` TINYINT(1) NOT NULL DEFAULT 0,
  `dang_hoat_dong` TINYINT(1) NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_nhom_mat_hang_ma` (`cong_ty_id`,`ma`),
  CONSTRAINT `fk_nhom_mat_hang_ct` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`),
  KEY `ix_nhom_mat_hang_cha` (`nhom_cha_id`),
  CONSTRAINT `fk_nhom_mat_hang_cha` FOREIGN KEY (`nhom_cha_id`) REFERENCES `nhom_mat_hang` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ly_do_thu_chi` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ma` VARCHAR(40) NOT NULL,
  `ten` VARCHAR(150) NOT NULL,
  `mo_ta` VARCHAR(500) NULL,
  `loai` ENUM('thu','chi') NOT NULL DEFAULT 'thu',
  `nhom` ENUM('thu_tien_hang','tra_tien_hang','nop_thue','tra_luong','khac') NOT NULL DEFAULT 'khac',
  `thu_tu` INT NOT NULL DEFAULT 0,
  `la_mac_dinh` TINYINT(1) NOT NULL DEFAULT 0,
  `la_he_thong` TINYINT(1) NOT NULL DEFAULT 0,
  `dang_hoat_dong` TINYINT(1) NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_ly_do_thu_chi_ma` (`cong_ty_id`,`ma`),
  CONSTRAINT `fk_ly_do_thu_chi_ct` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ly_do_tra_hang` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ma` VARCHAR(40) NOT NULL,
  `ten` VARCHAR(150) NOT NULL,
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
  UNIQUE KEY `uq_ly_do_tra_hang_ma` (`cong_ty_id`,`ma`),
  CONSTRAINT `fk_ly_do_tra_hang_ct` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ly_do_kho` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ma` VARCHAR(40) NOT NULL,
  `ten` VARCHAR(150) NOT NULL,
  `mo_ta` VARCHAR(500) NULL,
  `loai` ENUM('nhap','xuat') NOT NULL DEFAULT 'xuat',
  `thu_tu` INT NOT NULL DEFAULT 0,
  `la_mac_dinh` TINYINT(1) NOT NULL DEFAULT 0,
  `la_he_thong` TINYINT(1) NOT NULL DEFAULT 0,
  `dang_hoat_dong` TINYINT(1) NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_ly_do_kho_ma` (`cong_ty_id`,`ma`),
  CONSTRAINT `fk_ly_do_kho_ct` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `loai_su_kien` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ma` VARCHAR(40) NOT NULL,
  `ten` VARCHAR(150) NOT NULL,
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
  UNIQUE KEY `uq_loai_su_kien_ma` (`cong_ty_id`,`ma`),
  CONSTRAINT `fk_loai_su_kien_ct` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `giai_doan_co_hoi` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ma` VARCHAR(40) NOT NULL,
  `ten` VARCHAR(150) NOT NULL,
  `mo_ta` VARCHAR(500) NULL,
  `xac_suat` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `ket_qua` ENUM('dang_xu_ly','thang','thua') NOT NULL DEFAULT 'dang_xu_ly',
  `thu_tu` INT NOT NULL DEFAULT 0,
  `la_mac_dinh` TINYINT(1) NOT NULL DEFAULT 0,
  `la_he_thong` TINYINT(1) NOT NULL DEFAULT 0,
  `dang_hoat_dong` TINYINT(1) NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_giai_doan_co_hoi_ma` (`cong_ty_id`,`ma`),
  CONSTRAINT `fk_giai_doan_co_hoi_ct` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Giai đoạn 8: tài khoản quỹ, phiếu thu chi
CREATE TABLE IF NOT EXISTS `tai_khoan_quy` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ma` VARCHAR(40) NOT NULL,
  `ten` VARCHAR(150) NOT NULL,
  `mo_ta` VARCHAR(500) NULL,
  `loai` ENUM('tien_mat','ngan_hang') NOT NULL DEFAULT 'tien_mat',
  `ngan_hang_id` BIGINT UNSIGNED NULL,
  `so_tai_khoan` VARCHAR(50) NULL,
  `so_du_dau` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `thu_tu` INT NOT NULL DEFAULT 0,
  `la_mac_dinh` TINYINT(1) NOT NULL DEFAULT 0,
  `la_he_thong` TINYINT(1) NOT NULL DEFAULT 0,
  `dang_hoat_dong` TINYINT(1) NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_tai_khoan_quy_ma` (`cong_ty_id`,`ma`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `phieu_thu_chi` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `so` VARCHAR(30) NOT NULL,
  `loai` ENUM('thu','chi') NOT NULL,
  `ngay` DATE NOT NULL,
  `chi_nhanh_id` BIGINT UNSIGNED NOT NULL,
  `tai_khoan_id` BIGINT UNSIGNED NOT NULL,
  `doi_tac_id` BIGINT UNSIGNED NULL,
  `don_hang_id` BIGINT UNSIGNED NULL,
  `don_dat_ncc_id` BIGINT UNSIGNED NULL,
  `nhom_cong_no` ENUM('khach_hang','nha_cung_cap') NOT NULL DEFAULT 'khach_hang',
  `ly_do_id` BIGINT UNSIGNED NULL,
  `so_tien` DECIMAL(18,2) NOT NULL,
  `tien_te_id` BIGINT UNSIGNED NULL,
  `ty_gia` DECIMAL(18,4) NOT NULL DEFAULT 1,
  `so_tien_ngoai_te` DECIMAL(18,4) NULL,
  `so_tien_cong_no` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `dien_giai` VARCHAR(500) NULL,
  `da_ghi_so` TINYINT(1) NOT NULL DEFAULT 0,
  `phien_ban` INT NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_sua` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ux_ptc_so` (`cong_ty_id`, `so`),
  KEY `ix_ptc_ngay` (`cong_ty_id`, `ngay`),
  KEY `ix_ptc_don` (`cong_ty_id`, `don_hang_id`),
  KEY `ix_ptc_doi_tac` (`cong_ty_id`, `doi_tac_id`),
  KEY `ix_ptc_quy` (`cong_ty_id`, `tai_khoan_id`),
  CONSTRAINT `ck_ptc_so_tien` CHECK (`so_tien` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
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
  `tong_tra_lai` DECIMAL(18,2) NOT NULL DEFAULT 0,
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

-- Giai đoạn 7: tồn kho, phiếu kho (nhập/xuất khác), phiếu xuất kho bán hàng
CREATE TABLE IF NOT EXISTS `ton_kho` (
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `kho_id` BIGINT UNSIGNED NOT NULL,
  `mat_hang_id` BIGINT UNSIGNED NOT NULL,
  `so_luong` DECIMAL(18,3) NOT NULL DEFAULT 0,
  `gia_von` DECIMAL(18,4) NOT NULL DEFAULT 0,
  PRIMARY KEY (`kho_id`, `mat_hang_id`),
  KEY `ix_ton_kho_ct` (`cong_ty_id`, `mat_hang_id`),
  CONSTRAINT `ck_ton_kho_khong_am` CHECK (`so_luong` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `so_kho` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `kho_id` BIGINT UNSIGNED NOT NULL,
  `mat_hang_id` BIGINT UNSIGNED NOT NULL,
  `ngay` DATE NOT NULL,
  `loai_chung_tu` VARCHAR(40) NOT NULL,
  `chung_tu_id` BIGINT UNSIGNED NOT NULL,
  `so_luong` DECIMAL(18,3) NOT NULL COMMENT 'dương = nhập, âm = xuất',
  `gia_von` DECIMAL(18,4) NULL COMMENT 'giá vốn đơn vị của dòng sổ',
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ix_so_kho_ct` (`cong_ty_id`, `kho_id`, `mat_hang_id`, `ngay`),
  KEY `ix_so_kho_chung_tu` (`cong_ty_id`, `loai_chung_tu`, `chung_tu_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `phieu_kho` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `so` VARCHAR(30) NOT NULL,
  `loai` ENUM('nhap','xuat') NOT NULL,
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
  UNIQUE KEY `ux_phieu_kho_so` (`cong_ty_id`, `so`),
  KEY `ix_phieu_kho_ngay` (`cong_ty_id`, `ngay`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `phieu_kho_dong` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `phieu_id` BIGINT UNSIGNED NOT NULL,
  `so_dong` INT NOT NULL,
  `mat_hang_id` BIGINT UNSIGNED NOT NULL,
  `so_luong` DECIMAL(18,3) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `ix_pk_dong` (`cong_ty_id`, `phieu_id`),
  CONSTRAINT `fk_pkd_phieu` FOREIGN KEY (`phieu_id`) REFERENCES `phieu_kho` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `phieu_xuat_kho` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `so` VARCHAR(30) NOT NULL,
  `ngay` DATE NOT NULL,
  `chi_nhanh_id` BIGINT UNSIGNED NOT NULL,
  `kho_id` BIGINT UNSIGNED NOT NULL,
  `don_hang_id` BIGINT UNSIGNED NOT NULL,
  `khach_hang_id` BIGINT UNSIGNED NOT NULL,
  `ghi_chu` VARCHAR(500) NULL,
  `da_ghi_so` TINYINT(1) NOT NULL DEFAULT 0,
  `phien_ban` INT NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_sua` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ux_pxk_so` (`cong_ty_id`, `so`),
  KEY `ix_pxk_don` (`cong_ty_id`, `don_hang_id`),
  CONSTRAINT `fk_pxk_don` FOREIGN KEY (`don_hang_id`) REFERENCES `don_hang_khach` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `phieu_xuat_kho_dong` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `phieu_id` BIGINT UNSIGNED NOT NULL,
  `so_dong` INT NOT NULL,
  `don_hang_dong_id` BIGINT UNSIGNED NOT NULL,
  `mat_hang_id` BIGINT UNSIGNED NOT NULL,
  `so_luong` DECIMAL(18,3) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `ix_pxkd` (`cong_ty_id`, `phieu_id`),
  CONSTRAINT `fk_pxkd_phieu` FOREIGN KEY (`phieu_id`) REFERENCES `phieu_xuat_kho` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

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
  `tong_tra_lai` DECIMAL(18,2) NOT NULL DEFAULT 0,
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

CREATE TABLE IF NOT EXISTS `dieu_chinh_cong_no` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `so` VARCHAR(30) NOT NULL,
  `ngay` DATE NOT NULL,
  `chi_nhanh_id` BIGINT UNSIGNED NOT NULL,
  `doi_tac_id` BIGINT UNSIGNED NOT NULL,
  `nhom_cong_no` ENUM('khach_hang','nha_cung_cap') NOT NULL,
  `kieu` ENUM('tang','giam') NOT NULL,
  `so_tien` DECIMAL(18,2) NOT NULL,
  `ly_do` VARCHAR(500) NOT NULL,
  `da_ghi_so` TINYINT(1) NOT NULL DEFAULT 0,
  `phien_ban` INT NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_sua` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ux_dccn_so` (`cong_ty_id`, `so`),
  KEY `ix_dccn_dt` (`cong_ty_id`, `doi_tac_id`, `nhom_cong_no`),
  CONSTRAINT `fk_dccn_dt` FOREIGN KEY (`doi_tac_id`) REFERENCES `doi_tac` (`id`),
  CONSTRAINT `fk_dccn_cn` FOREIGN KEY (`chi_nhanh_id`) REFERENCES `chi_nhanh` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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

-- Giai đoạn 14: khóa sổ theo tháng
CREATE TABLE IF NOT EXISTS `ky_khoa_so` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `nam` SMALLINT NOT NULL,
  `thang` TINYINT NOT NULL,
  `da_dong` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_dong_id` BIGINT UNSIGNED NULL,
  `ngay_dong` DATETIME NULL,
  `nguoi_mo_id` BIGINT UNSIGNED NULL,
  `ngay_mo` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ux_kks` (`cong_ty_id`, `nam`, `thang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `co_hoi_ban_hang` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `so` VARCHAR(30) NOT NULL,
  `ten` VARCHAR(200) NOT NULL,
  `chi_nhanh_id` BIGINT UNSIGNED NOT NULL,
  `khach_hang_id` BIGINT UNSIGNED NOT NULL,
  `giai_doan` ENUM('moi','lien_he','bao_gia','dam_phan','thang','thua') NOT NULL DEFAULT 'moi',
  `gia_tri_du_kien` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `xac_suat` TINYINT UNSIGNED NOT NULL DEFAULT 10,
  `ngay_du_kien_chot` DATE NULL,
  `ly_do_thua` VARCHAR(300) NULL,
  `ghi_chu` VARCHAR(1000) NULL,
  `phien_ban` INT NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_sua` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ux_cohoi_so` (`cong_ty_id`, `so`),
  KEY `ix_cohoi_gd` (`cong_ty_id`, `giai_doan`),
  CONSTRAINT `fk_cohoi_kh` FOREIGN KEY (`khach_hang_id`) REFERENCES `doi_tac` (`id`),
  CONSTRAINT `fk_cohoi_cn` FOREIGN KEY (`chi_nhanh_id`) REFERENCES `chi_nhanh` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `su_kien_crm` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `loai` ENUM('goi_dien','gap_mat','email','bao_gia','khac') NOT NULL DEFAULT 'goi_dien',
  `tieu_de` VARCHAR(200) NOT NULL,
  `noi_dung` VARCHAR(1000) NULL,
  `chi_nhanh_id` BIGINT UNSIGNED NOT NULL,
  `khach_hang_id` BIGINT UNSIGNED NULL,
  `co_hoi_id` BIGINT UNSIGNED NULL,
  `han` DATE NULL,
  `da_xong` TINYINT(1) NOT NULL DEFAULT 0,
  `ngay_xong` DATETIME NULL,
  `phien_ban` INT NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_sua` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ix_sk_han` (`cong_ty_id`, `da_xong`, `han`),
  KEY `ix_sk_kh` (`cong_ty_id`, `khach_hang_id`),
  KEY `ix_sk_ch` (`cong_ty_id`, `co_hoi_id`),
  CONSTRAINT `fk_sk_kh` FOREIGN KEY (`khach_hang_id`) REFERENCES `doi_tac` (`id`),
  CONSTRAINT `fk_sk_ch` FOREIGN KEY (`co_hoi_id`) REFERENCES `co_hoi_ban_hang` (`id`),
  CONSTRAINT `fk_sk_cn` FOREIGN KEY (`chi_nhanh_id`) REFERENCES `chi_nhanh` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS `cong_viec` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `tieu_de` VARCHAR(200) NOT NULL,
  `mo_ta` VARCHAR(2000) NULL,
  `nguoi_nhan_id` BIGINT UNSIGNED NOT NULL,
  `han` DATE NULL,
  `uu_tien` ENUM('thap','trung_binh','cao') NOT NULL DEFAULT 'trung_binh',
  `trang_thai` ENUM('moi','dang_lam','xong','huy') NOT NULL DEFAULT 'moi',
  `ngay_xong` DATETIME NULL,
  `khach_hang_id` BIGINT UNSIGNED NULL,
  `co_hoi_id` BIGINT UNSIGNED NULL,
  `phien_ban` INT NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_sua` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ix_cv_nhan` (`cong_ty_id`, `nguoi_nhan_id`, `trang_thai`, `han`),
  KEY `ix_cv_han` (`cong_ty_id`, `trang_thai`, `han`),
  CONSTRAINT `fk_cv_nhan` FOREIGN KEY (`nguoi_nhan_id`) REFERENCES `nguoi_dung` (`id`),
  CONSTRAINT `fk_cv_kh` FOREIGN KEY (`khach_hang_id`) REFERENCES `doi_tac` (`id`),
  CONSTRAINT `fk_cv_ch` FOREIGN KEY (`co_hoi_id`) REFERENCES `co_hoi_ban_hang` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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


CREATE TABLE IF NOT EXISTS `nhan_vien` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ma` VARCHAR(30) NOT NULL,
  `ho_ten` VARCHAR(150) NOT NULL,
  `chuc_vu` VARCHAR(100) NULL,
  `chi_nhanh_id` BIGINT UNSIGNED NOT NULL,
  `ngay_vao_lam` DATE NULL,
  `ngay_nghi_viec` DATE NULL,
  `dien_thoai` VARCHAR(30) NULL,
  `email` VARCHAR(150) NULL,
  `ma_so_thue` VARCHAR(20) NULL,
  `ngay_sinh` DATE NULL,
  `ngan_hang` VARCHAR(100) NULL,
  `so_tai_khoan` VARCHAR(40) NULL,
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


CREATE TABLE IF NOT EXISTS `nop_thue` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `so` VARCHAR(30) NOT NULL,
  `ngay` DATE NOT NULL,
  `loai_thue` ENUM('gtgt','tncn','tndn','khac') NOT NULL,
  `nam` SMALLINT UNSIGNED NOT NULL,
  `thang` TINYINT UNSIGNED NOT NULL COMMENT 'tháng của kỳ thuế (với kỳ quý: tháng cuối quý)',
  `chi_nhanh_id` BIGINT UNSIGNED NOT NULL,
  `so_tien` DECIMAL(18,2) NOT NULL,
  `ghi_chu` VARCHAR(500) NULL,
  `phieu_chi_id` BIGINT UNSIGNED NULL,
  `phien_ban` INT NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_sua` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ux_nt_so` (`cong_ty_id`, `so`),
  KEY `ix_nt_ky` (`cong_ty_id`, `loai_thue`, `nam`, `thang`),
  CONSTRAINT `fk_nt_cn` FOREIGN KEY (`chi_nhanh_id`) REFERENCES `chi_nhanh` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `bang_gia` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ten` VARCHAR(200) NOT NULL,
  `loai` ENUM('ban','mua') NOT NULL,
  `doi_tac_id` BIGINT UNSIGNED NULL COMMENT 'rỗng = không riêng một đối tác',
  `nhom_doi_tac_id` BIGINT UNSIGNED NULL COMMENT 'rỗng = mọi nhóm',
  `tu_ngay` DATE NULL,
  `den_ngay` DATE NULL,
  `dang_ap_dung` TINYINT(1) NOT NULL DEFAULT 1,
  `ghi_chu` VARCHAR(500) NULL,
  `phien_ban` INT NOT NULL DEFAULT 1,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_sua` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ix_bg_loai` (`cong_ty_id`, `loai`, `da_xoa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `bang_gia_dong` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `bang_gia_id` BIGINT UNSIGNED NOT NULL,
  `so_dong` INT NOT NULL,
  `mat_hang_id` BIGINT UNSIGNED NOT NULL,
  `so_luong_tu` DECIMAL(18,3) NOT NULL DEFAULT 1 COMMENT 'giá áp dụng từ số lượng này',
  `don_gia` DECIMAL(18,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `ix_bgd_tra` (`cong_ty_id`, `mat_hang_id`, `bang_gia_id`),
  CONSTRAINT `fk_bgd_bg` FOREIGN KEY (`bang_gia_id`) REFERENCES `bang_gia` (`id`),
  CONSTRAINT `fk_bgd_mh` FOREIGN KEY (`mat_hang_id`) REFERENCES `mat_hang` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

-- Giai đoạn 23: đa tiền tệ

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

CREATE TABLE IF NOT EXISTS `tai_khoan_ke_toan` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `ma` VARCHAR(20) NOT NULL,
  `ten` VARCHAR(200) NOT NULL,
  `loai` ENUM('tai_san','no_phai_tra','von','doanh_thu','chi_phi') NOT NULL,
  `tinh_chat` ENUM('no','co') NOT NULL COMMENT 'bên có số dư thông thường',
  `dang_hoat_dong` TINYINT(1) NOT NULL DEFAULT 1,
  `la_he_thong` TINYINT(1) NOT NULL DEFAULT 0,
  `da_xoa` TINYINT(1) NOT NULL DEFAULT 0,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_tkkt_ma` (`cong_ty_id`,`ma`),
  CONSTRAINT `fk_tkkt_ct` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `but_toan` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `so` VARCHAR(40) NOT NULL,
  `ngay` DATE NOT NULL,
  `dien_giai` VARCHAR(500) NULL,
  `nguon` VARCHAR(30) NOT NULL DEFAULT 'thu_cong' COMMENT 'thu_cong hoặc loại chứng từ tự sinh',
  `nguon_id` BIGINT UNSIGNED NULL,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ix_bt_ngay` (`cong_ty_id`,`ngay`),
  KEY `ix_bt_nguon` (`cong_ty_id`,`nguon`,`nguon_id`),
  CONSTRAINT `fk_bt_ct` FOREIGN KEY (`cong_ty_id`) REFERENCES `cong_ty` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `but_toan_dong` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `but_toan_id` BIGINT UNSIGNED NOT NULL,
  `tai_khoan_id` BIGINT UNSIGNED NOT NULL,
  `no` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `co` DECIMAL(18,2) NOT NULL DEFAULT 0,
  `doi_tac_id` BIGINT UNSIGNED NULL,
  `dien_giai` VARCHAR(255) NULL,
  PRIMARY KEY (`id`),
  KEY `ix_btd_tk` (`cong_ty_id`,`tai_khoan_id`),
  KEY `ix_btd_bt` (`but_toan_id`),
  CONSTRAINT `fk_btd_bt` FOREIGN KEY (`but_toan_id`) REFERENCES `but_toan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `cham_cong` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cong_ty_id` BIGINT UNSIGNED NOT NULL,
  `nhan_vien_id` BIGINT UNSIGNED NOT NULL,
  `ngay` DATE NOT NULL,
  `trang_thai` ENUM('di_lam','nua_ngay','nghi_phep','nghi_le','nghi_khong_luong','vang') NOT NULL DEFAULT 'di_lam',
  `gio_tang_ca` DECIMAL(5,2) NOT NULL DEFAULT 0,
  `ghi_chu` VARCHAR(200) NULL,
  `nguoi_tao_id` BIGINT UNSIGNED NULL,
  `ngay_cap_nhat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_cc_nv_ngay` (`cong_ty_id`,`nhan_vien_id`,`ngay`),
  KEY `ix_cc_ngay` (`cong_ty_id`,`ngay`),
  CONSTRAINT `fk_cc_nv` FOREIGN KEY (`nhan_vien_id`) REFERENCES `nhan_vien` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- Giai đoạn 8: tài khoản quỹ, phiếu thu / phiếu chi (công nợ khách hàng)
-- Chạy được nhiều lần. Cài mới đã gộp sẵn trong cau_truc.sql.
-- =====================================================================
SET NAMES utf8mb4;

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
  `ly_do_id` BIGINT UNSIGNED NULL,
  `so_tien` DECIMAL(18,2) NOT NULL,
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

-- Công ty đã có: bổ sung một quỹ tiền mặt mặc định.
INSERT INTO tai_khoan_quy (cong_ty_id, ma, ten, loai, thu_tu, la_mac_dinh, la_he_thong)
SELECT c.id, 'tien_mat', 'Tiền mặt', 'tien_mat', 1, 1, 1 FROM cong_ty c
 WHERE NOT EXISTS (SELECT 1 FROM tai_khoan_quy q WHERE q.cong_ty_id = c.id);

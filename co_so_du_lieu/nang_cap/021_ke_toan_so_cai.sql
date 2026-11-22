-- Kế toán sổ cái: hệ thống tài khoản, bút toán và dòng bút toán. Chạy được nhiều lần.
SET NAMES utf8mb4;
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

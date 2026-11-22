-- Công việc, nhắc việc. Chạy được nhiều lần.
SET NAMES utf8mb4;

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

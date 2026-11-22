-- Điều chỉnh công nợ (tăng/giảm nợ khách hàng hoặc nhà cung cấp). Chạy được nhiều lần.
SET NAMES utf8mb4;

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

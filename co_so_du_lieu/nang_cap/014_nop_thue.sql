-- Nộp thuế: sổ các khoản nộp thuế, mỗi khoản gắn một phiếu chi. Chạy được nhiều lần.
SET NAMES utf8mb4;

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

INSERT IGNORE INTO day_so_chung_tu (cong_ty_id, loai_chung_tu, ten, tien_to, do_dai_so, dat_lai_theo_nam)
SELECT id, 'nop_thue', 'Nộp thuế', 'NT-', 6, 0 FROM cong_ty;

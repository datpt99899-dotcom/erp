-- Bảng giá bán và giá mua. Chạy được nhiều lần.
SET NAMES utf8mb4;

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

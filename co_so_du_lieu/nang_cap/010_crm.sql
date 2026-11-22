-- CRM: cơ hội bán hàng và sự kiện chăm sóc khách. Chạy được nhiều lần.
SET NAMES utf8mb4;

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

INSERT IGNORE INTO day_so_chung_tu (cong_ty_id, loai_chung_tu, ten, tien_to, do_dai_so, dat_lai_theo_nam)
SELECT id, 'co_hoi_ban_hang', 'Cơ hội bán hàng', 'CH-', 6, 0 FROM cong_ty;

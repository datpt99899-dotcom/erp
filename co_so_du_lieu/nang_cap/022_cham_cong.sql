-- Chấm công theo ngày cho nhân viên. Chạy được nhiều lần.
SET NAMES utf8mb4;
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

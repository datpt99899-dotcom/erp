-- Giới hạn đăng nhập sai theo địa chỉ IP. Chạy một lần (chạy lại không sao).
CREATE TABLE IF NOT EXISTS `lan_dang_nhap_sai` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `dia_chi_ip` VARCHAR(45) NOT NULL,
  `ngay_tao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ix_ldns_ip` (`dia_chi_ip`,`ngay_tao`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Phiếu thu/chi bằng ngoại tệ: quỹ ghi VND thực tế (so_tien), công nợ ghi theo tỷ giá của đơn (so_tien_cong_no). Chạy được nhiều lần.
SET NAMES utf8mb4;
SET @c = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'phieu_thu_chi' AND COLUMN_NAME = 'tien_te_id');
SET @s = IF(@c = 0, 'ALTER TABLE `phieu_thu_chi` ADD COLUMN `tien_te_id` BIGINT UNSIGNED NULL AFTER `so_tien`, ADD COLUMN `ty_gia` DECIMAL(18,4) NOT NULL DEFAULT 1 AFTER `tien_te_id`, ADD COLUMN `so_tien_ngoai_te` DECIMAL(18,4) NULL AFTER `ty_gia`, ADD COLUMN `so_tien_cong_no` DECIMAL(18,2) NOT NULL DEFAULT 0 AFTER `so_tien_ngoai_te`', 'SELECT 1');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
UPDATE `phieu_thu_chi` SET so_tien_cong_no = so_tien WHERE so_tien_cong_no = 0 AND tien_te_id IS NULL;

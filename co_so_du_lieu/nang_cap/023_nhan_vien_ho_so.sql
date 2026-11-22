-- Hồ sơ nhân viên: email, mã số thuế cá nhân, ngân hàng, ngày sinh, ngày nghỉ việc. Chạy được nhiều lần.
SET NAMES utf8mb4;
SET @c = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'nhan_vien' AND COLUMN_NAME = 'ma_so_thue');
SET @s = IF(@c = 0, 'ALTER TABLE `nhan_vien` ADD COLUMN `email` VARCHAR(150) NULL AFTER `dien_thoai`, ADD COLUMN `ma_so_thue` VARCHAR(20) NULL AFTER `email`, ADD COLUMN `ngay_sinh` DATE NULL AFTER `ma_so_thue`, ADD COLUMN `ngan_hang` VARCHAR(100) NULL AFTER `ngay_sinh`, ADD COLUMN `so_tai_khoan` VARCHAR(40) NULL AFTER `ngan_hang`, ADD COLUMN `ngay_nghi_viec` DATE NULL AFTER `ngay_vao_lam`', 'SELECT 1');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

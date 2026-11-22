-- Sửa phiếu chi tự tạo từ Bảng lương và Nộp thuế bị thiếu lý do thu chi (nên hạch toán nhầm vào 331).
-- Chạy một lần. Sau đó vào Kế toán > Sổ cái: sổ sẽ tự dựng lại khi mở lần đầu hoặc khi ghi sổ chứng từ mới.
UPDATE phieu_thu_chi p
  JOIN bang_luong b ON b.phieu_chi_id = p.id AND b.cong_ty_id = p.cong_ty_id
  JOIN ly_do_thu_chi l ON l.cong_ty_id = p.cong_ty_id AND l.nhom = 'tra_luong'
   SET p.ly_do_id = l.id
 WHERE p.ly_do_id IS NULL;
UPDATE phieu_thu_chi p
  JOIN nop_thue n ON n.phieu_chi_id = p.id AND n.cong_ty_id = p.cong_ty_id
  JOIN ly_do_thu_chi l ON l.cong_ty_id = p.cong_ty_id AND l.nhom = 'nop_thue'
   SET p.ly_do_id = l.id
 WHERE p.ly_do_id IS NULL;
-- Phiếu chi lương / nộp thuế cũ có số tiền công nợ = 0 nên bị tính nhầm thành lỗ tỷ giá (635).
UPDATE phieu_thu_chi SET so_tien_cong_no = so_tien
 WHERE so_tien_cong_no = 0 AND so_tien > 0 AND (so_tien_ngoai_te IS NULL OR so_tien_ngoai_te = 0)
   AND ly_do_id IN (SELECT id FROM ly_do_thu_chi WHERE nhom IN ('tra_luong', 'nop_thue'));

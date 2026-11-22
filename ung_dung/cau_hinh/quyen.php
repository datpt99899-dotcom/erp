<?php
/**
 * Danh sách quyền của toàn hệ thống: phân hệ => [tên, nhóm, [hành động]].
 * Mã quyền dạng phan_he.hanh_dong (ví dụ khach_hang.xem). Các quyền của danh mục chung
 * (danh_muc_chung.<tên>.xem|tao|sua|xoa) được sinh tự động từ danh_muc_chung.php.
 * Thêm phân hệ mới ở đây rồi mở /he-thong để bấm "Đồng bộ quyền" (hoặc chạy lại trình cài đặt).
 */
return [
    'hanh_dong' => [
        'xem' => 'Xem', 'tao' => 'Tạo', 'sua' => 'Sửa', 'xoa' => 'Xóa', 'ghi_so' => 'Ghi sổ', 'xuat' => 'Xuất, in',
        'dong' => 'Đóng tháng', 'mo' => 'Mở lại tháng', 'dung' => 'Sử dụng',
        'danh_dau_san_xuat' => 'Đánh dấu đã sản xuất xong',
    ],
    // Ký hiệu rút gọn dùng trong vai_tro_mau.php
    'ky_hieu' => ['x' => 'xem', 't' => 'tao', 's' => 'sua', 'd' => 'xoa', 'g' => 'ghi_so', 'u' => 'xuat'],

    'phan_he' => [
        'bang_dieu_khien'    => ['Bảng điều khiển', 'Chung', ['xem']],
        'bao_cao'            => ['Báo cáo', 'Chung', ['xem', 'xuat']],
        'bao_cao_gia_von'    => ['Báo cáo giá vốn và lãi gộp', 'Chung', ['xem', 'xuat']],

        'khach_hang'         => ['Khách hàng', 'Bán hàng', ['xem', 'tao', 'sua', 'xoa', 'xuat']],
        'don_hang_khach'     => ['Đơn hàng của khách', 'Bán hàng', ['xem', 'tao', 'sua', 'xoa', 'ghi_so', 'xuat', 'danh_dau_san_xuat']],
        'phieu_xuat_kho'     => ['Phiếu xuất kho bán hàng', 'Bán hàng', ['xem', 'tao', 'sua', 'xoa', 'ghi_so', 'xuat']],
        'tra_lai_hang_khach' => ['Trả lại hàng của khách', 'Bán hàng', ['xem', 'tao', 'sua', 'xoa', 'ghi_so', 'xuat']],
        'bang_gia_ban'       => ['Bảng giá bán', 'Bán hàng', ['xem', 'tao', 'sua', 'xoa', 'xuat']],
        'hoa_don_gtgt'       => ['Hóa đơn GTGT đầu ra, đầu vào', 'Bán hàng', ['xem', 'tao', 'sua', 'xoa', 'ghi_so', 'xuat']],

        'nha_cung_cap'       => ['Nhà cung cấp', 'Mua hàng', ['xem', 'tao', 'sua', 'xoa', 'xuat']],
        'don_dat_ncc'        => ['Đơn hàng đặt nhà cung cấp', 'Mua hàng', ['xem', 'tao', 'sua', 'xoa', 'ghi_so', 'xuat']],
        'hoa_don_nhan_hang'  => ['Hóa đơn nhận hàng', 'Mua hàng', ['xem', 'tao', 'sua', 'xoa', 'ghi_so', 'xuat']],
        'tra_lai_hang_ncc'   => ['Trả lại hàng cho nhà cung cấp', 'Mua hàng', ['xem', 'tao', 'sua', 'xoa', 'ghi_so', 'xuat']],
        'chi_phi_bo_sung'    => ['Chi phí bổ sung', 'Mua hàng', ['xem', 'tao', 'sua', 'xoa', 'ghi_so', 'xuat']],
        'bang_gia_mua'       => ['Bảng giá mua', 'Mua hàng', ['xem', 'tao', 'sua', 'xoa', 'xuat']],

        'mat_hang'           => ['Mặt hàng', 'Kho bãi', ['xem', 'tao', 'sua', 'xoa', 'xuat']],
        'kho'                => ['Kho', 'Kho bãi', ['xem', 'tao', 'sua', 'xoa']],
        'phieu_kho'          => ['Phiếu nhập, xuất, chuyển kho, kiểm kê', 'Kho bãi', ['xem', 'tao', 'sua', 'xoa', 'ghi_so', 'xuat']],

        'phieu_thu_chi'      => ['Phiếu thu, phiếu chi', 'Tiền', ['xem', 'tao', 'sua', 'xoa', 'ghi_so', 'xuat']],
        'tai_khoan_quy'      => ['Tài khoản quỹ', 'Tiền', ['xem', 'tao', 'sua', 'xoa']],
        'dieu_chinh_cong_no' => ['Điều chỉnh công nợ', 'Tiền', ['xem', 'tao', 'sua', 'xoa', 'ghi_so', 'xuat']],
        'ky_khoa_so'         => ['Đóng, mở tháng', 'Tiền', ['dong', 'mo']],
        'nop_thue'           => ['Tờ khai và nộp thuế', 'Tiền', ['xem', 'tao', 'xoa', 'xuat']],

        'crm'                => ['CRM: sự kiện, cơ hội', 'CRM và công việc', ['xem', 'tao', 'sua', 'xoa', 'xuat']],
        'cong_viec'          => ['Công việc, nhắc việc', 'CRM và công việc', ['xem', 'tao', 'sua', 'xoa', 'xuat']],

        'san_xuat'           => ['Sản xuất: định mức, lệnh sản xuất', 'Sản xuất và lương', ['xem', 'tao', 'sua', 'xoa', 'ghi_so', 'xuat']],
        'tien_luong'         => ['Tiền lương, nhân viên', 'Sản xuất và lương', ['xem', 'tao', 'sua', 'xoa', 'ghi_so', 'xuat']],

        'nhap_excel'         => ['Nhập dữ liệu từ Excel', 'Công cụ', ['dung']],

        'nguoi_dung'         => ['Người dùng', 'Quản trị công ty', ['xem', 'tao', 'sua', 'xoa']],
        'vai_tro'            => ['Vai trò và quyền', 'Quản trị công ty', ['xem', 'tao', 'sua', 'xoa']],
        'chi_nhanh'          => ['Chi nhánh', 'Quản trị công ty', ['xem', 'tao', 'sua', 'xoa']],
        'cai_dat_cong_ty'    => ['Cài đặt công ty', 'Quản trị công ty', ['xem', 'sua']],
        'day_so_chung_tu'    => ['Dãy số chứng từ', 'Quản trị công ty', ['xem', 'sua']],
        'truong_tuy_chinh'   => ['Trường tùy chọn', 'Quản trị công ty', ['xem', 'tao', 'sua', 'xoa']],
        'mau_in'             => ['Mẫu in', 'Quản trị công ty', ['xem', 'sua']],
        'nhat_ky'            => ['Nhật ký thao tác', 'Quản trị công ty', ['xem']],
        'ke_toan'            => ['Kế toán sổ cái (tài khoản, bút toán, sổ cái)', 'Tiền', ['xem', 'tao', 'sua', 'xoa', 'xuat']],
        'ty_gia'             => ['Tỷ giá', 'Quản trị công ty', ['xem', 'tao', 'xoa']],
        'nhap_du_lieu'       => ['Nhập dữ liệu từ Excel', 'Quản trị công ty', ['xem', 'tao']],
    ],
];

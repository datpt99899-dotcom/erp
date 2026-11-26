<?php
/**
 * Thanh bên trái và menu lớn. Mỗi nhóm có các cột; mỗi cột có tiêu đề và các mục.
 * Mục không có 'url' là chức năng của giai đoạn sau: bấm vào mở trang "Sắp ra mắt".
 * 'quyen' là mã quyền cần có để thấy mục (người dùng quản trị công ty luôn thấy).
 */
$sap = static fn(string $khoa, string $ten, string $quyen): array => ['khoa' => $khoa, 'ten' => $ten, 'quyen' => $quyen];

return [
    ['khoa' => 'crm', 'ten' => 'CRM', 'bt' => 'crm', 'cot' => [
        ['tieu_de' => 'Khách hàng tiềm năng', 'muc' => [['khoa' => 'co_hoi_ban_hang', 'ten' => 'Cơ hội bán hàng', 'url' => '/co-hoi-ban-hang', 'quyen' => 'crm.xem'], ['khoa' => 'su_kien', 'ten' => 'Sự kiện chăm sóc', 'url' => '/su-kien-crm', 'quyen' => 'crm.xem']]],
        ['tieu_de' => 'Đối tác', 'muc' => [['khoa' => 'khach_hang', 'ten' => 'Khách hàng', 'url' => '/khach-hang', 'quyen' => 'khach_hang.xem']]],
    ]],
    ['khoa' => 'ban_hang', 'ten' => 'Bán hàng', 'bt' => 'ban_hang', 'cot' => [
        ['tieu_de' => 'Chứng từ bán hàng', 'muc' => [
            ['khoa' => 'don_hang_khach', 'ten' => 'Đơn hàng của khách', 'url' => '/don-hang-khach', 'quyen' => 'don_hang_khach.xem'],
            ['khoa' => 'phieu_xuat_kho', 'ten' => 'Phiếu xuất kho bán hàng', 'url' => '/phieu-xuat-kho', 'quyen' => 'phieu_xuat_kho.xem'],
            ['khoa' => 'tra_lai_hang_khach', 'ten' => 'Trả lại hàng của khách', 'url' => '/tra-lai-hang-khach', 'quyen' => 'tra_lai_hang_khach.xem'],
        ]],
        ['tieu_de' => 'Giá và hóa đơn', 'muc' => [['khoa' => 'bang_gia_ban', 'ten' => 'Bảng giá bán', 'url' => '/bang-gia-ban', 'quyen' => 'bang_gia_ban.xem'], ['khoa' => 'hoa_don_gtgt', 'ten' => 'Hóa đơn GTGT', 'url' => '/hoa-don-gtgt', 'quyen' => 'hoa_don_gtgt.xem']]],
        ['tieu_de' => 'Khách hàng', 'muc' => [['khoa' => 'khach_hang', 'ten' => 'Khách hàng', 'url' => '/khach-hang', 'quyen' => 'khach_hang.xem']]],
    ]],
    ['khoa' => 'mua_hang', 'ten' => 'Mua hàng', 'bt' => 'mua_hang', 'cot' => [
        ['tieu_de' => 'Chứng từ mua hàng', 'muc' => [
            ['khoa' => 'don_dat_ncc', 'ten' => 'Đơn đặt nhà cung cấp', 'url' => '/don-dat-ncc', 'quyen' => 'don_dat_ncc.xem'],
            ['khoa' => 'hoa_don_nhan_hang', 'ten' => 'Hóa đơn nhận hàng', 'url' => '/hoa-don-nhan-hang', 'quyen' => 'hoa_don_nhan_hang.xem'],
            ['khoa' => 'tra_lai_hang_ncc', 'ten' => 'Trả lại hàng cho nhà cung cấp', 'url' => '/tra-lai-hang-ncc', 'quyen' => 'tra_lai_hang_ncc.xem'],
        ]],
        ['tieu_de' => 'Giá và chi phí', 'muc' => [['khoa' => 'bang_gia_mua', 'ten' => 'Bảng giá mua', 'url' => '/bang-gia-mua', 'quyen' => 'bang_gia_mua.xem'], ['khoa' => 'chi_phi_bo_sung', 'ten' => 'Chi phí bổ sung', 'url' => '/chi-phi-bo-sung', 'quyen' => 'chi_phi_bo_sung.xem']]],
        ['tieu_de' => 'Nhà cung cấp', 'muc' => [['khoa' => 'nha_cung_cap', 'ten' => 'Nhà cung cấp', 'url' => '/nha-cung-cap', 'quyen' => 'nha_cung_cap.xem']]],
    ]],
    ['khoa' => 'kho', 'ten' => 'Kho bãi', 'bt' => 'kho', 'cot' => [
        ['tieu_de' => 'Chứng từ kho', 'muc' => [['khoa' => 'phieu_kho', 'ten' => 'Phiếu nhập, xuất kho', 'url' => '/phieu-kho', 'quyen' => 'phieu_kho.xem'], ['khoa' => 'phieu_chuyen_kho', 'ten' => 'Phiếu chuyển kho', 'url' => '/phieu-chuyen-kho', 'quyen' => 'phieu_kho.xem'], ['khoa' => 'phieu_kiem_ke', 'ten' => 'Phiếu kiểm kê', 'url' => '/phieu-kiem-ke', 'quyen' => 'phieu_kho.xem'], ['khoa' => 'ton_kho', 'ten' => 'Tồn kho', 'url' => '/ton-kho', 'quyen' => 'phieu_kho.xem']]],
        ['tieu_de' => 'Danh mục', 'muc' => [['khoa' => 'mat_hang', 'ten' => 'Mặt hàng', 'url' => '/mat-hang', 'quyen' => 'mat_hang.xem'], ['khoa' => 'kho_hang', 'ten' => 'Kho', 'url' => '/danh-muc/kho', 'quyen' => 'kho.xem']]],
    ]],
    ['khoa' => 'cong_viec', 'ten' => 'Công việc', 'bt' => 'cong_viec', 'cot' => [
        ['tieu_de' => 'Công việc', 'muc' => [['khoa' => 'cong_viec_cua_toi', 'ten' => 'Công việc của tôi', 'url' => '/cong-viec-cua-toi', 'quyen' => 'cong_viec.xem'], ['khoa' => 'cong_viec', 'ten' => 'Tất cả công việc', 'url' => '/cong-viec', 'quyen' => 'cong_viec.xem']]],
    ]],
    ['khoa' => 'san_xuat', 'ten' => 'Sản xuất', 'bt' => 'san_xuat', 'cot' => [
        ['tieu_de' => 'Sản xuất', 'muc' => [['khoa' => 'dinh_muc', 'ten' => 'Định mức', 'url' => '/dinh-muc', 'quyen' => 'san_xuat.xem'], ['khoa' => 'lenh_san_xuat', 'ten' => 'Lệnh sản xuất', 'url' => '/lenh-san-xuat', 'quyen' => 'san_xuat.xem']]],
    ]],
    ['khoa' => 'tien', 'ten' => 'Tiền', 'bt' => 'tien', 'cot' => [
        ['tieu_de' => 'Thu chi', 'muc' => [['khoa' => 'phieu_thu_chi', 'ten' => 'Phiếu thu, phiếu chi', 'url' => '/phieu-thu-chi', 'quyen' => 'phieu_thu_chi.xem'], ['khoa' => 'tai_khoan_quy', 'ten' => 'Tài khoản quỹ', 'url' => '/danh-muc/tai_khoan_quy', 'quyen' => 'tai_khoan_quy.xem']]],
        ['tieu_de' => 'Kế toán', 'muc' => [['khoa' => 'kt_tai_khoan', 'ten' => 'Hệ thống tài khoản', 'url' => '/ke-toan/tai-khoan', 'quyen' => 'ke_toan.xem'], ['khoa' => 'kt_but_toan', 'ten' => 'Bút toán', 'url' => '/ke-toan/but-toan', 'quyen' => 'ke_toan.xem'], ['khoa' => 'kt_ket_chuyen', 'ten' => 'Kết chuyển cuối kỳ', 'url' => '/ke-toan/ket-chuyen', 'quyen' => 'ke_toan.xem']]],
        ['tieu_de' => 'Kỳ kế toán', 'muc' => [['khoa' => 'dong_thang', 'ten' => 'Đóng tháng', 'url' => '/dong-thang', 'quyen' => 'ky_khoa_so.dong']]],
        ['tieu_de' => 'Công nợ', 'muc' => [['khoa' => 'cong_no_khach_hang', 'ten' => 'Công nợ khách hàng', 'url' => '/cong-no-khach-hang', 'quyen' => 'phieu_thu_chi.xem'], ['khoa' => 'cong_no_nha_cung_cap', 'ten' => 'Công nợ nhà cung cấp', 'url' => '/cong-no-nha-cung-cap', 'quyen' => 'phieu_thu_chi.xem'], ['khoa' => 'dieu_chinh_cong_no', 'ten' => 'Điều chỉnh công nợ', 'url' => '/dieu-chinh-cong-no', 'quyen' => 'dieu_chinh_cong_no.xem']]],
    ]],
    ['khoa' => 'tien_luong', 'ten' => 'Tiền lương', 'bt' => 'tien_luong', 'cot' => [
        ['tieu_de' => 'Tiền lương', 'muc' => [['khoa' => 'bang_luong', 'ten' => 'Bảng lương', 'url' => '/bang-luong', 'quyen' => 'tien_luong.xem'], ['khoa' => 'cham_cong', 'ten' => 'Chấm công', 'url' => '/cham-cong', 'quyen' => 'tien_luong.xem'], ['khoa' => 'nhan_vien', 'ten' => 'Nhân viên', 'url' => '/nhan-vien', 'quyen' => 'tien_luong.xem'], ['khoa' => 'thong_so_luong', 'ten' => 'Thông số lương', 'url' => '/thong-so-luong', 'quyen' => 'tien_luong.xem']]],
    ]],
    ['khoa' => 'nop_thue', 'ten' => 'Nộp thuế', 'bt' => 'nop_thue', 'cot' => [
        ['tieu_de' => 'Thuế', 'muc' => [['khoa' => 'to_khai_thue', 'ten' => 'Tờ khai thuế', 'url' => '/to-khai-thue', 'quyen' => 'nop_thue.xem'], ['khoa' => 'nop_thue', 'ten' => 'Nộp thuế', 'url' => '/nop-thue', 'quyen' => 'nop_thue.xem']]],
    ]],
    ['khoa' => 'bao_cao', 'ten' => 'Báo cáo', 'bt' => 'bao_cao', 'cot' => [
        ['tieu_de' => 'Bán hàng và công nợ', 'muc' => [
            ['khoa' => 'bc_doanh_thu_khach', 'ten' => 'Doanh thu theo khách hàng', 'url' => '/bao-cao/doanh-thu-khach-hang', 'quyen' => 'bao_cao.xem'],
            ['khoa' => 'bc_doanh_thu_hang', 'ten' => 'Doanh thu theo mặt hàng', 'url' => '/bao-cao/doanh-thu-mat-hang', 'quyen' => 'bao_cao.xem'],
            ['khoa' => 'bc_no_thu', 'ten' => 'Tuổi nợ phải thu', 'url' => '/bao-cao/tuoi-no-phai-thu', 'quyen' => 'bao_cao.xem'],
            ['khoa' => 'bc_no_tra', 'ten' => 'Tuổi nợ phải trả', 'url' => '/bao-cao/tuoi-no-phai-tra', 'quyen' => 'bao_cao.xem'],
        ]],
        ['tieu_de' => 'Kho và giá vốn', 'muc' => [['khoa' => 'bc_nxt', 'ten' => 'Nhập – xuất – tồn', 'url' => '/bao-cao/nhap-xuat-ton', 'quyen' => 'bao_cao.xem'], ['khoa' => 'bc_gia_tri_ton', 'ten' => 'Giá trị tồn kho', 'url' => '/bao-cao/gia-tri-ton-kho', 'quyen' => 'bao_cao_gia_von.xem'], ['khoa' => 'bc_lai_gop', 'ten' => 'Lãi gộp theo mặt hàng', 'url' => '/bao-cao/lai-gop', 'quyen' => 'bao_cao_gia_von.xem'], ['khoa' => 'bc_doi_chieu_kho', 'ten' => 'Đối chiếu kho và sổ cái', 'url' => '/bao-cao/doi-chieu-kho-so-cai', 'quyen' => 'ke_toan.xem']]],
        ['tieu_de' => 'Kế hoạch mua bán', 'muc' => [
            ['khoa' => 'bc_de_xuat_mua', 'ten' => 'Đề xuất mua hàng', 'url' => '/bao-cao/de-xuat-mua', 'quyen' => 'bao_cao.xem'],
            ['khoa' => 'bc_cho_giao', 'ten' => 'Đơn bán chờ giao', 'url' => '/bao-cao/don-cho-giao', 'quyen' => 'bao_cao.xem'],
            ['khoa' => 'bc_cho_nhan', 'ten' => 'Đơn mua chờ nhận', 'url' => '/bao-cao/don-mua-cho-nhan', 'quyen' => 'bao_cao.xem'],
            ['khoa' => 'bc_ton_cham', 'ten' => 'Hàng tồn chậm luân chuyển', 'url' => '/bao-cao/ton-cham', 'quyen' => 'bao_cao_gia_von.xem'],
        ]],
        ['tieu_de' => 'Phân tích và tiền', 'muc' => [
            ['khoa' => 'kt_nhat_ky', 'ten' => 'Sổ nhật ký chung', 'url' => '/bao-cao/nhat-ky-chung', 'quyen' => 'ke_toan.xem'],
            ['khoa' => 'kt_so_cai', 'ten' => 'Sổ cái', 'url' => '/bao-cao/so-cai', 'quyen' => 'ke_toan.xem'],
            ['khoa' => 'kt_cdkt', 'ten' => 'Bảng cân đối kế toán', 'url' => '/bao-cao/can-doi-ke-toan', 'quyen' => 'ke_toan.xem'],
            ['khoa' => 'kt_can_doi', 'ten' => 'Bảng cân đối phát sinh', 'url' => '/bao-cao/can-doi-phat-sinh', 'quyen' => 'ke_toan.xem'],
            ['khoa' => 'bc_ket_qua', 'ten' => 'Kết quả kinh doanh', 'url' => '/bao-cao/ket-qua-kinh-doanh', 'quyen' => 'bao_cao_gia_von.xem'],
            ['khoa' => 'bc_theo_thang', 'ten' => 'Doanh thu theo tháng', 'url' => '/bao-cao/doanh-thu-thang', 'quyen' => 'bao_cao.xem'],
            ['khoa' => 'bc_nhan_vien', 'ten' => 'Doanh thu theo người phụ trách', 'url' => '/bao-cao/doanh-thu-nhan-vien', 'quyen' => 'bao_cao.xem'],
            ['khoa' => 'bc_mua_ncc', 'ten' => 'Mua hàng theo nhà cung cấp', 'url' => '/bao-cao/mua-hang-ncc', 'quyen' => 'bao_cao.xem'],
            ['khoa' => 'bc_so_quy', 'ten' => 'Sổ quỹ tổng hợp', 'url' => '/bao-cao/so-quy', 'quyen' => 'bao_cao.xem'],
            ['khoa' => 'bc_thu_chi', 'ten' => 'Thu, chi theo lý do', 'url' => '/bao-cao/thu-chi-ly-do', 'quyen' => 'bao_cao.xem'],
            ['khoa' => 'bc_ty_gia', 'ten' => 'Chênh lệch tỷ giá', 'url' => '/bao-cao/chenh-lech-ty-gia', 'quyen' => 'bao_cao.xem'],
        ]],
        ['tieu_de' => 'Tất cả', 'muc' => [['khoa' => 'bao_cao', 'ten' => 'Danh sách báo cáo', 'url' => '/bao-cao', 'quyen' => 'bao_cao.xem']]],
    ]],
    ['khoa' => 'cong_ty', 'ten' => 'Công ty', 'bt' => 'cong_ty', 'cot' => [
        ['tieu_de' => 'Con người', 'muc' => [
            ['khoa' => 'nguoi_dung', 'ten' => 'Người dùng', 'url' => '/nguoi-dung', 'quyen' => 'nguoi_dung.xem'],
            ['khoa' => 'vai_tro', 'ten' => 'Vai trò và quyền', 'url' => '/vai-tro', 'quyen' => 'vai_tro.xem'],
            ['khoa' => 'chi_nhanh', 'ten' => 'Chi nhánh', 'url' => '/danh-muc/chi_nhanh', 'quyen' => 'chi_nhanh.xem'],
        ]],
        ['tieu_de' => 'Danh mục', 'muc' => [
            ['khoa' => 'ty_gia', 'ten' => 'Tỷ giá ngoại tệ', 'url' => '/ty-gia', 'quyen' => 'ty_gia.xem'],
            ['khoa' => 'danh_muc', 'ten' => 'Danh mục chung', 'url' => '/danh-muc', 'quyen' => 'danh_muc_chung.don_vi_tinh.xem'],
        ]],
        ['tieu_de' => 'Thiết lập', 'muc' => [
            ['khoa' => 'cai_dat_cong_ty', 'ten' => 'Cài đặt công ty', 'url' => '/cai-dat/cong-ty', 'quyen' => 'cai_dat_cong_ty.xem'],
            ['khoa' => 'day_so', 'ten' => 'Dãy số chứng từ', 'url' => '/cai-dat/day-so', 'quyen' => 'day_so_chung_tu.xem'],
            ['khoa' => 'nhap_du_lieu', 'ten' => 'Nhập dữ liệu từ Excel', 'url' => '/nhap-du-lieu', 'quyen' => 'nhap_du_lieu.xem'],
            ['khoa' => 'nhat_ky', 'ten' => 'Nhật ký thao tác', 'url' => '/nhat-ky', 'quyen' => 'nhat_ky.xem'],
        ]],
    ]],
];

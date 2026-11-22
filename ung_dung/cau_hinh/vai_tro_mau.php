<?php
/**
 * Vai trò mẫu được tạo sẵn cho mỗi công ty mới.
 * Ký hiệu: x=xem t=tạo s=sửa d=xóa g=ghi sổ u=xuất/in; "+tên" thêm hành động riêng.
 * Vai trò quản trị công ty (la_quan_tri) luôn đủ mọi quyền nên không cần liệt kê.
 * Quyền xem các danh mục chung được cấp cho mọi vai trò.
 */
return [
    'quan_tri_cong_ty' => [
        'ten' => 'Quản trị công ty', 'mo_ta' => 'Toàn quyền trong công ty, không thể sửa hoặc xóa',
        'pham_vi' => 'tat_ca', 'la_quan_tri' => 1, 'quyen' => [],
    ],
    'giam_doc' => [
        'ten' => 'Giám đốc', 'mo_ta' => 'Xem và duyệt toàn bộ hoạt động', 'pham_vi' => 'tat_ca', 'la_quan_tri' => 0,
        'quyen' => [
            'bang_dieu_khien' => 'x', 'bao_cao' => 'xu', 'bao_cao_gia_von' => 'xu',
            'khach_hang' => 'xu', 'nha_cung_cap' => 'xu', 'mat_hang' => 'xu',
            'don_hang_khach' => 'xgu+danh_dau_san_xuat', 'phieu_xuat_kho' => 'xgu', 'tra_lai_hang_khach' => 'xgu',
            'bang_gia_ban' => 'xu', 'hoa_don_gtgt' => 'xu',
            'don_dat_ncc' => 'xgu', 'hoa_don_nhan_hang' => 'xgu', 'tra_lai_hang_ncc' => 'xgu',
            'chi_phi_bo_sung' => 'xu', 'bang_gia_mua' => 'xu',
            'phieu_kho' => 'xu', 'kho' => 'x', 'phieu_thu_chi' => 'xu', 'tai_khoan_quy' => 'x', 'dieu_chinh_cong_no' => 'xgu',
            'nop_thue' => 'xu', 'ke_toan' => 'xu', 'crm' => 'xu', 'cong_viec' => 'xtsu', 'san_xuat' => 'xu', 'tien_luong' => 'xu',
            'nguoi_dung' => 'x', 'vai_tro' => 'x', 'chi_nhanh' => 'x', 'cai_dat_cong_ty' => 'x',
            'day_so_chung_tu' => 'x', 'truong_tuy_chinh' => 'x', 'mau_in' => 'x', 'nhat_ky' => 'x',
        ],
    ],
    'kinh_doanh' => [
        'ten' => 'Kinh doanh', 'mo_ta' => 'Bán hàng và chăm sóc khách hàng; chỉ thấy khách và đơn do mình phụ trách',
        'pham_vi' => 'cua_minh', 'la_quan_tri' => 0,
        'quyen' => [
            'bang_dieu_khien' => 'x', 'bao_cao' => 'x',
            'khach_hang' => 'xtsu', 'nha_cung_cap' => 'x', 'mat_hang' => 'x',
            'don_hang_khach' => 'xtsu+danh_dau_san_xuat', 'phieu_xuat_kho' => 'x', 'tra_lai_hang_khach' => 'xtsu',
            'bang_gia_ban' => 'xu', 'hoa_don_gtgt' => 'x', 'phieu_kho' => 'x', 'kho' => 'x',
            'crm' => 'xtsdu', 'cong_viec' => 'xtsu', 'san_xuat' => 'x',
        ],
    ],
    'mua_hang' => [
        'ten' => 'Mua hàng', 'mo_ta' => 'Đặt hàng và theo dõi nhà cung cấp', 'pham_vi' => 'chi_nhanh', 'la_quan_tri' => 0,
        'quyen' => [
            'bang_dieu_khien' => 'x', 'bao_cao' => 'x',
            'khach_hang' => 'x', 'nha_cung_cap' => 'xtsu', 'mat_hang' => 'xtsu',
            'don_dat_ncc' => 'xtsu', 'hoa_don_nhan_hang' => 'xtsu', 'tra_lai_hang_ncc' => 'xtsu',
            'chi_phi_bo_sung' => 'xtsu', 'bang_gia_mua' => 'xtsu', 'hoa_don_gtgt' => 'x',
            'phieu_kho' => 'x', 'kho' => 'x', 'crm' => 'x', 'cong_viec' => 'xtsu', 'san_xuat' => 'x',
        ],
    ],
    'thu_kho' => [
        'ten' => 'Thủ kho', 'mo_ta' => 'Nhập, xuất, chuyển kho, kiểm kê', 'pham_vi' => 'chi_nhanh', 'la_quan_tri' => 0,
        'quyen' => [
            'bang_dieu_khien' => 'x', 'bao_cao' => 'x',
            'khach_hang' => 'x', 'nha_cung_cap' => 'x', 'mat_hang' => 'xtsu',
            'don_hang_khach' => 'x', 'phieu_xuat_kho' => 'xtsgu', 'tra_lai_hang_khach' => 'x',
            'don_dat_ncc' => 'x', 'hoa_don_nhan_hang' => 'xtg', 'tra_lai_hang_ncc' => 'x',
            'phieu_kho' => 'xtsgu', 'kho' => 'xtsu', 'cong_viec' => 'xtsu', 'san_xuat' => 'xtsgu',
        ],
    ],
    'ke_toan' => [
        'ten' => 'Kế toán', 'mo_ta' => 'Ghi sổ, thu chi, công nợ, hóa đơn, đóng tháng', 'pham_vi' => 'tat_ca', 'la_quan_tri' => 0,
        'quyen' => [
            'bang_dieu_khien' => 'x', 'bao_cao' => 'xu', 'bao_cao_gia_von' => 'xu',
            'khach_hang' => 'xu', 'nha_cung_cap' => 'xu', 'mat_hang' => 'xu',
            'don_hang_khach' => 'xgu', 'phieu_xuat_kho' => 'xgu', 'tra_lai_hang_khach' => 'xgu',
            'bang_gia_ban' => 'xu', 'hoa_don_gtgt' => 'xtsgu',
            'don_dat_ncc' => 'xgu', 'hoa_don_nhan_hang' => 'xgu', 'tra_lai_hang_ncc' => 'xgu',
            'chi_phi_bo_sung' => 'xgu', 'bang_gia_mua' => 'xu',
            'phieu_kho' => 'xu', 'kho' => 'x', 'phieu_thu_chi' => 'xtsgu', 'tai_khoan_quy' => 'x',
            'dieu_chinh_cong_no' => 'xtsgu', 'ky_khoa_so' => '+dong', 'nhap_excel' => '+dung',
            'nop_thue' => 'xtdu', 'crm' => 'x', 'cong_viec' => 'xtsu', 'san_xuat' => 'xu', 'tien_luong' => 'xtsgu',
        ],
    ],
];

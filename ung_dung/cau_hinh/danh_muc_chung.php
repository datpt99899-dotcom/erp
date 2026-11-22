<?php
/**
 * Khai báo các danh mục "tự thêm, sửa, xóa" trên màn hình Danh mục chung.
 * Thêm một danh mục đơn giản mới chỉ cần thêm khai báo ở đây (và bảng tương ứng trong CSDL),
 * không phải viết thêm Controller hay giao diện.
 *
 * Mỗi danh mục:
 *  ten, nhom, bang
 *  cot[]        : khoa, ten, kieu (van_ban | van_ban_dai | so_nguyen | so_thuc | ngay | chon | tham_chieu | mau | co | mat_khau),
 *                 bat_buoc, do_dai, lua_chon (cho kieu chon), bang_tham_chieu, cot_hien_thi, cho_phep_rong, hien_danh_sach, tro_giup, chi_khi_tao
 *  dang_dung[]  : [bảng, cột, nhãn] nơi danh mục được dùng; đang dùng thì không xóa, chỉ ngừng hoặc gộp
 *  xoa_lien_ket : [bảng, cột] bảng liên kết, xóa danh mục thì gỡ liên kết
 *  tinh_nang[]  : thu_tu, mac_dinh, ngung, he_thong, xoa_mem, cay
 *  quyen_phan_he: phân hệ quyền riêng (mặc định danh_muc_chung.<khóa>)
 */
$ma = ['khoa' => 'ma', 'ten' => 'Mã', 'kieu' => 'van_ban', 'do_dai' => 30, 'tro_giup' => 'Để trống để hệ thống tự sinh mã.'];
$ten = ['khoa' => 'ten', 'ten' => 'Tên', 'kieu' => 'van_ban', 'bat_buoc' => true, 'do_dai' => 150];
$mo_ta = ['khoa' => 'mo_ta', 'ten' => 'Mô tả', 'kieu' => 'van_ban_dai', 'do_dai' => 500, 'hien_danh_sach' => false];
$chuan = ['thu_tu', 'mac_dinh', 'ngung', 'he_thong', 'xoa_mem'];

return [
    // ------------------------------------------------------------------ Khu vực công ty
    'chi_nhanh' => [
        'ten' => 'Chi nhánh', 'nhom' => 'Công ty', 'bang' => 'chi_nhanh', 'quyen_phan_he' => 'chi_nhanh',
        'cot' => [
            $ma, $ten,
            ['khoa' => 'dia_chi', 'ten' => 'Địa chỉ', 'kieu' => 'van_ban', 'do_dai' => 300],
            ['khoa' => 'la_chinh', 'ten' => 'Chi nhánh chính', 'kieu' => 'co', 'tro_giup' => 'Mỗi công ty có đúng một chi nhánh chính.'],
            $mo_ta,
        ],
        'tinh_nang' => ['thu_tu', 'ngung', 'xoa_mem'],
        'gioi_han_goi' => ['so_chi_nhanh_toi_da', 'chi nhánh'],
        'dang_dung' => [
            ['nguoi_dung_chi_nhanh', 'chi_nhanh_id', 'người dùng'], ['kho', 'chi_nhanh_id', 'kho'],
            ['don_hang_khach', 'chi_nhanh_id', 'đơn hàng của khách'], ['don_dat_ncc', 'chi_nhanh_id', 'đơn đặt nhà cung cấp'],
            ['phieu_thu_chi', 'chi_nhanh_id', 'phiếu thu chi'],
        ],
    ],
    'kho' => [
        'ten' => 'Kho', 'nhom' => 'Kho bãi', 'bang' => 'kho', 'quyen_phan_he' => 'kho',
        'cot' => [
            $ma, $ten,
            ['khoa' => 'chi_nhanh_id', 'ten' => 'Chi nhánh', 'kieu' => 'tham_chieu', 'bang_tham_chieu' => 'chi_nhanh', 'bat_buoc' => true],
            ['khoa' => 'dia_chi', 'ten' => 'Địa chỉ', 'kieu' => 'van_ban', 'do_dai' => 300],
            $mo_ta,
        ],
        'tinh_nang' => $chuan,
        'dang_dung' => [['don_hang_khach', 'kho_id', 'đơn hàng của khách'], ['don_dat_ncc', 'kho_id', 'đơn đặt nhà cung cấp'], ['phieu_kho', 'kho_id', 'phiếu nhập, xuất kho'], ['ton_kho', 'kho_id', 'tồn kho'], ['phieu_xuat_kho', 'kho_id', 'phiếu xuất kho'], ['so_kho', 'kho_id', 'sổ kho']],
    ],
    'don_vi_tinh' => [
        'ten' => 'Đơn vị tính', 'nhom' => 'Mặt hàng', 'bang' => 'don_vi_tinh',
        'cot' => [$ma, $ten, $mo_ta], 'tinh_nang' => $chuan,
        'dang_dung' => [['mat_hang', 'don_vi_id', 'mặt hàng'], ['don_hang_khach_dong', 'don_vi_id', 'dòng đơn hàng'], ['don_dat_ncc_dong', 'don_vi_id', 'dòng đơn đặt hàng']],
    ],
    'nhom_mat_hang' => [
        'ten' => 'Nhóm mặt hàng', 'nhom' => 'Mặt hàng', 'bang' => 'nhom_mat_hang',
        'cot' => [
            $ma, $ten,
            ['khoa' => 'nhom_cha_id', 'ten' => 'Thuộc nhóm', 'kieu' => 'tham_chieu', 'bang_tham_chieu' => 'nhom_mat_hang', 'cho_phep_rong' => 'Nhóm gốc'],
            $mo_ta,
        ],
        'tinh_nang' => array_merge($chuan, ['cay']), 'cot_cha' => 'nhom_cha_id',
        'dang_dung' => [['mat_hang', 'nhom_id', 'mặt hàng']],
    ],
    'thue_suat' => [
        'ten' => 'Thuế suất', 'nhom' => 'Tiền và thuế', 'bang' => 'thue_suat',
        'cot' => [
            $ma, $ten,
            ['khoa' => 'ty_le', 'ten' => 'Tỷ lệ (%)', 'kieu' => 'so_thuc', 'bat_buoc' => true, 'nho_nhat' => 0, 'lon_nhat' => 100],
            ['khoa' => 'chiu_thue', 'ten' => 'Chịu thuế', 'kieu' => 'co', 'tro_giup' => 'Bỏ chọn nếu là hàng hóa không chịu thuế.'],
            $mo_ta,
        ],
        'tinh_nang' => $chuan,
        'dang_dung' => [['mat_hang', 'thue_suat_id', 'mặt hàng']],
    ],
    'dieu_khoan_thanh_toan' => [
        'ten' => 'Điều khoản thanh toán', 'nhom' => 'Tiền và thuế', 'bang' => 'dieu_khoan_thanh_toan',
        'cot' => [
            $ma, $ten,
            ['khoa' => 'so_ngay', 'ten' => 'Số ngày', 'kieu' => 'so_nguyen', 'bat_buoc' => true, 'nho_nhat' => 0, 'lon_nhat' => 365],
            $mo_ta,
        ],
        'tinh_nang' => $chuan,
        'dang_dung' => [['doi_tac', 'dieu_khoan_id', 'đối tác'], ['don_hang_khach', 'dieu_khoan_id', 'đơn hàng của khách'], ['don_dat_ncc', 'dieu_khoan_id', 'đơn đặt nhà cung cấp']],
    ],
    'tien_te' => [
        'ten' => 'Tiền tệ', 'nhom' => 'Tiền và thuế', 'bang' => 'tien_te',
        'cot' => [$ma, $ten, ['khoa' => 'ky_hieu', 'ten' => 'Ký hiệu', 'kieu' => 'van_ban', 'do_dai' => 10], $mo_ta],
        'tinh_nang' => $chuan,
        'dang_dung' => [['don_hang_khach', 'tien_te_id', 'đơn hàng của khách'], ['don_dat_ncc', 'tien_te_id', 'đơn đặt nhà cung cấp'], ['ty_gia', 'tien_te_id', 'tỷ giá']],
    ],
    'ngan_hang' => [
        'ten' => 'Ngân hàng', 'nhom' => 'Tiền và thuế', 'bang' => 'ngan_hang',
        'cot' => [$ma, $ten, ['khoa' => 'ten_viet_tat', 'ten' => 'Tên viết tắt', 'kieu' => 'van_ban', 'do_dai' => 30], $mo_ta],
        'tinh_nang' => $chuan,
        'dang_dung' => [['tai_khoan_quy', 'ngan_hang_id', 'tài khoản quỹ'], ['nhan_vien', 'ngan_hang_id', 'nhân viên']],
    ],
    'tai_khoan_quy' => [
        'ten' => 'Tài khoản quỹ', 'nhom' => 'Tiền và thuế', 'bang' => 'tai_khoan_quy', 'quyen_phan_he' => 'tai_khoan_quy',
        'cot' => [
            $ma, $ten,
            ['khoa' => 'loai', 'ten' => 'Loại', 'kieu' => 'chon', 'bat_buoc' => true, 'lua_chon' => ['tien_mat' => 'Tiền mặt', 'ngan_hang' => 'Ngân hàng']],
            ['khoa' => 'ngan_hang_id', 'ten' => 'Ngân hàng', 'kieu' => 'tham_chieu', 'bang_tham_chieu' => 'ngan_hang', 'cho_phep_rong' => true],
            ['khoa' => 'so_tai_khoan', 'ten' => 'Số tài khoản', 'kieu' => 'van_ban', 'do_dai' => 50],
            ['khoa' => 'so_du_dau', 'ten' => 'Số dư đầu kỳ', 'kieu' => 'so_thuc', 'nho_nhat' => 0, 'lon_nhat' => 999999999999, 'tro_giup' => 'Số tiền có sẵn khi bắt đầu dùng hệ thống.'],
            $mo_ta,
        ],
        'tinh_nang' => $chuan,
        'dang_dung' => [['phieu_thu_chi', 'tai_khoan_id', 'phiếu thu chi']],
    ],
    'ly_do_thu_chi' => [
        'ten' => 'Lý do thu chi', 'nhom' => 'Tiền và thuế', 'bang' => 'ly_do_thu_chi',
        'cot' => [
            $ma, $ten,
            ['khoa' => 'loai', 'ten' => 'Loại', 'kieu' => 'chon', 'bat_buoc' => true, 'lua_chon' => ['thu' => 'Thu', 'chi' => 'Chi']],
            ['khoa' => 'nhom', 'ten' => 'Nhóm nghiệp vụ', 'kieu' => 'chon', 'bat_buoc' => true,
                'lua_chon' => ['thu_tien_hang' => 'Thu tiền hàng', 'tra_tien_hang' => 'Trả tiền hàng', 'nop_thue' => 'Nộp thuế', 'tra_luong' => 'Trả lương', 'khac' => 'Khác'],
                'tro_giup' => 'Nhóm quyết định cách ghi sổ (ví dụ thu tiền hàng thì giảm công nợ phải thu).'],
            $mo_ta,
        ],
        'tinh_nang' => $chuan,
        'dang_dung' => [['phieu_thu_chi', 'ly_do_id', 'phiếu thu chi']],
    ],
    'ly_do_tra_hang' => [
        'ten' => 'Lý do trả hàng', 'nhom' => 'Kho bãi', 'bang' => 'ly_do_tra_hang',
        'cot' => [$ma, $ten, $mo_ta], 'tinh_nang' => $chuan,
        'dang_dung' => [['tra_lai_hang_khach', 'ly_do_id', 'phiếu trả hàng của khách'], ['tra_lai_hang_ncc', 'ly_do_id', 'phiếu trả hàng cho nhà cung cấp']],
    ],
    'ly_do_kho' => [
        'ten' => 'Lý do nhập xuất kho khác', 'nhom' => 'Kho bãi', 'bang' => 'ly_do_kho',
        'cot' => [
            $ma, $ten,
            ['khoa' => 'loai', 'ten' => 'Loại', 'kieu' => 'chon', 'bat_buoc' => true, 'lua_chon' => ['nhap' => 'Nhập kho', 'xuat' => 'Xuất kho']],
            $mo_ta,
        ],
        'tinh_nang' => $chuan,
        'dang_dung' => [['phieu_kho_khac', 'ly_do_id', 'phiếu kho']],
    ],
    'nhom_doi_tac' => [
        'ten' => 'Nhóm khách hàng, nhà cung cấp', 'nhom' => 'Đối tác', 'bang' => 'nhom_doi_tac',
        'cot' => [
            $ma, $ten,
            ['khoa' => 'nhom_cha_id', 'ten' => 'Thuộc nhóm', 'kieu' => 'tham_chieu', 'bang_tham_chieu' => 'nhom_doi_tac', 'cho_phep_rong' => 'Nhóm gốc'],
            $mo_ta,
        ],
        'tinh_nang' => array_merge($chuan, ['cay']), 'cot_cha' => 'nhom_cha_id',
        'dang_dung' => [['doi_tac', 'nhom_id', 'đối tác'], ['bang_gia', 'nhom_doi_tac_id', 'bảng giá']],
    ],
    'phan_khuc' => [
        'ten' => 'Phân khúc', 'nhom' => 'Đối tác', 'bang' => 'phan_khuc',
        'cot' => [$ma, $ten, $mo_ta], 'tinh_nang' => $chuan,
        'dang_dung' => [['doi_tac', 'phan_khuc_id', 'đối tác']],
    ],
    'nguon_khach_hang' => [
        'ten' => 'Nguồn khách hàng', 'nhom' => 'Đối tác', 'bang' => 'nguon_khach_hang',
        'cot' => [$ma, $ten, $mo_ta], 'tinh_nang' => $chuan,
        'dang_dung' => [['doi_tac', 'nguon_id', 'đối tác']],
    ],
    'nhan_danh_dau' => [
        'ten' => 'Nhãn đánh dấu', 'nhom' => 'Đối tác', 'bang' => 'nhan_danh_dau',
        'cot' => [$ma, $ten, ['khoa' => 'mau', 'ten' => 'Màu', 'kieu' => 'mau'], $mo_ta],
        'tinh_nang' => ['thu_tu', 'ngung', 'xoa_mem'],
        'xoa_lien_ket' => [['doi_tac_nhan', 'nhan_id']],
    ],
    'loai_su_kien' => [
        'ten' => 'Loại sự kiện CRM', 'nhom' => 'CRM', 'bang' => 'loai_su_kien',
        'cot' => [$ma, $ten, $mo_ta], 'tinh_nang' => $chuan,
        'dang_dung' => [['su_kien', 'loai_id', 'sự kiện']],
    ],
    'giai_doan_co_hoi' => [
        'ten' => 'Giai đoạn cơ hội bán hàng', 'nhom' => 'CRM', 'bang' => 'giai_doan_co_hoi',
        'cot' => [
            $ma, $ten,
            ['khoa' => 'xac_suat', 'ten' => 'Xác suất chốt (%)', 'kieu' => 'so_nguyen', 'bat_buoc' => true, 'nho_nhat' => 0, 'lon_nhat' => 100],
            ['khoa' => 'ket_qua', 'ten' => 'Kết quả', 'kieu' => 'chon', 'bat_buoc' => true,
                'lua_chon' => ['dang_xu_ly' => 'Đang xử lý', 'thang' => 'Thắng', 'thua' => 'Thua']],
            $mo_ta,
        ],
        'tinh_nang' => $chuan,
        'dang_dung' => [['co_hoi_ban_hang', 'giai_doan_id', 'cơ hội bán hàng']],
    ],

    // ------------------------------------------------------------------ Khu vực quản trị hệ thống
    'goi_dich_vu' => [
        'pham_vi' => 'he_thong', 'ten' => 'Gói dịch vụ', 'nhom' => 'Hệ thống', 'bang' => 'goi_dich_vu',
        'nhan_hoat_dong' => 'Đang bán',
        'cot' => [
            ['khoa' => 'ma', 'ten' => 'Mã gói', 'kieu' => 'van_ban', 'bat_buoc' => true, 'do_dai' => 30],
            ['khoa' => 'ten', 'ten' => 'Tên gói', 'kieu' => 'van_ban', 'bat_buoc' => true, 'do_dai' => 100],
            ['khoa' => 'so_nguoi_dung_toi_da', 'ten' => 'Số người dùng tối đa', 'kieu' => 'so_nguyen', 'cho_phep_rong' => 'Không giới hạn', 'nho_nhat' => 1],
            ['khoa' => 'so_chi_nhanh_toi_da', 'ten' => 'Số chi nhánh tối đa', 'kieu' => 'so_nguyen', 'cho_phep_rong' => 'Không giới hạn', 'nho_nhat' => 1],
            ['khoa' => 'dung_luong_tep_mb', 'ten' => 'Dung lượng tệp (MB)', 'kieu' => 'so_nguyen', 'cho_phep_rong' => 'Không giới hạn', 'nho_nhat' => 1],
            ['khoa' => 'so_ngay_dung', 'ten' => 'Số ngày dùng', 'kieu' => 'so_nguyen', 'cho_phep_rong' => 'Không hết hạn', 'nho_nhat' => 1,
                'tro_giup' => 'Dùng để tính ngày hết hạn khi tạo công ty hoặc gia hạn.'],
            ['khoa' => 'gia', 'ten' => 'Giá (₫)', 'kieu' => 'so_thuc', 'nho_nhat' => 0],
            ['khoa' => 'mo_ta', 'ten' => 'Mô tả', 'kieu' => 'van_ban_dai', 'do_dai' => 500, 'hien_danh_sach' => false],
        ],
        'tinh_nang' => ['thu_tu', 'ngung', 'xoa_mem'],
        'dang_dung' => [['cong_ty', 'goi_id', 'công ty']],
        'cot_giai_phong' => ['ma'],
    ],
    'quan_tri_vien_he_thong' => [
        'pham_vi' => 'he_thong', 'ten' => 'Quản trị viên hệ thống', 'nhom' => 'Hệ thống', 'bang' => 'quan_tri_vien_he_thong',
        'cot_ten' => 'ho_ten', 'nhan_hoat_dong' => 'Đang hoạt động',
        'cot' => [
            ['khoa' => 'ten_dang_nhap', 'ten' => 'Tên đăng nhập', 'kieu' => 'van_ban', 'bat_buoc' => true, 'do_dai' => 50, 'chi_khi_tao' => true],
            ['khoa' => 'ho_ten', 'ten' => 'Họ tên', 'kieu' => 'van_ban', 'bat_buoc' => true, 'do_dai' => 150],
            ['khoa' => 'email', 'ten' => 'Email', 'kieu' => 'email', 'do_dai' => 150],
            ['khoa' => 'mat_khau', 'ten' => 'Mật khẩu', 'kieu' => 'mat_khau', 'cot_that' => 'mat_khau_bam', 'hien_danh_sach' => false,
                'tro_giup' => 'Khi sửa, để trống nếu không đổi mật khẩu.'],
        ],
        'tinh_nang' => ['ngung', 'xoa_mem'],
        'cot_giai_phong' => ['ten_dang_nhap'],
    ],
    'thong_bao_he_thong' => [
        'pham_vi' => 'he_thong', 'ten' => 'Thông báo hệ thống', 'nhom' => 'Hệ thống', 'bang' => 'thong_bao_he_thong',
        'cot_ten' => 'tieu_de', 'nhan_hoat_dong' => 'Đang hiện',
        'cot' => [
            ['khoa' => 'tieu_de', 'ten' => 'Tiêu đề', 'kieu' => 'van_ban', 'bat_buoc' => true, 'do_dai' => 200],
            ['khoa' => 'noi_dung', 'ten' => 'Nội dung', 'kieu' => 'van_ban_dai', 'do_dai' => 1000, 'hien_danh_sach' => false],
            ['khoa' => 'tu_ngay', 'ten' => 'Từ ngày', 'kieu' => 'ngay', 'bat_buoc' => true],
            ['khoa' => 'den_ngay', 'ten' => 'Đến ngày', 'kieu' => 'ngay', 'bat_buoc' => true],
            ['khoa' => 'cong_ty_id', 'ten' => 'Gửi tới', 'kieu' => 'tham_chieu', 'bang_tham_chieu' => 'cong_ty', 'cot_hien_thi' => 'ten',
                'cho_phep_rong' => 'Tất cả công ty', 'toan_he_thong' => true],
        ],
        'tinh_nang' => ['ngung', 'xoa_mem'],
    ],
];

<?php
// Cấu hình chung của ứng dụng. Sửa tại đây để đổi tên hệ thống.
// Các giá trị có cùng khóa trong bảng cai_dat_he_thong (quản trị hệ thống chỉnh trên giao diện) sẽ được ưu tiên.
return [
    'ten_he_thong'             => 'Lộc Việt ERP',
    'phien_ban'                => '0.1.0 (giai đoạn 1-4)',
    'mui_gio'                  => 'Asia/Ho_Chi_Minh',
    // Bật khi cần xem lỗi chi tiết lúc phát triển. KHÔNG bật khi chạy thật.
    'che_do_debug'             => false,

    // Đăng nhập và mật khẩu
    'thoi_gian_het_phien_phut' => 120,
    'so_lan_sai_toi_da'        => 5,
    'thoi_gian_khoa_phut'      => 15,
    // Số lần đăng nhập sai tối đa từ một địa chỉ IP trong khoảng thoi_gian_khoa_phut (0 = tắt)
    'so_lan_sai_toi_da_theo_ip' => 20,
    'mat_khau_toi_thieu'       => 8,

    // HTTPS. Khi chạy thật qua Internet: đặt bat_buoc_https = true (trong ung_dung.local.php) để mọi yêu cầu HTTP bị chuyển sang HTTPS (mã 301),
    // cookie phiên luôn có cờ Secure và HSTS được bật. Đặt tin_cay_x_forwarded_proto = false nếu KHÔNG đứng sau reverse proxy / bộ cân bằng tải.
    'bat_buoc_https'           => getenv('ERP_BAT_BUOC_HTTPS') === '1',
    'cong_https'               => 443,
    'tin_cay_x_forwarded_proto' => true,

    // Giao diện
    'so_dong_moi_trang'        => 50,

    // Công ty tự đăng ký
    'cho_phep_tu_dang_ky'      => 1,
    'so_ngay_dung_thu'         => 30,
    'dang_ky_toi_da_moi_gio'   => 3,
];

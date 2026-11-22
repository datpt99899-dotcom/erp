<?php
// Thông tin kết nối MySQL. Mặc định là cấu hình XAMPP (root, không mật khẩu).
// Trình cài đặt (/cai-dat) ghi lại tệp co_so_du_lieu.local.php nếu bạn nhập thông tin khác.
$mac_dinh = [
    'may_chu'    => getenv('ERP_DB_HOST') ?: '127.0.0.1',
    'cong'       => (int) (getenv('ERP_DB_PORT') ?: 3306),
    'ten_csdl'   => getenv('ERP_DB_NAME') ?: 'erp_db',
    'nguoi_dung' => getenv('ERP_DB_USER') ?: 'root',
    'mat_khau'   => getenv('ERP_DB_PASS') ?: '',
];
$rieng = __DIR__ . '/co_so_du_lieu.local.php';
return is_file($rieng) ? array_merge($mac_dinh, (array) require $rieng) : $mac_dinh;

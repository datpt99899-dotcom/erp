<?php
declare(strict_types=1);

// Khởi động ứng dụng: nạp lớp, hàm hỗ trợ, phiên làm việc, định tuyến.
if (!defined('GOC')) {
    define('GOC', dirname(__DIR__, 2));
}
mb_internal_encoding('UTF-8');

spl_autoload_register(static function (string $lop): void {
    foreach (['loi', 'dieu_khien', 'mo_hinh', 'dich_vu'] as $thu_muc) {
        $tep = GOC . "/ung_dung/$thu_muc/$lop.php";
        if (is_file($tep)) {
            require $tep;
            return;
        }
    }
});

require GOC . '/ung_dung/loi/ham_chung.php';
require GOC . '/ung_dung/loi/ham_giao_dien.php';
date_default_timezone_set((string) cau_hinh('mui_gio', 'Asia/Ho_Chi_Minh'));

// Tìm thư mục gốc của địa chỉ web: '' (chạy ở tên miền gốc), '/erp' hoặc '/erp/public' (XAMPP).
$duong_yeu_cau = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
$thu_muc_script = rtrim(str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'))), '/');
if ($thu_muc_script === '' || $duong_yeu_cau === $thu_muc_script || str_starts_with($duong_yeu_cau, $thu_muc_script . '/')) {
    $GLOBALS['DUONG_DAN_GOC'] = $thu_muc_script;
} else {
    $GLOBALS['DUONG_DAN_GOC'] = rtrim(dirname($thu_muc_script), '/');
}
$duong_dan = substr($duong_yeu_cau, strlen($GLOBALS['DUONG_DAN_GOC'])) ?: '/';
$duong_dan = '/' . trim(rawurldecode($duong_dan), '/');
if ($duong_dan === '/index.php') {
    $duong_dan = '/';
}

set_error_handler(static function (int $ma, string $noi_dung, string $tep, int $dong): bool {
    if (!(error_reporting() & $ma)) {
        return false;
    }
    throw new \ErrorException($noi_dung, 0, $ma, $tep, $dong);
});

set_exception_handler(static function (\Throwable $loi): void {
    try {
        if (!is_dir(GOC . '/luu_tru/nhat_ky')) {
            @mkdir(GOC . '/luu_tru/nhat_ky', 0775, true);
        }
        Loi::ghi_nhat_ky($loi);
    } catch (\Throwable) {
    }
    if (!headers_sent()) {
        http_response_code(500);
    }
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    $chi_tiet = cau_hinh('che_do_debug') ? $loi->getMessage() . ' (' . basename($loi->getFile()) . ':' . $loi->getLine() . ')' : null;
    try {
        Loi::hien(500, $chi_tiet);
    } catch (\Throwable) {
        echo 'Hệ thống gặp sự cố.';
    }
});

// Bắt buộc HTTPS: chuyển mọi yêu cầu HTTP sang HTTPS (chỉ chấp nhận tên miền hợp lệ trong Host, tránh chuyển hướng tới nơi khác).
if (PHP_SAPI !== 'cli' && cau_hinh('bat_buoc_https', false) && !la_https()) {
    $may = preg_replace('/:\d+$/', '', (string) ($_SERVER['HTTP_HOST'] ?? ''));
    if (!preg_match('/^[A-Za-z0-9]([A-Za-z0-9.-]*[A-Za-z0-9])?$/', (string) $may)) {
        http_response_code(400);
        exit('Yêu cầu không hợp lệ.');
    }
    $cong = (int) cau_hinh('cong_https', 443);
    http_response_code(301);
    header('Location: https://' . $may . ($cong !== 443 ? ':' . $cong : '') . (string) ($_SERVER['REQUEST_URI'] ?? '/'));
    exit;
}

// Tiêu đề bảo mật HTTP. Script nội tuyến duy nhất được phép chạy nhờ mã dùng một lần (nonce).
$GLOBALS['CSP_NONCE'] = rtrim(strtr(base64_encode(random_bytes(16)), '+/', '-_'), '=');
if (!headers_sent()) {
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
    header("Content-Security-Policy: default-src 'self'; script-src 'self' 'nonce-" . $GLOBALS['CSP_NONCE'] . "'; "
        . "style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self' data:; connect-src 'self'; "
        . "frame-ancestors 'self'; base-uri 'self'; form-action 'self'; object-src 'none'");
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=(), interest-cohort=()');
    header('Cross-Origin-Opener-Policy: same-origin');
    header('Cross-Origin-Resource-Policy: same-origin');
    if (la_https()) {
        header('Strict-Transport-Security: max-age=31536000' . (cau_hinh('bat_buoc_https', false) ? '; includeSubDomains' : ''));
    }
}

XacThuc::khoi_dong_phien();

// Chỉ các trường biểu mẫu đã biết mới được gửi dạng mảng; trường khác gửi mảng sẽ bị bỏ (tránh lỗi do dữ liệu cố ý sai dạng).
(static function (): void {
    $mang_hop_le = ['chi_nhanh', 'dat_lai', 'do_dai', 'dong', 'lh', 'nhan', 'nv', 'quyen', 'sl', 'tien_to'];
    foreach (['_POST', '_GET'] as $ten) {
        foreach ($GLOBALS[$ten] as $khoa => $gia_tri) {
            if (is_array($gia_tri) && !in_array((string) $khoa, $mang_hop_le, true)) {
                unset($GLOBALS[$ten][$khoa]);
            } elseif (is_array($gia_tri) && in_array((string) $khoa, ['dong', 'nv', 'sl'], true)) {
                $GLOBALS[$ten][$khoa] = array_filter($gia_tri, static fn($d): bool => is_array($d) || $khoa === 'sl' || $khoa === 'nv');
                if ($khoa === 'dong') {
                    // Mỗi dòng chỉ chứa giá trị đơn; trường con dạng mảng bị bỏ.
                    $GLOBALS[$ten][$khoa] = array_map(static fn(array $d): array => array_filter($d, static fn($x): bool => !is_array($x)), $GLOBALS[$ten][$khoa]);
                }
            } elseif (!is_array($gia_tri) && in_array((string) $khoa, ['chi_nhanh', 'dong', 'lh', 'nhan', 'nv', 'quyen', 'sl'], true)) {
                $GLOBALS[$ten][$khoa] = [];
            }
        }
    }
})();

// Chưa cài đặt thì chuyển sang trình cài đặt.
if (!is_file(GOC . '/luu_tru/da_cai_dat.lock') && !str_starts_with($duong_dan, '/cai-dat')) {
    header('Location: ' . url('/cai-dat'));
    exit;
}

// Sao lưu tự động: khi đã đến hạn, chạy sau khi đã trả trang cho người dùng (không làm chậm trang).
if (PHP_SAPI !== 'cli' && is_file(GOC . '/luu_tru/da_cai_dat.lock') && !str_starts_with($duong_dan, '/cai-dat')) {
    register_shutdown_function(static function (): void {
        try {
            $dau = GOC . '/luu_tru/sao_luu/.lan_cuoi';
            if (is_file($dau) && filemtime($dau) > time() - 300) {
                return;
            }
            if (function_exists('fastcgi_finish_request')) {
                fastcgi_finish_request();
            } else {
                @flush();
            }
            ignore_user_abort(true);
            set_time_limit(0);
            SaoLuu::tu_dong();
        } catch (\Throwable $e) {
            try {
                Loi::ghi_nhat_ky($e);
            } catch (\Throwable) {
            }
        }
    });
}

$router = new Router();
(require GOC . '/ung_dung/cau_hinh/tuyen.php')($router);
$router->chay($_SERVER['REQUEST_METHOD'] ?? 'GET', $duong_dan);

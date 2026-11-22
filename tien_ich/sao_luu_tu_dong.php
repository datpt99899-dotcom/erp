<?php
declare(strict_types=1);

// Chạy từ dòng lệnh (hoặc Task Scheduler / cron) để sao lưu ngay: php tien_ich/sao_luu_tu_dong.php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
define('GOC', dirname(__DIR__));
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
date_default_timezone_set((string) cau_hinh('mui_gio', 'Asia/Ho_Chi_Minh'));
try {
    // Tham số "ep": sao lưu ngay dù chưa đến hạn.
    $ten = SaoLuu::tu_dong(in_array('ep', $argv, true) || ($argv[1] ?? '') === '');
    echo $ten === null ? "Chua den han hoac dang co tien trinh khac.\n" : "Da sao luu: $ten\n";
    SaoLuu::don_dep(SaoLuu::cai_dat_tu_dong()[2]);
} catch (Throwable $e) {
    fwrite(STDERR, 'Loi: ' . $e->getMessage() . "\n");
    exit(1);
}

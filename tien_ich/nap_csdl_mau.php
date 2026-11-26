<?php
declare(strict_types=1);

/**
 * Nạp BỘ DỮ LIỆU MẪU 5 THÁNG có sẵn (co_so_du_lieu/du_lieu_mau_5_thang.sql) vào CSDL đang dùng.
 * Đọc kết nối từ ung_dung/cau_hinh. CHÚ Ý: mọi bảng trong CSDL đó sẽ bị xóa và thay bằng dữ liệu mẫu.
 *
 * Cách chạy:   php tien_ich/nap_csdl_mau.php
 * Sau đó đăng nhập: mã công ty demo, tài khoản admin, mật khẩu Demo@12345.
 */
if (PHP_SAPI !== 'cli') {
    exit("Chạy bằng dòng lệnh: php tien_ich/nap_csdl_mau.php\n");
}
define('GOC', dirname(__DIR__));
$ch = (array) require GOC . '/ung_dung/cau_hinh/co_so_du_lieu.php';
$tep = GOC . '/co_so_du_lieu/du_lieu_mau_5_thang.sql';
if (!is_file($tep)) {
    exit("Không thấy tệp $tep\n");
}
try {
    $pdo = new PDO(
        'mysql:host=' . $ch['may_chu'] . ';port=' . (int) $ch['cong'] . ';dbname=' . $ch['ten_csdl'] . ';charset=utf8mb4',
        (string) $ch['nguoi_dung'],
        (string) $ch['mat_khau'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => true]
    );
} catch (Throwable $e) {
    exit("Không kết nối được CSDL {$ch['ten_csdl']} ({$ch['may_chu']}:{$ch['cong']}): " . $e->getMessage() . "\nHãy bật MySQL rồi chạy lại.\n");
}
$pdo->exec('SET NAMES utf8mb4');
echo "CSDL: {$ch['ten_csdl']} ({$ch['may_chu']}:{$ch['cong']})\nĐang nạp dữ liệu mẫu, vui lòng chờ...\n";

$t0 = microtime(true);
$f = fopen($tep, 'rb');
$cau = '';
$so = 0;
while (($dong = fgets($f)) !== false) {
    if ($cau === '' && (trim($dong) === '' || str_starts_with($dong, '--'))) {
        continue;
    }
    $cau .= $dong;
    if (str_ends_with(rtrim($dong, "\r\n"), ';')) {
        try {
            $pdo->exec($cau);
        } catch (Throwable $e) {
            fclose($f);
            exit("\nLỖI ở câu lệnh thứ " . ($so + 1) . ": " . $e->getMessage() . "\n(" . mb_substr($cau, 0, 120) . "...)\n");
        }
        $so++;
        if ($so % 200 === 0) {
            echo '.';
        }
        $cau = '';
    }
}
fclose($f);
$lock = GOC . '/luu_tru/da_cai_dat.lock';
if (!is_file($lock)) {
    @file_put_contents($lock, date('c'));
}
$kh = (int) $pdo->query('SELECT COUNT(*) FROM don_hang_khach')->fetchColumn();
printf("\nHoàn tất sau %.0f giây: %d câu lệnh, %d đơn hàng bán.\n", microtime(true) - $t0, $so, $kh);
echo "Đăng nhập: mã công ty demo, tài khoản admin, mật khẩu Demo@12345\n";

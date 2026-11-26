<?php
declare(strict_types=1);

/**
 * Nâng cấp CSDL: chạy lần lượt mọi tệp co_so_du_lieu/nang_cap/*.sql lên CSDL đang dùng
 * (đọc kết nối từ ung_dung/cau_hinh). Các tệp được viết để chạy lại nhiều lần không hỏng.
 *
 * Cách chạy:   php tien_ich/nang_cap_csdl.php
 */
if (PHP_SAPI !== 'cli') {
    exit("Chạy bằng dòng lệnh: php tien_ich/nang_cap_csdl.php\n");
}
define('GOC', dirname(__DIR__));
$ch = (array) require GOC . '/ung_dung/cau_hinh/co_so_du_lieu.php';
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
$pdo->exec("SET NAMES utf8mb4");
echo "CSDL: {$ch['ten_csdl']} ({$ch['may_chu']}:{$ch['cong']})\n";
$tep = glob(GOC . '/co_so_du_lieu/nang_cap/*.sql') ?: [];
sort($tep);
$loi = 0;
foreach ($tep as $t) {
    $ten = basename($t);
    try {
        $pdo->exec((string) file_get_contents($t));
        // xả kết quả còn lại của chuỗi nhiều câu lệnh
        echo "  OK   $ten\n";
    } catch (Throwable $e) {
        $loi++;
        echo "  LỖI  $ten: " . $e->getMessage() . "\n";
    }
}
echo $loi === 0 ? "Hoàn tất: đã nâng cấp xong " . count($tep) . " tệp.\n" : "Có $loi tệp lỗi. Hãy chụp màn hình gửi người hỗ trợ.\n";
exit($loi === 0 ? 0 : 1);

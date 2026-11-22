<?php
declare(strict_types=1);

/**
 * NẠP DỮ LIỆU MẪU 5 THÁNG (07/2026 → 11/2026) cho công ty mẫu.
 *
 * Script đăng nhập vào chính hệ thống rồi nhập liệu qua các biểu mẫu như người dùng thật,
 * nên mọi ràng buộc (khóa sổ, tồn kho, công nợ, sổ cái...) đều được áp dụng và số liệu khớp nhau.
 *
 * Cách chạy (hệ thống phải đang chạy, vừa cài xong với "tạo công ty mẫu"):
 *   php tien_ich/nap_du_lieu_mau.php http://localhost:8080/erp demo admin "Demo@12345"
 *
 * Chạy lại lần 2 sẽ bị từ chối (đã có dữ liệu) để tránh nhân đôi.
 */

if (PHP_SAPI !== 'cli') {
    exit("Chạy bằng dòng lệnh: php tien_ich/nap_du_lieu_mau.php <địa_chỉ_gốc> <mã_công_ty> <tên_đăng_nhập> <mật_khẩu>\n");
}
if ($argc < 5) {
    exit("Cách dùng: php tien_ich/nap_du_lieu_mau.php http://localhost:8080/erp demo admin \"Demo@12345\"\n");
}
require __DIR__ . '/nap_mau/may_khach.php';
require __DIR__ . '/nap_mau/du_lieu.php';

date_default_timezone_set('Asia/Ho_Chi_Minh');
mt_srand(20260721);
$u = new MayKhach(rtrim($argv[1], '/'));
$u->dang_nhap($argv[2], $argv[3], $argv[4]);
echo "Đã đăng nhập.\n";
$t0 = microtime(true);
$ctx = new stdClass();
foreach (['01_danh_muc', '02_doi_tac_mat_hang', '03_nhan_su', '04_giao_dich', '05_cuoi_ky'] as $buoc) {
    echo "== $buoc\n";
    (require __DIR__ . "/nap_mau/$buoc.php")($u, $ctx);
}
printf("Hoàn tất sau %.0f giây. %d thao tác, %d lỗi.\n", microtime(true) - $t0, $u->so_thao_tac, $u->so_loi);

<?php
declare(strict_types=1);

/**
 * Kiểm thử đơn vị cho các phép tính thuần (không cần CSDL, không cần máy chủ web):
 *   php kiem_thu/don_vi/chay.php
 * Trả về mã thoát 1 nếu có kiểm tra trượt. Mỗi tệp *_test.php trong thư mục này trả về mảng [tên => hàm kiểm tra].
 */

define('GOC', dirname(__DIR__, 2));
spl_autoload_register(static function (string $lop): void {
    foreach (['loi', 'mo_hinh', 'dich_vu'] as $thu_muc) {
        $tep = GOC . "/ung_dung/$thu_muc/$lop.php";
        if (is_file($tep)) {
            require $tep;
            return;
        }
    }
});
require GOC . '/ung_dung/loi/ham_chung.php';
require GOC . '/ung_dung/loi/ham_giao_dien.php';

final class KiemThu
{
    public static int $dat = 0;
    public static array $truot = [];
    private static string $bo = '';

    public static function bo(string $ten): void
    {
        self::$bo = $ten;
        echo "## $ten\n";
    }

    public static function bang(mixed $thuc, mixed $mong_doi, string $mo_ta, float $sai_so = 0.0): void
    {
        $ok = is_float($thuc) || is_float($mong_doi) ? abs((float) $thuc - (float) $mong_doi) <= max($sai_so, 1e-9) : $thuc === $mong_doi;
        if ($ok) {
            self::$dat++;
            return;
        }
        $m = self::$bo . ': ' . $mo_ta . ' (được ' . var_export($thuc, true) . ', cần ' . var_export($mong_doi, true) . ')';
        self::$truot[] = $m;
        echo "  ✗ $m\n";
    }

    public static function ngoai_le(callable $f, string $lop, string $mo_ta): void
    {
        try {
            $f();
        } catch (Throwable $e) {
            self::bang($e::class, $lop, $mo_ta);
            return;
        }
        self::bang('không có ngoại lệ', $lop, $mo_ta);
    }
}

foreach (glob(__DIR__ . '/*_test.php') ?: [] as $tep) {
    (require $tep)();
}
echo "\n==== " . KiemThu::$dat . ' đạt, ' . count(KiemThu::$truot) . " trượt ====\n";
exit(KiemThu::$truot ? 1 : 0);

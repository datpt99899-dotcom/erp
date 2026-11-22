<?php
declare(strict_types=1);

/** Hiển thị trang lỗi và ghi nhật ký lỗi kỹ thuật. */
final class Loi
{
    private const TIEU_DE = [
        403 => 'Bạn không có quyền thực hiện thao tác này',
        404 => 'Không tìm thấy trang hoặc dữ liệu',
        405 => 'Phương thức không được hỗ trợ',
        419 => 'Yêu cầu không hợp lệ hoặc phiên đã hết hạn',
        500 => 'Hệ thống gặp sự cố',
    ];

    public static function hien(int $ma, ?string $chi_tiet = null): never
    {
        if (!headers_sent()) {
            http_response_code($ma);
        }
        $tieu_de = self::TIEU_DE[$ma] ?? 'Đã xảy ra lỗi';
        if ($ma === 500 && $chi_tiet === null) {
            $chi_tiet = 'Sự cố đã được ghi lại. Vui lòng thử lại sau hoặc liên hệ quản trị viên.';
        }
        try {
            $khu_vuc = $GLOBALS['KHU_VUC'] ?? 'khach';
            $bo_cuc = $khu_vuc === 'cong_ty' ? 'chinh' : ($khu_vuc === 'he_thong' ? 'he_thong' : 'khach');
            while (ob_get_level() > 0) {
                ob_end_clean();
            }
            View::hien('loi/loi', ['tieu_de' => $tieu_de, 'ma' => $ma, 'chi_tiet' => $chi_tiet], $bo_cuc);
        } catch (\Throwable) {
            echo '<!doctype html><meta charset="utf-8"><title>Lỗi ' . $ma . '</title><body style="font-family:sans-serif;padding:40px">'
                . '<h2>' . e($tieu_de) . '</h2><p>' . e((string) $chi_tiet) . '</p></body>';
        }
        exit;
    }

    public static function ghi_nhat_ky(\Throwable $loi): void
    {
        $tep = GOC . '/luu_tru/nhat_ky/loi-' . date('Y-m-d') . '.log';
        $dong = sprintf(
            "[%s] %s: %s tại %s:%d\n%s\n\n",
            date('H:i:s'),
            get_class($loi),
            $loi->getMessage(),
            $loi->getFile(),
            $loi->getLine(),
            $loi->getTraceAsString()
        );
        @file_put_contents($tep, $dong, FILE_APPEND | LOCK_EX);
    }
}

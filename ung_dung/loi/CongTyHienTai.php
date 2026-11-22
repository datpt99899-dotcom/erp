<?php
declare(strict_types=1);

/**
 * Công ty đang làm việc. Giá trị luôn lấy từ phiên đăng nhập, KHÔNG BAO GIỜ từ biểu mẫu hay đường dẫn,
 * nên người dùng không thể tự đổi sang công ty khác.
 */
final class CongTyHienTai
{
    private static ?int $ep = null;

    public static function id(): ?int
    {
        if (self::$ep !== null) {
            return self::$ep;
        }
        $nd = XacThuc::nguoi_dung();
        return $nd ? (int) $nd['cong_ty_id'] : null;
    }

    public static function bat_buoc(): int
    {
        $id = self::id();
        if ($id === null) {
            throw new \RuntimeException('Không xác định được công ty đang làm việc.');
        }
        return $id;
    }

    /** Chỉ dùng trong tập lệnh hệ thống (khởi tạo công ty, nạp dữ liệu mẫu). */
    public static function ep(?int $id): void
    {
        self::$ep = $id;
    }
}

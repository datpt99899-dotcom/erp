<?php
declare(strict_types=1);

/** Thông báo nổi hiển thị một lần sau khi chuyển trang (thành công, lỗi, cảnh báo). */
final class Flash
{
    public static function them(string $loai, string $noi_dung): void
    {
        $_SESSION['_flash'][] = ['loai' => $loai, 'nd' => $noi_dung];
    }

    public static function thanh_cong(string $nd): void { self::them('thanh_cong', $nd); }
    public static function loi(string $nd): void { self::them('loi', $nd); }
    public static function canh_bao(string $nd): void { self::them('canh_bao', $nd); }

    /** @return array<int,array{loai:string,nd:string}> */
    public static function lay_het(): array
    {
        $ds = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
        return $ds;
    }
}

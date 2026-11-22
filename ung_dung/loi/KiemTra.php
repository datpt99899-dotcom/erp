<?php
declare(strict_types=1);

/** Các hàm kiểm tra dữ liệu nhập. Hàm trả về chuỗi là thông báo lỗi, null là hợp lệ. */
final class KiemTra
{
    public static function email(string $gia_tri): bool
    {
        return (bool) filter_var($gia_tri, FILTER_VALIDATE_EMAIL);
    }

    public static function ma_cong_ty(string $gia_tri): bool
    {
        return (bool) preg_match('/^[a-z0-9_]{3,20}$/', $gia_tri);
    }

    public static function ten_dang_nhap(string $gia_tri): bool
    {
        return (bool) preg_match('/^[A-Za-z0-9_.@-]{3,50}$/', $gia_tri);
    }

    public static function mat_khau(string $mat_khau): ?string
    {
        $toi_thieu = (int) cau_hinh('mat_khau_toi_thieu', 8);
        if (mb_strlen($mat_khau) < $toi_thieu) {
            return "Mật khẩu phải có ít nhất $toi_thieu ký tự.";
        }
        if (!preg_match('/[A-Za-z]/', $mat_khau) || !preg_match('/\d/', $mat_khau)) {
            return 'Mật khẩu phải gồm cả chữ và số.';
        }
        return null;
    }

    public static function ma_so_thue(string $gia_tri): bool
    {
        return (bool) preg_match('/^\d{10}(-\d{3})?$/', $gia_tri);
    }

    public static function dien_thoai(string $gia_tri): bool
    {
        return (bool) preg_match('/^[0-9+\s().-]{6,20}$/', $gia_tri);
    }

    public static function ngay(string $gia_tri): bool
    {
        $d = \DateTime::createFromFormat('Y-m-d', $gia_tri);
        return $d !== false && $d->format('Y-m-d') === $gia_tri;
    }
}

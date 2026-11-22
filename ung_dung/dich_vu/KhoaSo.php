<?php
declare(strict_types=1);

/** Khóa sổ theo tháng: chứng từ có ngày trong tháng đã đóng thì không ghi sổ, bỏ ghi sổ được nữa. */
final class KhoaSo
{
    public static function da_dong(string $ngay): bool
    {
        if (!KiemTra::ngay($ngay)) {
            return false;
        }
        return (int) CoSoDuLieu::lay_gia_tri(
            'SELECT COUNT(*) FROM ky_khoa_so WHERE cong_ty_id = ? AND nam = ? AND thang = ? AND da_dong = 1',
            [CongTyHienTai::bat_buoc(), (int) substr($ngay, 0, 4), (int) substr($ngay, 5, 2)]
        ) > 0;
    }

    /** @throws KhoLoi nếu tháng của ngày chứng từ đã đóng */
    public static function bat_buoc(string $ngay): void
    {
        if (self::da_dong($ngay)) {
            throw new KhoLoi('Tháng ' . substr($ngay, 5, 2) . '/' . substr($ngay, 0, 4) . ' đã đóng sổ nên không ghi sổ hoặc bỏ ghi sổ chứng từ ngày ' . ngay($ngay) . '. Hãy nhờ người có quyền mở lại tháng.');
        }
    }
}

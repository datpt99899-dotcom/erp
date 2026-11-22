<?php
declare(strict_types=1);

/** Ghi nhật ký thao tác (tạo, sửa, xóa, đăng nhập...), kèm dữ liệu trước và sau. */
final class NhatKy
{
    /**
     * @param int|null $cong_ty_id  null = lấy từ phiên hiện tại
     */
    public static function ghi(
        string $hanh_dong,
        ?string $bang = null,
        ?int $ban_ghi_id = null,
        mixed $cu = null,
        mixed $moi = null,
        ?int $cong_ty_id = null,
        ?int $nguoi_dung_id = null,
        ?int $quan_tri_id = null
    ): void {
        try {
            if ($cong_ty_id === null && $quan_tri_id === null) {
                $nd = XacThuc::nguoi_dung();
                $cong_ty_id = $nd ? (int) $nd['cong_ty_id'] : null;
                $nguoi_dung_id ??= $nd ? (int) $nd['id'] : null;
                if (!$nd) {
                    $quan_tri_id = (int) ($_SESSION['qt_id'] ?? 0) ?: null;
                }
            }
            CoSoDuLieu::thuc_thi(
                'INSERT INTO nhat_ky (cong_ty_id, nguoi_dung_id, quan_tri_id, hanh_dong, ten_bang, ban_ghi_id, du_lieu_cu, du_lieu_moi, dia_chi_ip)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $cong_ty_id, $nguoi_dung_id, $quan_tri_id, $hanh_dong, $bang, $ban_ghi_id,
                    self::ma_hoa($cu), self::ma_hoa($moi), ip_khach(),
                ]
            );
        } catch (\Throwable $loi) {
            Loi::ghi_nhat_ky($loi); // lỗi ghi nhật ký không được làm hỏng thao tác chính
        }
    }

    private static function ma_hoa(mixed $du_lieu): ?string
    {
        if ($du_lieu === null) {
            return null;
        }
        if (is_array($du_lieu)) {
            foreach (array_keys($du_lieu) as $khoa) {
                if (is_string($khoa) && (str_contains($khoa, 'mat_khau') || $khoa === 'du_lieu_dang_ky')) {
                    $du_lieu[$khoa] = '***';
                }
            }
        }
        return json_encode($du_lieu, JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR) ?: null;
    }
}

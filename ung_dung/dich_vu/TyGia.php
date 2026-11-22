<?php
declare(strict_types=1);

/** Tỷ giá ngoại tệ → VND theo ngày (lấy bản ghi gần nhất không muộn hơn ngày cần tra). */
final class TyGia
{
    public static function tra(int $tien_te_id, string $ngay): ?array
    {
        $r = CoSoDuLieu::lay_mot(
            'SELECT g.ngay, g.ty_gia FROM ty_gia g JOIN tien_te t ON t.id = g.tien_te_id AND t.cong_ty_id = g.cong_ty_id
              WHERE g.cong_ty_id = ? AND g.tien_te_id = ? AND g.ngay <= ? AND t.da_xoa = 0 ORDER BY g.ngay DESC LIMIT 1',
            [CongTyHienTai::bat_buoc(), $tien_te_id, $ngay]
        );
        return $r ? ['ngay' => $r['ngay'], 'ty_gia' => (float) $r['ty_gia']] : null;
    }

    /** Tiền tệ đang hoạt động của công ty (không gồm VND – là tiền gốc). */
    public static function ds_tien_te(): array
    {
        return CoSoDuLieu::lay_tat_ca('SELECT id, ma, ten, ky_hieu FROM tien_te WHERE cong_ty_id = ? AND da_xoa = 0 AND dang_hoat_dong = 1 ORDER BY thu_tu, ma', [CongTyHienTai::bat_buoc()]);
    }

    /** Đọc tiền tệ + tỷ giá gửi từ biểu mẫu đơn hàng. @return array{0:?int,1:float,2:array} [tien_te_id|null, ty_gia, lỗi] */
    public static function doc_tu_form(string $tien_te, string $ty_gia): array
    {
        $tt = (int) $tien_te;
        if ($tt <= 0) {
            return [null, 1.0, []];
        }
        if (!CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM tien_te WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0 AND dang_hoat_dong = 1', [$tt, CongTyHienTai::bat_buoc()])) {
            return [null, 1.0, ['Tiền tệ không hợp lệ.']];
        }
        $g = NhapDuLieu::chuan_so($ty_gia);
        if (!is_numeric($g) || (float) $g <= 0 || (float) $g > 1000000000) {
            return [$tt, 1.0, ['Hãy nhập tỷ giá lớn hơn 0 (số VND cho 1 đơn vị ngoại tệ).']];
        }
        return [$tt, round((float) $g, 4), []];
    }
}

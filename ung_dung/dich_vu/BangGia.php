<?php
declare(strict_types=1);

/** Tra đơn giá từ bảng giá: đối tác riêng > nhóm đối tác > chung; bậc số lượng cao nhất không vượt số lượng mua. */
final class BangGia
{
    public static function tra(string $loai, int $mat_hang_id, int $doi_tac_id, string $ngay, float $so_luong): ?float
    {
        if (!in_array($loai, ['ban', 'mua'], true)) {
            return null;
        }
        $ct = CongTyHienTai::bat_buoc();
        $g = CoSoDuLieu::lay_gia_tri('SELECT g.don_gia FROM bang_gia_dong g JOIN bang_gia b ON b.id = g.bang_gia_id AND b.cong_ty_id = g.cong_ty_id
            WHERE b.cong_ty_id = ? AND b.da_xoa = 0 AND b.dang_ap_dung = 1 AND b.loai = ? AND g.mat_hang_id = ? AND g.so_luong_tu <= ?
              AND (b.tu_ngay IS NULL OR b.tu_ngay <= ?) AND (b.den_ngay IS NULL OR b.den_ngay >= ?)
              AND (b.doi_tac_id = ? OR (b.doi_tac_id IS NULL AND (b.nhom_doi_tac_id IS NULL OR b.nhom_doi_tac_id = (SELECT nhom_id FROM doi_tac WHERE id = ? AND cong_ty_id = ?))))
            ORDER BY (b.doi_tac_id IS NOT NULL) DESC, (b.nhom_doi_tac_id IS NOT NULL) DESC, g.so_luong_tu DESC, b.id DESC LIMIT 1',
            [$ct, $loai, $mat_hang_id, $so_luong, $ngay, $ngay, $doi_tac_id, $doi_tac_id, $ct]);
        return $g === false || $g === null ? null : (float) $g;
    }
}

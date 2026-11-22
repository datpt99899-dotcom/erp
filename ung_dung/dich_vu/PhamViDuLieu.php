<?php
declare(strict_types=1);

/**
 * Phạm vi dữ liệu theo vai trò: cua_minh, chi_nhanh, tat_ca.
 *  - Quản trị công ty và vai trò "tat_ca": thấy mọi bản ghi của công ty.
 *  - chi_nhanh: chỉ bản ghi thuộc chi nhánh mà người dùng được làm việc (nếu bảng có cột chi nhánh).
 *  - cua_minh: chỉ bản ghi do mình phụ trách hoặc do mình tạo.
 * Danh mục không gắn chi nhánh (đối tác, mặt hàng): phạm vi chi_nhanh được coi như tat_ca.
 */
final class PhamViDuLieu
{
    /**
     * @param string  $bi_danh      bí danh bảng trong câu SELECT (có thể rỗng)
     * @param ?string $cot_chi_nhanh tên cột chi nhánh, null nếu bảng không có
     * @param string[] $cot_nguoi   các cột chứa id người phụ trách/người tạo
     * @return array{0:string,1:array} [điều kiện SQL, tham số]; điều kiện luôn dùng được sau AND
     */
    public static function dieu_kien(string $bi_danh, ?string $cot_chi_nhanh, array $cot_nguoi): array
    {
        $nd = XacThuc::nguoi_dung();
        if (!$nd || (int) $nd['la_quan_tri'] === 1) {
            return ['1 = 1', []];
        }
        $t = $bi_danh !== '' ? $bi_danh . '.' : '';
        switch ($nd['pham_vi_du_lieu']) {
            case 'tat_ca':
                return ['1 = 1', []];
            case 'chi_nhanh':
                if ($cot_chi_nhanh === null) {
                    return ['1 = 1', []];
                }
                $ds = self::chi_nhanh_cua_toi();
                if (!$ds) {
                    return ['1 = 0', []];
                }
                return [$t . $cot_chi_nhanh . ' IN (' . implode(',', array_fill(0, count($ds), '?')) . ')', $ds];
            default: // cua_minh
                $sql = [];
                $ts = [];
                foreach ($cot_nguoi as $c) {
                    $sql[] = $t . $c . ' = ?';
                    $ts[] = (int) $nd['id'];
                }
                return [$sql ? '(' . implode(' OR ', $sql) . ')' : '1 = 0', $ts];
        }
    }

    /** @return int[] */
    public static function chi_nhanh_cua_toi(): array
    {
        $nd = XacThuc::nguoi_dung();
        if (!$nd) {
            return [];
        }
        return array_map('intval', array_column(CoSoDuLieu::lay_tat_ca(
            'SELECT ndc.chi_nhanh_id FROM nguoi_dung_chi_nhanh ndc JOIN chi_nhanh cn ON cn.id = ndc.chi_nhanh_id
              WHERE ndc.nguoi_dung_id = ? AND cn.cong_ty_id = ? AND cn.da_xoa = 0',
            [(int) $nd['id'], CongTyHienTai::bat_buoc()]
        ), 'chi_nhanh_id'));
    }

    public static function thay_moi_ban_ghi(): bool
    {
        $nd = XacThuc::nguoi_dung();
        return $nd && ((int) $nd['la_quan_tri'] === 1 || $nd['pham_vi_du_lieu'] !== 'cua_minh');
    }

    /** Chi nhánh đang hoạt động mà người dùng được lập chứng từ. @return array<int,array{id:mixed,ten:mixed}> */
    public static function chi_nhanh_duoc_dung(): array
    {
        $ds = CoSoDuLieu::lay_tat_ca('SELECT id, ten FROM chi_nhanh WHERE cong_ty_id = ? AND da_xoa = 0 AND dang_hoat_dong = 1 ORDER BY ten', [CongTyHienTai::bat_buoc()]);
        $nd = XacThuc::nguoi_dung();
        if (!$nd || (int) $nd['la_quan_tri'] === 1 || $nd['pham_vi_du_lieu'] === 'tat_ca') {
            return $ds;
        }
        $cho_phep = self::chi_nhanh_cua_toi();
        return array_values(array_filter($ds, static fn(array $c): bool => in_array((int) $c['id'], $cho_phep, true)));
    }

    /** Kho đang hoạt động của công ty hiện tại. */
    public static function kho_hoat_dong(): array
    {
        return CoSoDuLieu::lay_tat_ca('SELECT id, ten FROM kho WHERE cong_ty_id = ? AND da_xoa = 0 AND dang_hoat_dong = 1 ORDER BY ten', [CongTyHienTai::bat_buoc()]);
    }
}

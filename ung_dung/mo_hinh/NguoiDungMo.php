<?php
declare(strict_types=1);

final class NguoiDungMo extends Model
{
    protected string $bang = 'nguoi_dung';
    protected array $cot_ghi = ['ten_dang_nhap', 'mat_khau_bam', 'ho_ten', 'email', 'dien_thoai', 'vai_tro_id', 'dang_hoat_dong', 'phai_doi_mat_khau', 'so_lan_sai', 'khoa_den'];
    protected array $cot_giai_phong = ['ten_dang_nhap'];

    /** @return array<int,array<string,mixed>> */
    public function tim_kiem(string $tu_khoa, string $trang_thai, int $vai_tro_id, int $gioi_han, int $lech): array
    {
        [$dk, $ts] = $this->loc_danh_sach($tu_khoa, $trang_thai, $vai_tro_id);
        return CoSoDuLieu::lay_tat_ca(
            "SELECT nd.*, vt.ten AS ten_vai_tro FROM nguoi_dung nd JOIN vai_tro vt ON vt.id = nd.vai_tro_id
              WHERE $dk ORDER BY nd.ho_ten LIMIT " . max(1, $gioi_han) . ' OFFSET ' . max(0, $lech),
            $ts
        );
    }

    public function dem_tim_kiem(string $tu_khoa, string $trang_thai, int $vai_tro_id): int
    {
        [$dk, $ts] = $this->loc_danh_sach($tu_khoa, $trang_thai, $vai_tro_id);
        return (int) CoSoDuLieu::lay_gia_tri("SELECT COUNT(*) FROM nguoi_dung nd WHERE $dk", $ts);
    }

    private function loc_danh_sach(string $tu_khoa, string $trang_thai, int $vai_tro_id): array
    {
        [$dk, $ts] = $this->dieu_kien_goc('nd');
        if ($tu_khoa !== '') {
            $dk .= ' AND (nd.ho_ten LIKE ? OR nd.ten_dang_nhap LIKE ? OR nd.email LIKE ?)';
            $m = '%' . addcslashes($tu_khoa, '%_\\') . '%';
            array_push($ts, $m, $m, $m);
        }
        if ($trang_thai === 'hoat_dong') {
            $dk .= ' AND nd.dang_hoat_dong = 1';
        } elseif ($trang_thai === 'khoa') {
            $dk .= ' AND nd.dang_hoat_dong = 0';
        }
        if ($vai_tro_id > 0) {
            $dk .= ' AND nd.vai_tro_id = ?';
            $ts[] = $vai_tro_id;
        }
        return [$dk, $ts];
    }

    /** Số người dùng đang tính vào giới hạn của gói. */
    public function dem_dang_dung(): int
    {
        return $this->dem();
    }

    /** @return array<int,int> id chi nhánh của người dùng */
    public function chi_nhanh_cua(int $id): array
    {
        return array_map('intval', array_column(CoSoDuLieu::lay_tat_ca(
            'SELECT ndc.chi_nhanh_id FROM nguoi_dung_chi_nhanh ndc JOIN nguoi_dung nd ON nd.id = ndc.nguoi_dung_id
              WHERE ndc.nguoi_dung_id = ? AND nd.cong_ty_id = ?',
            [$id, $this->cong_ty_id()]
        ), 'chi_nhanh_id'));
    }

    public function dat_chi_nhanh(int $id, array $ds_chi_nhanh): void
    {
        $ct = $this->cong_ty_id();
        $hop_le = array_map('intval', array_column(CoSoDuLieu::lay_tat_ca(
            'SELECT id FROM chi_nhanh WHERE cong_ty_id = ? AND da_xoa = 0', [$ct]
        ), 'id'));
        $ds = array_values(array_intersect(array_map('intval', $ds_chi_nhanh), $hop_le));
        CoSoDuLieu::giao_dich(static function () use ($id, $ds): void {
            CoSoDuLieu::thuc_thi('DELETE FROM nguoi_dung_chi_nhanh WHERE nguoi_dung_id = ?', [$id]);
            foreach ($ds as $i => $cn) {
                CoSoDuLieu::thuc_thi('INSERT INTO nguoi_dung_chi_nhanh (nguoi_dung_id, chi_nhanh_id, la_mac_dinh) VALUES (?, ?, ?)', [$id, $cn, $i === 0 ? 1 : 0]);
            }
        });
    }
}

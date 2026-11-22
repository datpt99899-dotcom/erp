<?php
declare(strict_types=1);

/** Định mức: công thức nguyên vật liệu cho một mẻ sản xuất ra thành phẩm. */
final class DinhMucMo extends Model
{
    protected string $bang = 'dinh_muc';
    protected array $cot_ghi = ['ma', 'ten', 'thanh_pham_id', 'so_luong_ra', 'chi_phi_khac', 'dang_hoat_dong', 'ghi_chu'];
    protected array $cot_giai_phong = ['ma'];

    private const TU = 'FROM dinh_muc d JOIN mat_hang tp ON tp.id = d.thanh_pham_id AND tp.cong_ty_id = d.cong_ty_id LEFT JOIN don_vi_tinh v ON v.id = tp.don_vi_id AND v.cong_ty_id = tp.cong_ty_id';

    private function loc(array $f): array
    {
        $dk = ['d.cong_ty_id = ?', 'd.da_xoa = 0'];
        $ts = [$this->cong_ty_id()];
        if (($f['tt'] ?? '') === 'hoat_dong') {
            $dk[] = 'd.dang_hoat_dong = 1';
        } elseif (($f['tt'] ?? '') === 'ngung') {
            $dk[] = 'd.dang_hoat_dong = 0';
        }
        if (($f['q'] ?? '') !== '') {
            $k = '%' . addcslashes((string) $f['q'], '%_\\') . '%';
            $dk[] = '(d.ma LIKE ? OR d.ten LIKE ? OR tp.ten LIKE ?)';
            array_push($ts, $k, $k, $k);
        }
        return [implode(' AND ', $dk), $ts];
    }

    public function tim_kiem(array $f, int $gh, int $lech): array
    {
        [$dk, $ts] = $this->loc($f);
        return CoSoDuLieu::lay_tat_ca('SELECT d.*, tp.ten AS ten_thanh_pham, v.ten AS ten_don_vi, (SELECT COUNT(*) FROM dinh_muc_dong x WHERE x.dinh_muc_id = d.id) AS so_dong ' . self::TU . " WHERE $dk ORDER BY d.id DESC LIMIT " . max(1, $gh) . ' OFFSET ' . max(0, $lech), $ts);
    }

    public function dem_tim_kiem(array $f): int
    {
        [$dk, $ts] = $this->loc($f);
        return (int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) ' . self::TU . " WHERE $dk", $ts);
    }

    public function tim_cho_man_hinh(int $id): ?array
    {
        return CoSoDuLieu::lay_mot('SELECT d.*, tp.ten AS ten_thanh_pham, tp.ma AS ma_thanh_pham, v.ten AS ten_don_vi ' . self::TU . ' WHERE d.id = ? AND d.cong_ty_id = ? AND d.da_xoa = 0', [$id, $this->cong_ty_id()]);
    }

    public function dong_cua(int $id): array
    {
        return CoSoDuLieu::lay_tat_ca(
            'SELECT d.*, m.ma AS ma_mat_hang, m.ten AS ten_mat_hang, v.ten AS ten_don_vi FROM dinh_muc_dong d JOIN mat_hang m ON m.id = d.mat_hang_id AND m.cong_ty_id = d.cong_ty_id
               LEFT JOIN don_vi_tinh v ON v.id = m.don_vi_id AND v.cong_ty_id = m.cong_ty_id WHERE d.dinh_muc_id = ? AND d.cong_ty_id = ? ORDER BY d.so_dong', [$id, $this->cong_ty_id()]);
    }

    public function dat_dong(int $id, array $dong): void
    {
        $ct = $this->cong_ty_id();
        CoSoDuLieu::giao_dich(static function () use ($id, $ct, $dong): void {
            CoSoDuLieu::thuc_thi('DELETE FROM dinh_muc_dong WHERE dinh_muc_id = ? AND cong_ty_id = ?', [$id, $ct]);
            foreach (array_values($dong) as $i => $d) {
                CoSoDuLieu::thuc_thi('INSERT INTO dinh_muc_dong (cong_ty_id, dinh_muc_id, so_dong, mat_hang_id, so_luong) VALUES (?, ?, ?, ?, ?)', [$ct, $id, $i + 1, $d['mat_hang_id'], $d['so_luong']]);
            }
        });
    }

    /** Hàng hóa chọn làm thành phẩm. */
    public static function hang_hoa(): array
    {
        return CoSoDuLieu::lay_tat_ca("SELECT id, ma, ten FROM mat_hang WHERE cong_ty_id = ? AND da_xoa = 0 AND loai = 'hang_hoa' ORDER BY ten LIMIT 1000", [CongTyHienTai::bat_buoc()]);
    }
}

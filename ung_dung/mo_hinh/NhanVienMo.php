<?php
declare(strict_types=1);

/** Hồ sơ nhân viên phục vụ tính lương. */
final class NhanVienMo extends Model
{
    protected string $bang = 'nhan_vien';
    protected array $cot_ghi = ['ma', 'ho_ten', 'chuc_vu', 'chi_nhanh_id', 'ngay_vao_lam', 'ngay_nghi_viec', 'dien_thoai', 'email', 'ma_so_thue', 'ngay_sinh', 'ngan_hang', 'so_tai_khoan', 'luong_co_ban', 'phu_cap', 'so_nguoi_phu_thuoc', 'dong_bao_hiem', 'dang_lam', 'ghi_chu'];
    protected array $cot_giai_phong = ['ma'];

    private function loc(array $f): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('n', 'chi_nhanh_id', []);
        $dk = ['n.cong_ty_id = ?', 'n.da_xoa = 0', $pv];
        $ts = array_merge([$this->cong_ty_id()], $pts);
        if (($f['tt'] ?? '') === 'dang_lam') {
            $dk[] = 'n.dang_lam = 1';
        } elseif (($f['tt'] ?? '') === 'nghi') {
            $dk[] = 'n.dang_lam = 0';
        }
        if ((int) ($f['chi_nhanh'] ?? 0) > 0) {
            $dk[] = 'n.chi_nhanh_id = ?';
            $ts[] = (int) $f['chi_nhanh'];
        }
        if (($f['q'] ?? '') !== '') {
            $k = '%' . addcslashes((string) $f['q'], '%_\\') . '%';
            $dk[] = '(n.ma LIKE ? OR n.ho_ten LIKE ? OR n.chuc_vu LIKE ? OR n.dien_thoai LIKE ? OR n.ma_so_thue LIKE ?)';
            array_push($ts, $k, $k, $k, $k, $k);
        }
        return [implode(' AND ', $dk), $ts];
    }

    private const TU = 'FROM nhan_vien n LEFT JOIN chi_nhanh cn ON cn.id = n.chi_nhanh_id AND cn.cong_ty_id = n.cong_ty_id';

    public function tim_kiem(array $f, int $gh, int $lech): array
    {
        [$dk, $ts] = $this->loc($f);
        return CoSoDuLieu::lay_tat_ca('SELECT n.*, cn.ten AS ten_chi_nhanh ' . self::TU . " WHERE $dk ORDER BY n.dang_lam DESC, n.ma LIMIT " . max(1, $gh) . ' OFFSET ' . max(0, $lech), $ts);
    }

    public function dem_tim_kiem(array $f): int
    {
        [$dk, $ts] = $this->loc($f);
        return (int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) ' . self::TU . " WHERE $dk", $ts);
    }

    public function tim_cho_man_hinh(int $id): ?array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('n', 'chi_nhanh_id', []);
        return CoSoDuLieu::lay_mot('SELECT n.*, cn.ten AS ten_chi_nhanh ' . self::TU . ' WHERE n.id = ? AND n.cong_ty_id = ? AND n.da_xoa = 0 AND ' . $pv, array_merge([$id, $this->cong_ty_id()], $pts));
    }

    /** Nhân viên đang làm của một chi nhánh. */
    public function dang_lam_cua_chi_nhanh(int $chi_nhanh_id): array
    {
        return CoSoDuLieu::lay_tat_ca('SELECT * FROM nhan_vien WHERE cong_ty_id = ? AND chi_nhanh_id = ? AND da_xoa = 0 AND dang_lam = 1 ORDER BY ma', [$this->cong_ty_id(), $chi_nhanh_id]);
    }
}

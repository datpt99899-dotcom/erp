<?php
declare(strict_types=1);

/** Chi phí bổ sung của một hóa đơn nhận hàng đã ghi sổ, phân bổ vào giá vốn tồn kho. */
final class ChiPhiBoSungMo extends Model
{
    protected string $bang = 'chi_phi_bo_sung';
    protected array $cot_ghi = ['so', 'ngay', 'hoa_don_id', 'chi_nhanh_id', 'ten_chi_phi', 'so_tien', 'cach_phan_bo', 'ghi_chu', 'da_ghi_so'];
    protected array $cot_giai_phong = ['so'];

    public const CACH = ['gia_tri' => 'Theo giá trị hàng', 'so_luong' => 'Theo số lượng'];

    private const TU = 'FROM chi_phi_bo_sung c JOIN hoa_don_nhan_hang h ON h.id = c.hoa_don_id AND h.cong_ty_id = c.cong_ty_id';

    private function loc(array $f): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('c', 'chi_nhanh_id', ['nguoi_tao_id']);
        $dk = ['c.cong_ty_id = ?', 'c.da_xoa = 0', $pv];
        $ts = array_merge([$this->cong_ty_id()], $pts);
        if (($f['tt'] ?? '') === 'nhap') {
            $dk[] = 'c.da_ghi_so = 0';
        } elseif (($f['tt'] ?? '') === 'da_ghi_so') {
            $dk[] = 'c.da_ghi_so = 1';
        }
        if (($f['q'] ?? '') !== '') {
            $k = '%' . addcslashes((string) $f['q'], '%_\\') . '%';
            $dk[] = '(c.so LIKE ? OR c.ten_chi_phi LIKE ? OR h.so LIKE ?)';
            array_push($ts, $k, $k, $k);
        }
        return [implode(' AND ', $dk), $ts];
    }

    public function tim_kiem(array $f, int $gh, int $lech): array
    {
        [$dk, $ts] = $this->loc($f);
        return CoSoDuLieu::lay_tat_ca('SELECT c.*, h.so AS so_hoa_don ' . self::TU . " WHERE $dk ORDER BY c.ngay DESC, c.id DESC LIMIT " . max(1, $gh) . ' OFFSET ' . max(0, $lech), $ts);
    }

    public function dem_tim_kiem(array $f): int
    {
        [$dk, $ts] = $this->loc($f);
        return (int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) ' . self::TU . " WHERE $dk", $ts);
    }

    public function tim_cho_man_hinh(int $id): ?array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('c', 'chi_nhanh_id', ['nguoi_tao_id']);
        return CoSoDuLieu::lay_mot('SELECT c.*, h.so AS so_hoa_don, h.kho_id ' . self::TU . ' WHERE c.id = ? AND c.cong_ty_id = ? AND c.da_xoa = 0 AND ' . $pv, array_merge([$id, $this->cong_ty_id()], $pts));
    }

    public function dong_cua(int $id): array
    {
        return CoSoDuLieu::lay_tat_ca('SELECT d.*, m.ma AS ma_mat_hang, m.ten AS ten_mat_hang FROM chi_phi_bo_sung_dong d JOIN mat_hang m ON m.id = d.mat_hang_id AND m.cong_ty_id = d.cong_ty_id WHERE d.chi_phi_id = ? AND d.cong_ty_id = ? ORDER BY d.id', [$id, $this->cong_ty_id()]);
    }

    /** Hóa đơn nhận hàng đã ghi sổ trong phạm vi quyền. */
    public static function hoa_don_chon(): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('h', 'chi_nhanh_id', ['nguoi_tao_id']);
        return CoSoDuLieu::lay_tat_ca("SELECT h.id, h.so, h.ngay, h.chi_nhanh_id, h.kho_id FROM hoa_don_nhan_hang h WHERE h.cong_ty_id = ? AND h.da_xoa = 0 AND h.da_ghi_so = 1 AND $pv ORDER BY h.ngay DESC, h.id DESC LIMIT 300", array_merge([CongTyHienTai::bat_buoc()], $pts));
    }

    /** Chia chi phí cho các mặt hàng là hàng hóa của hóa đơn; dòng cuối nhận phần dư làm tròn. @return array<int,float> mặt hàng => số tiền */
    public static function phan_bo(int $hoa_don_id, float $so_tien, string $cach): array
    {
        $ct = CongTyHienTai::bat_buoc();
        $dong = CoSoDuLieu::lay_tat_ca("SELECT d.mat_hang_id, SUM(d.so_luong) AS sl, SUM(d.thanh_tien) AS tien FROM hoa_don_nhan_hang_dong d JOIN mat_hang m ON m.id = d.mat_hang_id AND m.cong_ty_id = d.cong_ty_id
            WHERE d.phieu_id = ? AND d.cong_ty_id = ? AND m.loai = 'hang_hoa' GROUP BY d.mat_hang_id ORDER BY d.mat_hang_id", [$hoa_don_id, $ct]);
        $co_so = [];
        foreach ($dong as $d) {
            $co_so[(int) $d['mat_hang_id']] = $cach === 'so_luong' ? (float) $d['sl'] : (float) $d['tien'];
        }
        $tong = array_sum($co_so);
        if ($tong <= 0) {
            return [];
        }
        $kq = [];
        $con = round($so_tien, 2);
        $cuoi = array_key_last($co_so);
        foreach ($co_so as $mh => $c) {
            $kq[$mh] = $mh === $cuoi ? $con : round($so_tien * $c / $tong, 2);
            $con = round($con - $kq[$mh], 2);
        }
        return $kq;
    }
}

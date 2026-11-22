<?php
declare(strict_types=1);

/** Cơ hội bán hàng: theo dõi một thương vụ tiềm năng qua các giai đoạn. */
final class CoHoiBanHangMo extends Model
{
    protected string $bang = 'co_hoi_ban_hang';
    protected array $cot_ghi = ['so', 'ten', 'chi_nhanh_id', 'khach_hang_id', 'giai_doan', 'gia_tri_du_kien', 'xac_suat', 'ngay_du_kien_chot', 'ly_do_thua', 'ghi_chu'];
    protected array $cot_giai_phong = ['so'];

    public const GIAI_DOAN = ['moi' => 'Mới', 'lien_he' => 'Đã liên hệ', 'bao_gia' => 'Đã báo giá', 'dam_phan' => 'Đàm phán', 'thang' => 'Thắng', 'thua' => 'Thua'];
    public const XAC_SUAT = ['moi' => 10, 'lien_he' => 25, 'bao_gia' => 50, 'dam_phan' => 75, 'thang' => 100, 'thua' => 0];

    private function loc(array $f): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('p', 'chi_nhanh_id', ['nguoi_tao_id']);
        $dk = ['p.cong_ty_id = ?', 'p.da_xoa = 0', $pv];
        $ts = array_merge([$this->cong_ty_id()], $pts);
        if (isset(self::GIAI_DOAN[$f['gd'] ?? ''])) {
            $dk[] = 'p.giai_doan = ?';
            $ts[] = $f['gd'];
        } elseif (($f['gd'] ?? '') === 'dang_mo') {
            $dk[] = "p.giai_doan NOT IN ('thang','thua')";
        }
        if ((int) ($f['khach_hang'] ?? 0) > 0) {
            $dk[] = 'p.khach_hang_id = ?';
            $ts[] = (int) $f['khach_hang'];
        }
        if (($f['q'] ?? '') !== '') {
            $k = '%' . addcslashes((string) $f['q'], '%_\\') . '%';
            $dk[] = '(p.so LIKE ? OR p.ten LIKE ? OR dt.ten LIKE ?)';
            array_push($ts, $k, $k, $k);
        }
        return [implode(' AND ', $dk), $ts];
    }

    private const TU = 'FROM co_hoi_ban_hang p JOIN doi_tac dt ON dt.id = p.khach_hang_id AND dt.cong_ty_id = p.cong_ty_id';

    public function tim_kiem(array $f, int $gh, int $lech): array
    {
        [$dk, $ts] = $this->loc($f);
        return CoSoDuLieu::lay_tat_ca('SELECT p.*, dt.ten AS ten_khach_hang ' . self::TU . " WHERE $dk ORDER BY p.id DESC LIMIT " . max(1, $gh) . ' OFFSET ' . max(0, $lech), $ts);
    }

    public function dem_tim_kiem(array $f): int
    {
        [$dk, $ts] = $this->loc($f);
        return (int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) ' . self::TU . " WHERE $dk", $ts);
    }

    /** Tổng hợp theo giai đoạn (theo bộ lọc, bỏ lọc giai đoạn). @return array<string,array{so:int,gia_tri:float}> */
    public function tong_hop(array $f): array
    {
        $f['gd'] = '';
        [$dk, $ts] = $this->loc($f);
        $kq = [];
        foreach (CoSoDuLieu::lay_tat_ca('SELECT p.giai_doan, COUNT(*) AS so, COALESCE(SUM(p.gia_tri_du_kien),0) AS gia_tri ' . self::TU . " WHERE $dk GROUP BY p.giai_doan", $ts) as $d) {
            $kq[$d['giai_doan']] = ['so' => (int) $d['so'], 'gia_tri' => (float) $d['gia_tri']];
        }
        return $kq;
    }

    public function tim_cho_man_hinh(int $id): ?array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('p', 'chi_nhanh_id', ['nguoi_tao_id']);
        return CoSoDuLieu::lay_mot(
            'SELECT p.*, dt.ten AS ten_khach_hang, dt.ma AS ma_khach_hang, cn.ten AS ten_chi_nhanh ' . self::TU
            . ' LEFT JOIN chi_nhanh cn ON cn.id = p.chi_nhanh_id AND cn.cong_ty_id = p.cong_ty_id WHERE p.id = ? AND p.cong_ty_id = ? AND p.da_xoa = 0 AND ' . $pv,
            array_merge([$id, $this->cong_ty_id()], $pts)
        );
    }
}

<?php
declare(strict_types=1);

/** Hóa đơn GTGT đầu ra: chụp lại thông tin người mua và các dòng của đơn hàng tại lúc lập. */
final class HoaDonGtgtMo extends Model
{
    protected string $bang = 'hoa_don_gtgt';
    protected array $cot_ghi = ['ky_hieu', 'ngay', 'don_hang_id', 'chi_nhanh_id', 'khach_hang_id', 'ten_nguoi_mua', 'ma_so_thue', 'dia_chi', 'tong_tien_hang', 'tong_chiet_khau', 'tong_thue', 'tong_thanh_toan', 'ghi_chu'];

    public const TRANG_THAI = ['nhap' => 'Nháp', 'da_phat_hanh' => 'Đã phát hành', 'da_huy' => 'Đã hủy'];

    private function loc(array $f): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('h', 'chi_nhanh_id', ['nguoi_tao_id']);
        $dk = ['h.cong_ty_id = ?', 'h.da_xoa = 0', $pv];
        $ts = array_merge([$this->cong_ty_id()], $pts);
        if (isset(self::TRANG_THAI[$f['tt'] ?? ''])) {
            $dk[] = 'h.trang_thai = ?';
            $ts[] = $f['tt'];
        }
        if (($f['q'] ?? '') !== '') {
            $k = '%' . addcslashes((string) $f['q'], '%_\\') . '%';
            $dk[] = '(h.so LIKE ? OR h.ten_nguoi_mua LIKE ? OR h.ma_so_thue LIKE ? OR d.so LIKE ?)';
            array_push($ts, $k, $k, $k, $k);
        }
        foreach (['tu' => '>=', 'den' => '<='] as $k => $op) {
            if (KiemTra::ngay((string) ($f[$k] ?? ''))) {
                $dk[] = "h.ngay $op ?";
                $ts[] = $f[$k];
            }
        }
        return [implode(' AND ', $dk), $ts];
    }

    private const TU = 'FROM hoa_don_gtgt h JOIN don_hang_khach d ON d.id = h.don_hang_id AND d.cong_ty_id = h.cong_ty_id';

    public function tim_kiem(array $f, int $gh, int $lech): array
    {
        [$dk, $ts] = $this->loc($f);
        return CoSoDuLieu::lay_tat_ca('SELECT h.*, d.so AS so_don ' . self::TU . " WHERE $dk ORDER BY h.ngay DESC, h.id DESC LIMIT " . max(1, $gh) . ' OFFSET ' . max(0, $lech), $ts);
    }

    public function dem_tim_kiem(array $f): int
    {
        [$dk, $ts] = $this->loc($f);
        return (int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) ' . self::TU . " WHERE $dk", $ts);
    }

    public function tong_tim_kiem(array $f): float
    {
        [$dk, $ts] = $this->loc($f);
        return (float) CoSoDuLieu::lay_gia_tri('SELECT COALESCE(SUM(h.tong_thue),0) ' . self::TU . " WHERE $dk AND h.trang_thai = 'da_phat_hanh'", $ts);
    }

    public function tim_cho_man_hinh(int $id): ?array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('h', 'chi_nhanh_id', ['nguoi_tao_id']);
        return CoSoDuLieu::lay_mot('SELECT h.*, d.so AS so_don, cn.ten AS ten_chi_nhanh ' . self::TU . ' LEFT JOIN chi_nhanh cn ON cn.id = h.chi_nhanh_id AND cn.cong_ty_id = h.cong_ty_id WHERE h.id = ? AND h.cong_ty_id = ? AND h.da_xoa = 0 AND ' . $pv, array_merge([$id, $this->cong_ty_id()], $pts));
    }

    public function dong_cua(int $id): array
    {
        return CoSoDuLieu::lay_tat_ca('SELECT * FROM hoa_don_gtgt_dong WHERE hoa_don_id = ? AND cong_ty_id = ? ORDER BY so_dong', [$id, $this->cong_ty_id()]);
    }

    /** Đơn đã xác nhận, trong phạm vi quyền, chưa có hóa đơn còn hiệu lực. */
    public static function don_co_the_lap(): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('d', 'chi_nhanh_id', ['nguoi_phu_trach_id', 'nguoi_tao_id']);
        return CoSoDuLieu::lay_tat_ca("SELECT d.id, d.so, d.ngay, d.tong_thanh_toan, k.ten AS ten_khach FROM don_hang_khach d JOIN doi_tac k ON k.id = d.khach_hang_id AND k.cong_ty_id = d.cong_ty_id
            WHERE d.cong_ty_id = ? AND d.da_xoa = 0 AND d.trang_thai NOT IN ('nhap','da_huy') AND $pv
              AND NOT EXISTS (SELECT 1 FROM hoa_don_gtgt h WHERE h.don_hang_id = d.id AND h.cong_ty_id = d.cong_ty_id AND h.da_xoa = 0 AND h.trang_thai <> 'da_huy')
            ORDER BY d.ngay DESC, d.id DESC LIMIT 300", array_merge([CongTyHienTai::bat_buoc()], $pts));
    }
}

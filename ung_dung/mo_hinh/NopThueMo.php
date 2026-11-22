<?php
declare(strict_types=1);

/** Khoản nộp thuế, mỗi khoản tạo một phiếu chi đi kèm. */
final class NopThueMo extends Model
{
    protected string $bang = 'nop_thue';
    protected array $cot_ghi = ['so', 'ngay', 'loai_thue', 'nam', 'thang', 'chi_nhanh_id', 'so_tien', 'ghi_chu', 'phieu_chi_id'];
    protected array $cot_giai_phong = ['so'];

    private const TU = 'FROM nop_thue n LEFT JOIN chi_nhanh cn ON cn.id = n.chi_nhanh_id AND cn.cong_ty_id = n.cong_ty_id
        LEFT JOIN phieu_thu_chi c ON c.id = n.phieu_chi_id AND c.cong_ty_id = n.cong_ty_id AND c.da_xoa = 0';

    private function loc(array $f): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('n', 'chi_nhanh_id', ['nguoi_tao_id']);
        $dk = ['n.cong_ty_id = ?', 'n.da_xoa = 0', $pv];
        $ts = array_merge([$this->cong_ty_id()], $pts);
        if (isset(ToKhaiThue::LOAI[$f['loai'] ?? ''])) {
            $dk[] = 'n.loai_thue = ?';
            $ts[] = $f['loai'];
        }
        if ((int) ($f['nam'] ?? 0) > 0) {
            $dk[] = 'n.nam = ?';
            $ts[] = (int) $f['nam'];
        }
        if (($f['tt'] ?? '') === 'da_nop') {
            $dk[] = 'c.da_ghi_so = 1';
        } elseif (($f['tt'] ?? '') === 'chua_nop') {
            $dk[] = '(c.id IS NULL OR c.da_ghi_so = 0)';
        }
        return [implode(' AND ', $dk), $ts];
    }

    public function tim_kiem(array $f, int $gh, int $lech): array
    {
        [$dk, $ts] = $this->loc($f);
        return CoSoDuLieu::lay_tat_ca('SELECT n.*, cn.ten AS ten_chi_nhanh, c.so AS so_phieu_chi, c.da_ghi_so AS phieu_chi_da_ghi ' . self::TU . " WHERE $dk ORDER BY n.ngay DESC, n.id DESC LIMIT " . max(1, $gh) . ' OFFSET ' . max(0, $lech), $ts);
    }

    public function dem_tim_kiem(array $f): int
    {
        [$dk, $ts] = $this->loc($f);
        return (int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) ' . self::TU . " WHERE $dk", $ts);
    }

    public function tim_cho_man_hinh(int $id): ?array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('n', 'chi_nhanh_id', ['nguoi_tao_id']);
        return CoSoDuLieu::lay_mot('SELECT n.*, cn.ten AS ten_chi_nhanh, c.so AS so_phieu_chi, c.da_ghi_so AS phieu_chi_da_ghi ' . self::TU . ' WHERE n.id = ? AND n.cong_ty_id = ? AND n.da_xoa = 0 AND ' . $pv, array_merge([$id, $this->cong_ty_id()], $pts));
    }
}

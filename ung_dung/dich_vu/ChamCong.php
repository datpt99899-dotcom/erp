<?php
declare(strict_types=1);

/** Chấm công: quy đổi trạng thái từng ngày thành ngày công và giờ tăng ca. */
final class ChamCong
{
    public const TRANG_THAI = [
        'di_lam' => ['Đi làm', 1.0], 'nua_ngay' => ['Nửa ngày', 0.5], 'nghi_phep' => ['Nghỉ phép (hưởng lương)', 1.0],
        'nghi_le' => ['Nghỉ lễ (hưởng lương)', 1.0], 'nghi_khong_luong' => ['Nghỉ không lương', 0.0], 'vang' => ['Vắng không phép', 0.0],
    ];
    public const HE_SO_TANG_CA = 1.5;

    /** @return array<int, array{cong:float, tang_ca:float, phep:int, vang:int, so_ngay:int}> theo nhan_vien_id */
    public static function tong_hop(string $tu, string $den): array
    {
        $kq = [];
        foreach (CoSoDuLieu::lay_tat_ca('SELECT nhan_vien_id, trang_thai, COUNT(*) AS so, SUM(gio_tang_ca) AS gio FROM cham_cong WHERE cong_ty_id = ? AND ngay BETWEEN ? AND ? GROUP BY nhan_vien_id, trang_thai', [CongTyHienTai::bat_buoc(), $tu, $den]) as $x) {
            $id = (int) $x['nhan_vien_id'];
            $kq[$id] ??= ['cong' => 0.0, 'tang_ca' => 0.0, 'phep' => 0, 'vang' => 0, 'so_ngay' => 0];
            $kq[$id]['cong'] += (self::TRANG_THAI[$x['trang_thai']][1] ?? 0.0) * (int) $x['so'];
            $kq[$id]['tang_ca'] += (float) $x['gio'];
            $kq[$id]['phep'] += $x['trang_thai'] === 'nghi_phep' ? (int) $x['so'] : 0;
            $kq[$id]['vang'] += in_array($x['trang_thai'], ['vang', 'nghi_khong_luong'], true) ? (int) $x['so'] : 0;
            $kq[$id]['so_ngay'] += (int) $x['so'];
        }
        return $kq;
    }

    public static function tien_tang_ca(float $luong_co_ban, float $ngay_cong_chuan, float $gio): float
    {
        return round($luong_co_ban / max(0.01, $ngay_cong_chuan) / 8 * $gio * self::HE_SO_TANG_CA, 0);
    }
}

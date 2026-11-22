<?php
declare(strict_types=1);

/** Tính lương một nhân viên: lương theo công, bảo hiểm phần người lao động, thuế TNCN lũy tiến, thực lĩnh. */
final class TinhLuong
{
    /** Thuế TNCN của một tháng. $ky dạng 'YYYY-MM' để chọn biểu thuế còn hiệu lực. */
    public static function thue(float $thu_nhap_tinh_thue, string $ky): float
    {
        if ($thu_nhap_tinh_thue <= 0) {
            return 0.0;
        }
        $bieu = null;
        foreach ((require GOC . '/ung_dung/cau_hinh/thue_tncn.php') as $b) {
            if ($ky >= $b['tu'] && ($bieu === null || $b['tu'] > $bieu['tu'])) {
                $bieu = $b;
            }
        }
        $thue = 0.0;
        $tu = 0.0;
        foreach ($bieu['bac'] as [$tran, $suat]) {
            $den = $tran === null ? $thu_nhap_tinh_thue : min($thu_nhap_tinh_thue, (float) $tran);
            if ($den > $tu) {
                $thue += ($den - $tu) * $suat;
            }
            if ($tran === null || $thu_nhap_tinh_thue <= $tran) {
                break;
            }
            $tu = (float) $tran;
        }
        return round($thue, 0);
    }

    /**
     * @param array $nv  luong_co_ban, phu_cap, so_nguoi_phu_thuoc, dong_bao_hiem
     * @param array $ts  ngay_cong_chuan, giam_tru_ban_than, giam_tru_phu_thuoc, ty_le_bh, tran_bh
     * @return array{luong_theo_cong:float,tong_thu_nhap:float,bh_nv:float,thu_nhap_tinh_thue:float,thue_tncn:float,thuc_linh:float}
     */
    public static function mot_dong(array $nv, array $ts, float $ngay_cong, float $thuong, float $khau_tru, string $ky): array
    {
        $chuan = max(0.01, (float) $ts['ngay_cong_chuan']);
        $luong_cong = round((float) $nv['luong_co_ban'] * min($ngay_cong, $chuan) / $chuan, 0);
        $tong = $luong_cong + (float) $nv['phu_cap'] + $thuong;
        $bh = (int) $nv['dong_bao_hiem'] === 1 ? round(min((float) $nv['luong_co_ban'], (float) $ts['tran_bh']) * (float) $ts['ty_le_bh'] / 100, 0) : 0.0;
        $giam_tru = (float) $ts['giam_tru_ban_than'] + (float) $ts['giam_tru_phu_thuoc'] * (int) $nv['so_nguoi_phu_thuoc'];
        $tntt = max(0.0, $tong - $bh - $giam_tru);
        $thue = self::thue($tntt, $ky);
        return ['luong_theo_cong' => $luong_cong, 'tong_thu_nhap' => $tong, 'bh_nv' => $bh, 'thu_nhap_tinh_thue' => $tntt, 'thue_tncn' => $thue, 'thuc_linh' => $tong - $bh - $thue - $khau_tru];
    }
}

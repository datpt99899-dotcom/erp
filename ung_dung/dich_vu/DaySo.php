<?php
declare(strict_types=1);

/** Sinh số chứng từ riêng từng công ty, không trùng khi nhiều người cùng tạo. */
final class DaySo
{
    /**
     * @return string ví dụ DHK-000043
     */
    public static function tiep_theo(string $loai_chung_tu, ?int $cong_ty_id = null): string
    {
        $ct = $cong_ty_id ?? CongTyHienTai::bat_buoc();
        $cau_hinh = CoSoDuLieu::lay_mot(
            'SELECT tien_to, do_dai_so, dat_lai_theo_nam FROM day_so_chung_tu WHERE cong_ty_id = ? AND loai_chung_tu = ?',
            [$ct, $loai_chung_tu]
        );
        if (!$cau_hinh) {
            throw new \RuntimeException('Chưa cấu hình dãy số cho chứng từ: ' . $loai_chung_tu);
        }
        $nam = (int) $cau_hinh['dat_lai_theo_nam'] === 1 ? (int) date('Y') : 0;

        // Câu lệnh đơn này khóa dòng và tăng số một cách nguyên tử, hai người cùng lúc không thể nhận trùng số.
        $so = CoSoDuLieu::giao_dich(static function () use ($ct, $loai_chung_tu, $nam): int {
            CoSoDuLieu::thuc_thi(
                'INSERT INTO bo_dem_chung_tu (cong_ty_id, loai_chung_tu, nam, so_cuoi) VALUES (?, ?, ?, LAST_INSERT_ID(1))
                 ON DUPLICATE KEY UPDATE so_cuoi = LAST_INSERT_ID(so_cuoi + 1)',
                [$ct, $loai_chung_tu, $nam]
            );
            return (int) CoSoDuLieu::lay_gia_tri('SELECT LAST_INSERT_ID()');
        });
        return $cau_hinh['tien_to'] . str_pad((string) $so, (int) $cau_hinh['do_dai_so'], '0', STR_PAD_LEFT);
    }
}

<?php
declare(strict_types=1);

return static function (): void {
    KiemThu::bo('Thuế TNCN lũy tiến (biểu 5 bậc từ 07/2026)');
    $t = static fn(float $x): float => TinhLuong::thue($x, '2026-07');
    foreach ([[0, 0], [-5, 0], [10000000, 500000], [30000000, 2500000], [60000000, 8500000], [100000000, 20500000], [120000000, 27500000]] as [$tntt, $thue]) {
        KiemThu::bang($t((float) $tntt), (float) $thue, "thu nhập tính thuế $tntt");
    }
    KiemThu::bang($t(10000001), 500000.0, 'vượt 1 đồng qua ngưỡng bậc 1 (làm tròn đồng)');
    KiemThu::bang($t(20000000), 1500000.0, 'giữa bậc 2: 500.000 + 10% × 10 triệu');

    KiemThu::bo('Thuế TNCN lũy tiến (biểu 7 bậc trước 07/2026)');
    $c = static fn(float $x): float => TinhLuong::thue($x, '2026-06');
    foreach ([[5000000, 250000], [10000000, 750000], [18000000, 1950000], [32000000, 4750000], [52000000, 9750000], [80000000, 18150000], [100000000, 25150000]] as [$tntt, $thue]) {
        KiemThu::bang($c((float) $tntt), (float) $thue, "thu nhập tính thuế $tntt");
    }
    KiemThu::bang($c(10000000), 750000.0, 'cùng thu nhập 10 triệu: kỳ 06/2026 chịu biểu cũ');
    KiemThu::bang($t(10000000), 500000.0, 'cùng thu nhập 10 triệu: kỳ 07/2026 chịu biểu mới (thấp hơn)');
    KiemThu::bang(TinhLuong::thue(10000000, '2025-01'), 750000.0, 'kỳ rất cũ vẫn dùng biểu cũ');
    KiemThu::bang(TinhLuong::thue(10000000, '2030-12'), 500000.0, 'kỳ tương lai dùng biểu mới nhất');

    KiemThu::bo('Tính lương một nhân viên');
    $ts = ['ngay_cong_chuan' => 26, 'giam_tru_ban_than' => 11000000, 'giam_tru_phu_thuoc' => 4400000, 'ty_le_bh' => 10.5, 'tran_bh' => 46800000];
    $nv = ['luong_co_ban' => 20000000, 'phu_cap' => 2000000, 'so_nguoi_phu_thuoc' => 1, 'dong_bao_hiem' => 1];
    $r = TinhLuong::mot_dong($nv, $ts, 26, 0, 0, '2026-07');
    KiemThu::bang($r['luong_theo_cong'], 20000000.0, 'đủ công: lương cơ bản');
    KiemThu::bang($r['tong_thu_nhap'], 22000000.0, 'tổng thu nhập = lương + phụ cấp');
    KiemThu::bang($r['bh_nv'], 2100000.0, 'bảo hiểm NLĐ 10,5% × 20 triệu');
    KiemThu::bang($r['thu_nhap_tinh_thue'], 4500000.0, '22tr − 2,1tr − (11tr + 4,4tr) giảm trừ');
    KiemThu::bang($r['thue_tncn'], 225000.0, 'thuế 5% × 4,5 triệu');
    KiemThu::bang($r['thuc_linh'], 22000000.0 - 2100000.0 - 225000.0, 'thực lĩnh = tổng − BH − thuế');
    $r = TinhLuong::mot_dong($nv, $ts, 13, 0, 0, '2026-07');
    KiemThu::bang($r['luong_theo_cong'], 10000000.0, 'nửa số công chuẩn: nửa lương');
    $r = TinhLuong::mot_dong($nv, $ts, 40, 0, 0, '2026-07');
    KiemThu::bang($r['luong_theo_cong'], 20000000.0, 'công vượt chuẩn không tăng lương theo công (tăng ca tính riêng)');
    $r = TinhLuong::mot_dong($nv, $ts, 26, 3000000, 500000, '2026-07');
    KiemThu::bang($r['tong_thu_nhap'], 25000000.0, 'có thưởng 3 triệu');
    KiemThu::bang($r['thuc_linh'], 25000000.0 - $r['bh_nv'] - $r['thue_tncn'] - 500000.0, 'khấu trừ khác trừ vào thực lĩnh');
    $r = TinhLuong::mot_dong(['dong_bao_hiem' => 0] + $nv, $ts, 26, 0, 0, '2026-07');
    KiemThu::bang($r['bh_nv'], 0.0, 'không đóng bảo hiểm');
    $r = TinhLuong::mot_dong(['luong_co_ban' => 60000000, 'so_nguoi_phu_thuoc' => 0] + $nv, $ts, 26, 0, 0, '2026-07');
    KiemThu::bang($r['bh_nv'], round(46800000 * 0.105), 'lương vượt trần: bảo hiểm tính trên trần');
    $r = TinhLuong::mot_dong(['luong_co_ban' => 8000000, 'phu_cap' => 0, 'so_nguoi_phu_thuoc' => 0] + $nv, $ts, 26, 0, 0, '2026-07');
    KiemThu::bang($r['thu_nhap_tinh_thue'], 0.0, 'thu nhập thấp hơn giảm trừ: thu nhập tính thuế không âm');
    KiemThu::bang($r['thue_tncn'], 0.0, '… nên không có thuế');
};

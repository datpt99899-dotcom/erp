<?php
declare(strict_types=1);

return static function (): void {
    KiemThu::bo('Chênh lệch tỷ giá trên phiếu thu, chi');
    // Bán 1.000 USD, công nợ ghi theo tỷ giá lập đơn 25.000 → 25.000.000; thu tiền ở tỷ giá khác
    [$lai, $lo] = HachToan::chenh_lech_ty_gia('thu', 25500000, 25000000);
    KiemThu::bang([$lai, $lo], [500000.0, 0.0], 'thu về nhiều hơn công nợ: lãi tỷ giá (515)');
    [$lai, $lo] = HachToan::chenh_lech_ty_gia('thu', 24800000, 25000000);
    KiemThu::bang([$lai, $lo], [0.0, 200000.0], 'thu về ít hơn công nợ: lỗ tỷ giá (635)');
    [$lai, $lo] = HachToan::chenh_lech_ty_gia('chi', 25500000, 25000000);
    KiemThu::bang([$lai, $lo], [0.0, 500000.0], 'chi nhiều hơn công nợ: lỗ tỷ giá');
    [$lai, $lo] = HachToan::chenh_lech_ty_gia('chi', 24800000, 25000000);
    KiemThu::bang([$lai, $lo], [200000.0, 0.0], 'chi ít hơn công nợ: lãi tỷ giá');
    KiemThu::bang(HachToan::chenh_lech_ty_gia('thu', 1000, 1000), [0.0, 0.0], 'bằng nhau: không chênh lệch');
    KiemThu::bang(HachToan::chenh_lech_ty_gia('thu', 100.004, 100.0), [0.0, 0.0], 'lệch dưới 0,005 sau làm tròn: không chênh lệch');
    // Bút toán phiếu thu phải cân: Nợ quỹ = Có công nợ + Có 515 − Nợ 635
    [$lai, $lo] = HachToan::chenh_lech_ty_gia('thu', 24800000, 25000000);
    KiemThu::bang(24800000 + $lo, 25000000 + $lai, 'phiếu thu: tổng Nợ bằng tổng Có');
    [$lai, $lo] = HachToan::chenh_lech_ty_gia('chi', 25500000, 25000000);
    KiemThu::bang(25000000 + $lo, 25500000 + $lai, 'phiếu chi: tổng Nợ bằng tổng Có');

    KiemThu::bo('Thuế thu nhập doanh nghiệp tạm tính');
    KiemThu::bang(HachToan::thue_tndn(100000000, 20), 20000000.0, '20% × 100 triệu');
    KiemThu::bang(HachToan::thue_tndn(100000000, 15), 15000000.0, 'thuế suất 15%');
    KiemThu::bang(HachToan::thue_tndn(-50000000, 20), 0.0, 'lỗ: không có thuế');
    KiemThu::bang(HachToan::thue_tndn(0, 20), 0.0, 'hòa vốn: không có thuế');
    KiemThu::bang(HachToan::thue_tndn(100000000, 0), 0.0, 'thuế suất 0%');
    KiemThu::bang(HachToan::thue_tndn(333.33, 20), 66.67, 'làm tròn 2 chữ số thập phân', 1e-9);
};

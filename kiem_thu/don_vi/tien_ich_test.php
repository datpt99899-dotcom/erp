<?php
declare(strict_types=1);

return static function (): void {
    KiemThu::bo('Đọc số nhập tay (nhiều kiểu dấu)');
    foreach ([['5.000.000', '5000000'], ['5,000,000', '5000000'], ['5000000', '5000000'], ['1.234,5', '1234.5'], ['1,234.5', '1234.5'], ['12,5', '12.5'], ['0,25', '0.25'], [' 7 500 ', '7500'], ['abc', 'abc'], ['', '']] as [$vao, $ra]) {
        KiemThu::bang(NhapDuLieu::chuan_so($vao), $ra, "đọc '$vao'");
    }

    KiemThu::bo('Định dạng hiển thị');
    KiemThu::bang(tien(1234567), '1.234.567 ₫', 'tiền nguyên');
    KiemThu::bang(tien(1234567.5, false), '1.234.567,50', 'tiền có lẻ');
    KiemThu::bang(tien(0, false), '0', 'không');
    KiemThu::bang(so_luong(12.5, 3), '12,5', 'số lượng bỏ số 0 thừa');
    KiemThu::bang(so_luong(1000, 3), '1.000', 'số lượng nguyên nghìn');
    KiemThu::bang(ngay('2026-05-12'), '12.05.2026', 'ngày');
    KiemThu::bang(ngay('0000-00-00'), '', 'ngày rỗng');
    KiemThu::bang(ngay(null), '', 'null');

    KiemThu::bo('Kiểm tra dữ liệu nhập');
    KiemThu::bang(KiemTra::ngay('2026-02-28'), true, 'ngày hợp lệ');
    KiemThu::bang(KiemTra::ngay('2026-02-30'), false, '30/02 không tồn tại');
    KiemThu::bang(KiemTra::ngay('2024-02-29'), true, 'năm nhuận');
    KiemThu::bang(KiemTra::ngay('2026-2-3'), false, 'sai định dạng');
    KiemThu::bang(KiemTra::ma_so_thue('0123456789'), true, 'mã số thuế 10 số');
    KiemThu::bang(KiemTra::ma_so_thue('0123456789-001'), true, 'mã số thuế 13 số có gạch');
    KiemThu::bang(KiemTra::ma_so_thue('12345'), false, 'mã số thuế ngắn');
    KiemThu::bang(KiemTra::email('a@b.vn'), true, 'email đúng');
    KiemThu::bang(KiemTra::email('a@'), false, 'email sai');
    KiemThu::bang(KiemTra::ma_cong_ty('loc_viet'), true, 'mã công ty');
    KiemThu::bang(KiemTra::ma_cong_ty('Loc Viet'), false, 'mã công ty có chữ hoa và khoảng trắng');
    KiemThu::bang(KiemTra::mat_khau('abc12345'), null, 'mật khẩu hợp lệ');
    KiemThu::bang(KiemTra::mat_khau('abcdefgh') !== null, true, 'mật khẩu thiếu số');
    KiemThu::bang(KiemTra::mat_khau('a1') !== null, true, 'mật khẩu quá ngắn');
    KiemThu::bang(KiemTra::dien_thoai('0912 345 678'), true, 'điện thoại');
    KiemThu::bang(KiemTra::dien_thoai('abc'), false, 'điện thoại sai');

    KiemThu::bo('Biểu đồ');
    KiemThu::bang(BieuDo::rut_gon(1200000000), '1,2 tỷ', 'rút gọn tỷ');
    KiemThu::bang(BieuDo::rut_gon(350000000), '350 tr', 'rút gọn triệu');
    KiemThu::bang(BieuDo::rut_gon(12000), '12 k', 'rút gọn nghìn');
    KiemThu::bang(BieuDo::rut_gon(950), '950', 'số nhỏ');
    KiemThu::bang(BieuDo::banh('x', []), '', 'vành khuyên không dữ liệu thì rỗng');
    KiemThu::bang(BieuDo::ngang('x', []), '', 'thanh ngang không dữ liệu thì rỗng');
    $svg = BieuDo::cot('Doanh thu', ['01/26', '02/26'], [['Doanh thu', [100.0, 300.0]]]);
    KiemThu::bang(substr_count($svg, '<rect'), 2, 'một cột cho mỗi nhãn');
    KiemThu::bang(str_contains($svg, 'aria-label="Doanh thu"'), true, 'có nhãn truy cập');
    $svg = BieuDo::cot('<b>x</b>', ['a'], [['Thu', [1.0]], ['Chi', [2.0]]]);
    KiemThu::bang(str_contains($svg, '<b>'), false, 'thoát ký tự HTML trong tiêu đề');
    $v = BieuDo::banh('x', array_map(static fn(int $i): array => ["M$i", (float) (10 - $i)], range(0, 8)));
    KiemThu::bang(substr_count($v, '<circle'), 6, 'quá 6 mục thì gộp thành 6 lát (5 + Khác)');
    KiemThu::bang(str_contains($v, 'Khác'), true, 'có mục Khác');
};

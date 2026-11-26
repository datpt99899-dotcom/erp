<?php
declare(strict_types=1);

return static function (): void {
    KiemThu::bo('Giá vốn bình quân gia quyền di động');
    $f = KhoService::gia_von_binh_quan(...);
    KiemThu::bang($f(10, 100, 10, 200), 150.0, 'nhập bằng tồn, giá gấp đôi → trung bình', 1e-9);
    KiemThu::bang($f(10, 100, 30, 200), 175.0, 'nhập nhiều hơn tồn kéo giá về phía giá nhập', 1e-9);
    KiemThu::bang($f(30, 100, 10, 200), 125.0, 'nhập ít hơn tồn', 1e-9);
    KiemThu::bang($f(0, 999, 5, 120), 120.0, 'hết hàng: giá vốn là giá nhập, bỏ giá cũ', 1e-9);
    KiemThu::bang($f(-4, 100, 10, 80), 80.0, 'tồn âm: giá vốn là giá nhập', 1e-9);
    KiemThu::bang($f(10, 100, 10, 100), 100.0, 'cùng giá thì giá vốn giữ nguyên', 1e-9);
    KiemThu::bang($f(3, 10, 1, 14), 11.0, 'ví dụ nhỏ: (3×10 + 1×14) / 4', 1e-9);
    KiemThu::bang(round($f(7, 33.3333, 5, 41.25), 4), round((7 * 33.3333 + 5 * 41.25) / 12, 4), 'số lẻ', 1e-9);
    // Nhập liên tiếp: giá vốn sau hai lần nhập bằng tổng giá trị / tổng số lượng
    $gv = $f(0, 0, 10, 100);
    $gv = $f(10, $gv, 20, 130);
    $gv = $f(30, $gv, 10, 160);
    KiemThu::bang($gv, (10 * 100 + 20 * 130 + 10 * 160) / 40, 'ba lần nhập liên tiếp = tổng giá trị / tổng số lượng', 1e-9);
};

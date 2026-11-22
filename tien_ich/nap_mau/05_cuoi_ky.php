<?php
declare(strict_types=1);

/** Tỷ giá, CRM, công việc, trả hàng, kết chuyển cuối kỳ. */
return static function (MayKhach $u, stdClass $c): void {
    // Tỷ giá USD hằng tháng
    foreach (['2026-07-01' => 25380, '2026-08-03' => 25420, '2026-09-01' => 25490, '2026-10-01' => 25555, '2026-11-02' => 25610] as $ngay => $tg) {
        if ($ngay <= $c->cuoi && $c->usd) {
            $u->gui_va_xet('/ty-gia/tao-moi', [['tien_te_id', (string) $c->usd], ['ngay', $ngay], ['ty_gia', (string) $tg]]);
        }
    }
    // Trả lại hàng: khách trả (5 đơn) và trả nhà cung cấp (2 đơn)
    $ds = [];
    for ($i = 0; $i < 60 && count($ds) < 5; $i++) { $ds[mt_rand(150, 700)] = true; }
    foreach (array_keys($ds) as $id) {
        [, $html] = $u->lay("/tra-lai-hang-khach/tao-moi?don_id=$id");
        foreach (MayKhach::truong_mac_dinh($html) as [$t]) {
            if (preg_match('/^sl\[(\d+)\]$/', $t, $m)) {
                [$ok, $lc] = $u->nop("/tra-lai-hang-khach/tao-moi?don_id=$id", ['ngay' => $c->cuoi, "sl[{$m[1]}]" => '1', 'ly_do' => 'Hàng lỗi, khách đề nghị đổi trả']);
                $tl = MayKhach::id_tu($lc);
                if ($ok && $tl) { $u->nut("/tra-lai-hang-khach/$tl/ghi-so"); }
                break;
            }
        }
    }
    foreach ([6, 40] as $id) {
        [, $html] = $u->lay("/tra-lai-hang-ncc/tao-moi?don_id=$id");
        foreach (MayKhach::truong_mac_dinh($html) as [$t]) {
            if (preg_match('/^sl\[(\d+)\]$/', $t, $m)) {
                [$ok, $lc] = $u->nop("/tra-lai-hang-ncc/tao-moi?don_id=$id", ['ngay' => $c->cuoi, "sl[{$m[1]}]" => '2', 'ly_do' => 'Hàng giao sai quy cách, trả lại nhà cung cấp']);
                $tl = MayKhach::id_tu($lc);
                if ($ok && $tl) { $u->nut("/tra-lai-hang-ncc/$tl/ghi-so"); }
                break;
            }
        }
    }
    // CRM: cơ hội bán hàng, sự kiện chăm sóc, công việc
    $gd = $u->lua_chon('/co-hoi-ban-hang/tao-moi', 'giai_doan_id');
    $co_hoi = [
        ['Trang bị văn phòng mới cho tòa nhà Thiên Phú Tower', 'KH001', 285000000, '2026-12-10', 'Đã gửi báo giá'],
        ['Hợp đồng cung cấp VPP năm học 2026-2027', 'KH002', 96000000, '2026-09-05', 'Thắng'],
        ['Nâng cấp máy in và vật tư cho 5 chi nhánh Sao Việt', 'KH004', 340000000, '2026-12-20', 'Đã gửi báo giá'],
        ['Cung cấp máy đếm tiền cho hệ thống nhà sách', 'KH007', 74000000, '2026-11-30', 'Mới tiếp cận'],
        ['Hợp đồng khung văn phòng phẩm 2027', 'KH008', 520000000, '2027-01-15', 'Đã gửi báo giá'],
        ['Thiết bị IT cho văn phòng mới Quận 7', 'KH011', 180000000, '2026-12-05', 'Mới tiếp cận'],
        ['Bàn giao thiết bị hủy tài liệu', 'KH005', 28000000, '2026-10-12', 'Thắng'],
        ['Chương trình mua sắm đồ dùng học tập', 'KH013', 42000000, '2026-08-25', 'Thua'],
        ['Đồ dùng văn phòng cho showroom mới', 'KH012', 88000000, '2026-11-25', 'Mới tiếp cận'],
        ['Thay thế toàn bộ máy in hóa đơn', 'KH010', 56000000, '2026-10-30', 'Thua'],
    ];
    foreach ($co_hoi as $i => [$ten, $kh, $gt, $chot, $gd_ten]) {
        $k = $c->khach[$kh];
        $u->nop('/co-hoi-ban-hang/tao-moi', ['ten' => $ten, 'khach_hang_id' => $k['id'], 'chi_nhanh_id' => $c->cn[$k['cn']], 'gia_tri_du_kien' => (string) $gt, 'ngay_du_kien_chot' => $chot, 'ghi_chu' => 'Khách đã làm việc với phòng kinh doanh, cần theo dõi sát tiến độ.'], '/co-hoi-ban-hang/tao-moi');
        $id = $u->id_moi_nhat('/co-hoi-ban-hang');
        if ($id) {
            $gid = MayKhach::chon($gd, $gd_ten);
            if ($gid !== '' && $gd_ten !== 'Mới tiếp cận') { $u->nut("/co-hoi-ban-hang/$id/giai-doan", ['giai_doan_id' => $gid]); }
            $u->nop('/su-kien-crm/tao-moi', ['co_hoi_id' => $id, 'loai' => $i % 2 ? 'gap_mat' : 'goi_dien', 'han' => date('Y-m-d', strtotime($c->cuoi . ' +' . (2 + $i * 3) . ' day')), 'khach_hang_id' => $k['id'], 'chi_nhanh_id' => $c->cn[$k['cn']], 'tieu_de' => 'Chăm sóc: ' . $ten, 'noi_dung' => 'Liên hệ người phụ trách mua hàng, xác nhận nhu cầu và tiến độ ra quyết định.'], '/su-kien-crm/tao-moi');
        }
    }
    $nd = $u->lua_chon('/cong-viec/tao-moi', 'nguoi_nhan_id');
    $viec = [
        ['Đối chiếu công nợ quý 3 với khách hàng KH003', 'cao', -6], ['Chốt báo giá máy in cho Sao Việt', 'cao', 3], ['Kiểm tra hạn mức công nợ các khách hàng chậm thanh toán', 'trung_binh', 5],
        ['Lập kế hoạch nhập hàng dịp cuối năm', 'cao', 9], ['Cập nhật bảng giá bán quý 4', 'trung_binh', -2], ['Chuẩn bị hồ sơ quyết toán thuế năm', 'thap', 30],
        ['Kiểm kê kho Hà Nội cuối năm', 'trung_binh', 38], ['Gọi nhắc thanh toán các khoản quá hạn trên 30 ngày', 'cao', 1], ['Tuyển thêm 1 nhân viên kinh doanh cho chi nhánh TP.HCM', 'thap', 20],
        ['Đánh giá nhà cung cấp quý 3', 'trung_binh', -9],
    ];
    foreach ($viec as [$tieu_de, $uu_tien, $han]) {
        $u->nop('/cong-viec/tao-moi', ['tieu_de' => $tieu_de, 'uu_tien' => $uu_tien, 'han' => date('Y-m-d', strtotime($c->cuoi . " $han day")), 'mo_ta' => 'Giao việc từ buổi họp đầu tuần.'], '/cong-viec/tao-moi');
    }
    // Kết chuyển cuối kỳ các tháng 7-10
    foreach (['2026-07-31', '2026-08-31', '2026-09-30', '2026-10-31'] as $den) {
        if ($den <= $c->cuoi) { $u->nop('/ke-toan/ket-chuyen', ['den' => $den], '/ke-toan/ket-chuyen'); }
    }
};

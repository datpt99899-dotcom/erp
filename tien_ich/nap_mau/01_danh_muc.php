<?php
declare(strict_types=1);

return static function (MayKhach $u, stdClass $c): void {
    // Thông tin công ty
    $u->nop('/cai-dat/cong-ty', ['ten' => 'Công ty TNHH Thương mại Lộc Việt', 'ten_hien_thi' => 'Lộc Việt', 'ma_so_thue' => '0101987654', 'dia_chi' => 'Số 25 Tô Hiến Thành, Hai Bà Trưng, Hà Nội', 'dien_thoai' => '024 3974 8888', 'email' => 'info@locviet.example.vn', 'cho_phep_ton_am' => '0']);
    // Chi nhánh và kho
    $u->nop('/danh-muc/chi_nhanh/1/sua', ['ten' => 'Trụ sở Hà Nội', 'dia_chi' => 'Số 25 Tô Hiến Thành, Hai Bà Trưng, Hà Nội']);
    $u->nop('/danh-muc/chi_nhanh/tao-moi', ['ma' => 'hcm', 'ten' => 'Chi nhánh TP. Hồ Chí Minh', 'dia_chi' => '312 Cách Mạng Tháng Tám, Quận 10, TP.HCM'], '/danh-muc/chi_nhanh/tao-moi');
    $cn = $u->lua_chon('/phieu-kho/tao-moi', 'chi_nhanh_id');
    $c->cn_hn = (int) ($cn['Trụ sở Hà Nội'] ?? 1);
    $c->cn_hcm = (int) ($cn['Chi nhánh TP. Hồ Chí Minh'] ?? 0);
    $u->nop('/danh-muc/kho/1/sua', ['ten' => 'Kho Hà Nội', 'dia_chi' => 'Kho Sài Đồng, Long Biên, Hà Nội', 'chi_nhanh_id' => $c->cn_hn]);
    $u->nop('/danh-muc/kho/tao-moi', ['ma' => 'hcm', 'ten' => 'Kho TP. Hồ Chí Minh', 'chi_nhanh_id' => $c->cn_hcm, 'dia_chi' => 'Kho Tân Bình, TP.HCM', 'la_mac_dinh' => 'on'], '/danh-muc/kho/tao-moi');
    $kho = $u->lua_chon('/phieu-kho/tao-moi', 'kho_id');
    $c->kho = [1 => (int) ($kho['Kho Hà Nội'] ?? 1), 2 => (int) ($kho['Kho TP. Hồ Chí Minh'] ?? 0)];
    $c->cn = [1 => $c->cn_hn, 2 => $c->cn_hcm];

    foreach (nhom_mat_hang() as [$ma, $ten]) {
        $u->nop('/danh-muc/nhom_mat_hang/tao-moi', ['ma' => $ma, 'ten' => $ten], '/danh-muc/nhom_mat_hang/tao-moi');
    }
    foreach ([['ram', 'Ram'], ['cuon', 'Cuộn']] as [$ma, $ten]) {
        $u->nop('/danh-muc/don_vi_tinh/tao-moi', ['ma' => $ma, 'ten' => $ten], '/danh-muc/don_vi_tinh/tao-moi');
    }
    foreach ([['VCB', 'Ngân hàng TMCP Ngoại thương Việt Nam', 'Vietcombank'], ['TCB', 'Ngân hàng TMCP Kỹ thương Việt Nam', 'Techcombank']] as [$ma, $ten, $tat]) {
        $u->nop('/danh-muc/ngan_hang/tao-moi', ['ma' => $ma, 'ten' => $ten, 'ten_viet_tat' => $tat], '/danh-muc/ngan_hang/tao-moi');
    }
    $nh = $u->lua_chon('/danh-muc/tai_khoan_quy/tao-moi', 'ngan_hang_id');
    $u->nop('/danh-muc/tai_khoan_quy/1/sua', ['ten' => 'Quỹ tiền mặt', 'so_du_dau' => '120000000']);
    $u->nop('/danh-muc/tai_khoan_quy/tao-moi', ['ma' => 'vcb', 'ten' => 'Vietcombank - TK chính', 'loai' => 'ngan_hang', 'ngan_hang_id' => $nh['Vietcombank'] ?? ($nh[array_key_last($nh)] ?? ''), 'so_tai_khoan' => '0011004567890', 'so_du_dau' => '2300000000', 'la_mac_dinh' => 'on'], '/danh-muc/tai_khoan_quy/tao-moi');
    $u->nop('/danh-muc/tai_khoan_quy/tao-moi', ['ma' => 'tcb', 'ten' => 'Techcombank - TK thanh toán', 'loai' => 'ngan_hang', 'ngan_hang_id' => $nh['Techcombank'] ?? '', 'so_tai_khoan' => '19036789012345', 'so_du_dau' => '800000000'], '/danh-muc/tai_khoan_quy/tao-moi');
    $q = $u->lua_chon('/phieu-thu-chi/tao-moi', 'tai_khoan_id');
    $c->quy = ['tm' => (int) ($q['Quỹ tiền mặt'] ?? 1)];
    foreach ($q as $ten => $id) {
        if (str_contains($ten, 'Vietcombank')) { $c->quy['vcb'] = (int) $id; }
        if (str_contains($ten, 'Techcombank')) { $c->quy['tcb'] = (int) $id; }
    }
    // Thông số lương theo quy định hiện hành (có thể sửa trong Thông số lương)
    $u->nop('/thong-so-luong', []);
    // Người dùng
    $vt = $u->lua_chon('/nguoi-dung/tao-moi', 'vai_tro_id');
    foreach ([['ketoan', 'Trần Thị Mai Anh', 'Kế toán', 'ketoan@locviet.example.vn', [1, 2]], ['thukho', 'Đỗ Mạnh Cường', 'Thủ kho', 'thukho@locviet.example.vn', [1]], ['muahang', 'Bùi Quốc Khánh', 'Mua hàng', 'muahang@locviet.example.vn', [1]], ['gdcn_hcm', 'Trương Đình Phong', 'Giám đốc', 'phong.truong@locviet.example.vn', [2]]] as [$ten, $ho, $vtro, $mail, $cns]) {
        $id_vt = MayKhach::chon($vt, $vtro);
        $ghi = ['ten_dang_nhap' => $ten, 'ho_ten' => $ho, 'email' => $mail, 'vai_tro_id' => $id_vt, 'mat_khau' => 'Demo@12345'];
        $tr = MayKhach::tron(MayKhach::truong_mac_dinh($u->lay('/nguoi-dung/tao-moi')[1]), $ghi);
        $tr = array_values(array_filter($tr, static fn(array $x): bool => $x[0] !== 'chi_nhanh[]' && $x[0] !== 'phai_doi_mat_khau'));
        foreach ($cns as $k) { $tr[] = ['chi_nhanh[]', (string) $c->cn[$k]]; }
        $u->gui_va_xet('/nguoi-dung/tao-moi', $tr);
    }
    // Tỷ giá USD để minh họa chứng từ ngoại tệ
    $tt = $u->lua_chon('/ty-gia', 'tien_te_id');
    $c->usd = (int) MayKhach::chon($tt, 'USD');
};

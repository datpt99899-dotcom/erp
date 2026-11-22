<?php
declare(strict_types=1);

return static function (MayKhach $u, stdClass $c): void {
    $nd = $u->lua_chon('/khach-hang/tao-moi', 'nguoi_phu_trach_id');
    $dk = $u->lua_chon('/khach-hang/tao-moi', 'dieu_khoan_id');
    $nhom = $u->lua_chon('/khach-hang/tao-moi', 'nhom_id');
    $c->dieu_khoan = [];
    foreach (['tra_ngay' => 'Trả ngay', '15_ngay' => 'Trả sau 15', '30_ngay' => 'Trả sau 30', '45_ngay' => 'Trả sau 45'] as $ma => $nhan) {
        $c->dieu_khoan[$ma] = MayKhach::chon($dk, $nhan);
    }
    $ngay_dk = ['tra_ngay' => 0, '15_ngay' => 15, '30_ngay' => 30, '45_ngay' => 45];
    $kd = MayKhach::chon($nd, 'Nhân viên kinh doanh');
    $c->khach = [];
    foreach (khach_hang() as [$ma, $ten, $mst, $dt, $mail, $dc, $lh, $cv, $dkm, $hm, $cn, $toc, $qm, $ck, $nh]) {
        [$ok, $lc] = $u->nop('/khach-hang/tao-moi', [
            'ma' => $ma, 'ten' => $ten, 'ten_day_du' => $ten, 'ma_so_thue' => $mst, 'dien_thoai' => $dt, 'email' => $mail, 'dia_chi' => $dc,
            'la_khach_hang' => 'on', 'dieu_khoan_id' => $c->dieu_khoan[$dkm], 'han_thanh_toan_ngay' => (string) $ngay_dk[$dkm], 'han_muc_cong_no' => (string) ($hm * 1.8),
            'nguoi_phu_trach_id' => $kd, 'nhom_id' => MayKhach::chon($nhom, $nh === 'dai_ly' ? 'Đại lý' : 'Khách lẻ'),
            'lh' => [0 => ['ho_ten' => $lh, 'chuc_vu' => $cv, 'dien_thoai' => $dt, 'email' => $mail]], 'lh_chinh' => '0', 'dang_hoat_dong' => 'on',
        ], '/khach-hang/tao-moi');
        $c->khach[$ma] = ['id' => $u->id_theo_ma('/khach-hang', $ma), 'ten' => $ten, 'cn' => $cn, 'toc' => $toc, 'qm' => $qm, 'ck' => $ck, 'han' => $ngay_dk[$dkm], 'hm' => $hm * 1.8];
    }
    $c->ncc = [];
    foreach (nha_cung_cap() as [$ma, $ten, $mst, $dt, $mail, $dc, $lh, $dkm, $toc]) {
        [$ok, $lc] = $u->nop('/nha-cung-cap/tao-moi', [
            'ma' => $ma, 'ten' => $ten, 'ten_day_du' => $ten, 'ma_so_thue' => $mst, 'dien_thoai' => $dt, 'email' => $mail, 'dia_chi' => $dc,
            'la_nha_cung_cap' => 'on', 'dieu_khoan_id' => $c->dieu_khoan[$dkm], 'han_thanh_toan_ngay' => (string) $ngay_dk[$dkm],
            'nhom_id' => MayKhach::chon($nhom, 'Nhà cung cấp'),
            'lh' => [0 => ['ho_ten' => $lh, 'chuc_vu' => 'Phụ trách bán hàng', 'dien_thoai' => $dt, 'email' => $mail]], 'lh_chinh' => '0', 'dang_hoat_dong' => 'on',
        ], '/nha-cung-cap/tao-moi');
        $c->ncc[$ma] = ['id' => $u->id_theo_ma('/nha-cung-cap', $ma), 'ten' => $ten, 'han' => $ngay_dk[$dkm], 'toc' => $toc];
    }

    $nhm = $u->lua_chon('/mat-hang/tao-moi', 'nhom_id');
    $dv = $u->lua_chon('/mat-hang/tao-moi', 'don_vi_id');
    $th = $u->lua_chon('/mat-hang/tao-moi', 'thue_suat_id');
    $c->hang = [];
    $ten_nhom = array_column(nhom_mat_hang(), 1, 0);
    $ten_dv = ['ram' => 'Ram', 'cuon' => 'Cuộn', 'cai' => 'Cái', 'hop' => 'Hộp', 'thung' => 'Thùng', 'bo' => 'Bộ'];
    foreach (mat_hang() as [$ma, $ten, $nh, $dvm, $gm, $gb, $thue, $min, $nhu_cau, $ncc]) {
        $dich_vu = $nh === 'DV';
        if (!$dich_vu) { $gb = lam_tron_gia($gb * HE_SO_GIA_BAN); }
        [$ok, $lc] = $u->nop('/mat-hang/tao-moi', [
            'ma' => $ma, 'ten' => $ten, 'loai' => $dich_vu ? 'dich_vu' : 'hang_hoa', 'nhom_id' => MayKhach::chon($nhm, $ten_nhom[$nh]),
            'don_vi_id' => MayKhach::chon($dv, $ten_dv[$dvm]), 'thue_suat_id' => MayKhach::chon($th, $thue === 'kct' ? 'Không chịu thuế' : $thue . '%'),
            'gia_ban' => (string) $gb, 'gia_mua' => (string) $gm, 'ton_toi_thieu' => (string) $min, 'ma_vach' => $dich_vu ? '' : '893' . str_pad((string) (abs(crc32($ma)) % 1000000000), 9, '0', STR_PAD_LEFT), 'dang_hoat_dong' => 'on',
        ], '/mat-hang/tao-moi');
        $c->hang[$ma] = ['id' => $u->id_theo_ma('/mat-hang', $ma), 'ten' => $ten, 'gm' => $gm, 'gb' => $gb, 'min' => $min, 'cau' => (float) $nhu_cau, 'ncc' => $ncc, 'dv' => $dich_vu, 'thue' => $thue];
    }
    // Bảng giá bán ưu đãi cho nhóm đại lý (ví dụ sử dụng bảng giá)
    $ng = $u->lua_chon('/bang-gia-ban/tao-moi', 'nhom_doi_tac_id');
    $dong = [];
    foreach (['GIAY-A4-70' => 74000, 'GIAY-A4-80' => 87500, 'BUT-BI-027' => 63000, 'MUC-HP-12A' => 765000, 'MUC-CANON-303' => 718000] as $m => $gia) {
        $dong[] = ['mat_hang_id' => $c->hang[$m]['id'], 'so_luong_tu' => '1', 'don_gia' => (string) lam_tron_gia($gia * HE_SO_GIA_BAN)];
    }
    $u->nop('/bang-gia-ban/tao-moi', ['ten' => 'Bảng giá đại lý Q3-Q4/2026', 'dang_ap_dung' => '1', 'nhom_doi_tac_id' => MayKhach::chon($ng, 'Đại lý'), 'tu_ngay' => NGAY_BAT_DAU, 'ghi_chu' => 'Giá ưu đãi cho nhóm đại lý, áp dụng từ 01/07/2026', 'dong' => $dong], '/bang-gia-ban/tao-moi');
    $c->hang_theo_ncc = [];
    foreach ($c->hang as $m => $h) {
        if ($h['ncc']) { $c->hang_theo_ncc[$h['ncc']][] = $m; }
    }
};

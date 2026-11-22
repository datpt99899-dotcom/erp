<?php
declare(strict_types=1);

final class HoaDonGtgtController extends Controller
{
    public function ds(array $t): void
    {
        $mo = new HoaDonGtgtMo();
        $f = ['q' => $this->nhap('q'), 'tt' => $this->nhap('tt'), 'tu' => $this->nhap('tu'), 'den' => $this->nhap('den')];
        if ($this->nhap('xuat') === '1' && XacThuc::co_quyen('hoa_don_gtgt.xuat')) {
            $this->xuat_excel('hoa_don_gtgt.xuat', 'hoa_don_gtgt', 'Hóa đơn GTGT', ['Số', 'Ký hiệu', 'Ngày', 'Người mua', 'Mã số thuế', 'Tiền hàng', 'Thuế GTGT', 'Thanh toán', 'Trạng thái'],
                array_map(static fn(array $d): array => [$d['so'] ?? '(nháp)', $d['ky_hieu'], $d['ngay'], $d['ten_nguoi_mua'], $d['ma_so_thue'], (float) $d['tong_tien_hang'] - (float) $d['tong_chiet_khau'], (float) $d['tong_thue'], (float) $d['tong_thanh_toan'], HoaDonGtgtMo::TRANG_THAI[$d['trang_thai']]], $mo->tim_kiem($f, 5000, 0)));
        }
        $pt = new PhanTrang($mo->dem_tim_kiem($f));
        $this->hien('hoa_don_gtgt/ds', ['tieu_de' => 'Hóa đơn GTGT', 'dong' => $mo->tim_kiem($f, $pt->kich_thuoc, $pt->lech), 'pt' => $pt, 'f' => $f, 'tong_thue' => $mo->tong_tim_kiem($f)]);
    }

    public function xem(array $t): void
    {
        $mo = new HoaDonGtgtMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $this->hien('hoa_don_gtgt/xem', ['tieu_de' => 'Hóa đơn ' . ($p['so'] ?? 'nháp'), 'p' => $p, 'dong' => $mo->dong_cua((int) $p['id'])]);
    }

    public function tao_moi(array $t): void
    {
        $loi = [];
        $mo = new HoaDonGtgtMo();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $don_id = $this->nhap_so('don_hang_id');
            $ngay = $this->nhap('ngay');
            if (!KiemTra::ngay($ngay)) {
                $loi[] = 'Ngày hóa đơn không hợp lệ.';
            }
            $don = array_values(array_filter(HoaDonGtgtMo::don_co_the_lap(), static fn(array $d): bool => (int) $d['id'] === $don_id));
            if (!$don) {
                $loi[] = 'Đơn hàng không hợp lệ hoặc đã có hóa đơn.';
            }
            if (!$loi) {
                try {
                $id = CoSoDuLieu::giao_dich(function () use ($mo, $don_id, $ngay): int {
                    $d = CoSoDuLieu::lay_mot('SELECT d.*, k.ten, k.ma_so_thue, k.dia_chi FROM don_hang_khach d JOIN doi_tac k ON k.id = d.khach_hang_id AND k.cong_ty_id = d.cong_ty_id WHERE d.id = ? AND d.cong_ty_id = ? FOR UPDATE', [$don_id, CongTyHienTai::bat_buoc()]);
                    if (CoSoDuLieu::lay_gia_tri("SELECT COUNT(*) FROM hoa_don_gtgt WHERE cong_ty_id = ? AND don_hang_id = ? AND da_xoa = 0 AND trang_thai <> 'da_huy'", [CongTyHienTai::bat_buoc(), $don_id]) > 0) {
                        throw new KhoLoi('Đơn hàng này vừa được lập hóa đơn.');
                    }
                    // Dòng hàng của đơn, đã trừ số lượng khách trả lại (phiếu trả đã ghi sổ).
                    $ls = CoSoDuLieu::lay_tat_ca('SELECT x.*, m.ma AS ma_mh, m.ten AS ten_mh, v.ten AS ten_dv,
                            COALESCE((SELECT SUM(r.so_luong) FROM tra_lai_hang_khach_dong r JOIN tra_lai_hang_khach p ON p.id = r.phieu_id AND p.cong_ty_id = r.cong_ty_id
                                       WHERE r.don_dong_id = x.id AND r.cong_ty_id = x.cong_ty_id AND p.da_xoa = 0 AND p.da_ghi_so = 1), 0) AS da_tra
                          FROM don_hang_khach_dong x JOIN mat_hang m ON m.id = x.mat_hang_id AND m.cong_ty_id = x.cong_ty_id LEFT JOIN don_vi_tinh v ON v.id = x.don_vi_id AND v.cong_ty_id = x.cong_ty_id
                         WHERE x.don_hang_id = ? AND x.cong_ty_id = ? ORDER BY x.so_dong', [$don_id, CongTyHienTai::bat_buoc()]);
                    $dong = [];
                    $tien_hang = $ck = $thue = 0.0;
                    $co_tra = false;
                    foreach ($ls as $l) {
                        $sl = (float) $l['so_luong'] - (float) $l['da_tra'];
                        if ($sl <= 0) {
                            $co_tra = true;
                            continue;
                        }
                        $ti = $sl >= (float) $l['so_luong'] ? (float) $l['thanh_tien'] : round((float) $l['thanh_tien'] * $sl / (float) $l['so_luong'], 2);
                        $co_tra = $co_tra || $sl < (float) $l['so_luong'];
                        $dong[] = [$l, $sl, $ti];
                        $tien_hang += round($sl * (float) $l['don_gia'], 2);
                        $ck += round($sl * (float) $l['don_gia'], 2) - $ti;
                        $thue += round($ti * (float) $l['thue_gtgt'] / 100, 2);
                    }
                    if (!$dong) {
                        throw new KhoLoi('Toàn bộ hàng của đơn đã được khách trả lại, không có gì để lập hóa đơn.');
                    }
                    $tong = $co_tra ? ['tong_tien_hang' => round($tien_hang, 2), 'tong_chiet_khau' => round($ck, 2), 'tong_thue' => round($thue, 2), 'tong_thanh_toan' => round($tien_hang - $ck + $thue, 2)]
                        : ['tong_tien_hang' => $d['tong_tien_hang'], 'tong_chiet_khau' => $d['tong_chiet_khau'], 'tong_thue' => $d['tong_thue'], 'tong_thanh_toan' => $d['tong_thanh_toan']];
                    $id = $mo->tao(['ngay' => $ngay, 'don_hang_id' => $don_id, 'chi_nhanh_id' => $d['chi_nhanh_id'], 'khach_hang_id' => $d['khach_hang_id'], 'ten_nguoi_mua' => $d['ten'], 'ma_so_thue' => $d['ma_so_thue'], 'dia_chi' => $d['dia_chi'],
                        'ghi_chu' => $co_tra ? 'Đã trừ hàng khách trả lại tại thời điểm lập.' : null] + $tong);
                    foreach ($dong as $i => [$l, $sl, $ti]) {
                        CoSoDuLieu::thuc_thi('INSERT INTO hoa_don_gtgt_dong (cong_ty_id, hoa_don_id, so_dong, ma_mat_hang, ten_hang, don_vi, so_luong, don_gia, chiet_khau_phan_tram, thue_gtgt, thanh_tien) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                            [CongTyHienTai::bat_buoc(), $id, $i + 1, $l['ma_mh'], ($l['mo_ta'] ?? '') !== '' ? $l['mo_ta'] : $l['ten_mh'], $l['ten_dv'], $sl, $l['don_gia'], $l['chiet_khau_phan_tram'], $l['thue_gtgt'], $ti]);
                    }
                    return $id;
                });
                } catch (KhoLoi $e) {
                    $this->cu_xu_ly_loi([$e->getMessage()], '/hoa-don-gtgt/tao-moi');
                }
                NhatKy::ghi('tao', 'hoa_don_gtgt', $id, null, ['don_hang_id' => $don_id]);
                Flash::thanh_cong('Đã lập hóa đơn nháp từ đơn hàng. Kiểm tra thông tin người mua rồi phát hành.');
                $this->chuyen_huong('/hoa-don-gtgt/' . $id);
            }
        }
        $this->hien('hoa_don_gtgt/tao_moi', ['tieu_de' => 'Lập hóa đơn GTGT', 'loi' => $loi, 'don' => HoaDonGtgtMo::don_co_the_lap(), 'chon' => $this->nhap_so('don_hang_id')]);
    }

    public function sua(array $t): void
    {
        $mo = new HoaDonGtgtMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ($p['trang_thai'] !== 'nhap') {
            $this->cu_xu_ly_loi(['Chỉ sửa được hóa đơn nháp.'], '/hoa-don-gtgt/' . $p['id']);
        }
        $v = $p;
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST + $p;
            $ten = trim($this->nhap('ten_nguoi_mua'));
            $mst = trim($this->nhap('ma_so_thue'));
            $dc = trim($this->nhap('dia_chi'));
            $kh = trim($this->nhap('ky_hieu'));
            $gc = trim($this->nhap('ghi_chu'));
            $ngay = $this->nhap('ngay');
            if ($ten === '' || mb_strlen($ten) > 255) {
                $loi[] = 'Hãy nhập tên người mua (tối đa 255 ký tự).';
            }
            if ($mst !== '' && !preg_match('/^\d{10}(-?\d{3})?$/', $mst)) {
                $loi[] = 'Mã số thuế gồm 10 hoặc 13 chữ số.';
            }
            if (mb_strlen($dc) > 300 || mb_strlen($gc) > 500 || mb_strlen($kh) > 20) {
                $loi[] = 'Địa chỉ, ghi chú hoặc ký hiệu quá dài.';
            }
            if (!KiemTra::ngay($ngay)) {
                $loi[] = 'Ngày hóa đơn không hợp lệ.';
            }
            if (!$loi && $this->nhap_so('phien_ban') !== (int) $p['phien_ban']) {
                $loi[] = 'Hóa đơn vừa được người khác thay đổi. Hãy tải lại trang.';
            }
            if (!$loi) {
                $ok = CoSoDuLieu::thuc_thi("UPDATE hoa_don_gtgt SET ten_nguoi_mua = ?, ma_so_thue = ?, dia_chi = ?, ky_hieu = ?, ghi_chu = ?, ngay = ?, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND phien_ban = ? AND trang_thai = 'nhap' AND da_xoa = 0",
                    [$ten, $mst ?: null, $dc ?: null, $kh ?: null, $gc ?: null, $ngay, (int) $p['id'], CongTyHienTai::bat_buoc(), (int) $p['phien_ban']]);
                if ($ok === 1) {
                    NhatKy::ghi('sua', 'hoa_don_gtgt', (int) $p['id']);
                    Flash::thanh_cong('Đã lưu hóa đơn nháp.');
                    $this->chuyen_huong('/hoa-don-gtgt/' . $p['id']);
                }
                $loi[] = 'Hóa đơn vừa được người khác thay đổi. Hãy tải lại trang.';
            }
        }
        $this->hien('hoa_don_gtgt/sua', ['tieu_de' => 'Sửa hóa đơn nháp', 'p' => $p, 'v' => $v, 'loi' => $loi]);
    }

    public function phat_hanh(array $t): void
    {
        $p = (new HoaDonGtgtMo())->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        try {
            $so = CoSoDuLieu::giao_dich(function () use ($p): string {
                KhoaSo::bat_buoc((string) $p['ngay']);
                if (trim((string) $p['ten_nguoi_mua']) === '') {
                    throw new KhoLoi('Thiếu tên người mua.');
                }
                $so = DaySo::tiep_theo('hoa_don_gtgt');
                if (CoSoDuLieu::thuc_thi("UPDATE hoa_don_gtgt SET trang_thai = 'da_phat_hanh', so = ?, ngay_phat_hanh = NOW(), phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND trang_thai = 'nhap' AND da_xoa = 0", [$so, (int) $p['id'], CongTyHienTai::bat_buoc()]) !== 1) {
                    throw new KhoLoi('Hóa đơn này đã được phát hành hoặc không còn ở trạng thái nháp.');
                }
                return $so;
            });
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/hoa-don-gtgt/' . $p['id']);
        }
        NhatKy::ghi('phat_hanh', 'hoa_don_gtgt', (int) $p['id'], null, ['so' => $so]);
        Flash::thanh_cong('Đã phát hành hóa đơn ' . $so . '. Hóa đơn đã phát hành không sửa được, chỉ hủy được kèm lý do.');
        $this->chuyen_huong('/hoa-don-gtgt/' . $p['id']);
    }

    public function huy(array $t): void
    {
        $p = (new HoaDonGtgtMo())->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $ly_do = trim($this->nhap('ly_do_huy'));
        if ($ly_do === '' || mb_strlen($ly_do) > 300) {
            $this->cu_xu_ly_loi(['Hãy nhập lý do hủy (tối đa 300 ký tự).'], '/hoa-don-gtgt/' . $p['id']);
        }
        try {
            CoSoDuLieu::giao_dich(function () use ($p, $ly_do): void {
                KhoaSo::bat_buoc((string) $p['ngay']);
                if (CoSoDuLieu::thuc_thi("UPDATE hoa_don_gtgt SET trang_thai = 'da_huy', ly_do_huy = ?, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND trang_thai = 'da_phat_hanh' AND da_xoa = 0", [$ly_do, (int) $p['id'], CongTyHienTai::bat_buoc()]) !== 1) {
                    throw new KhoLoi('Chỉ hủy được hóa đơn đã phát hành.');
                }
            });
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/hoa-don-gtgt/' . $p['id']);
        }
        NhatKy::ghi('huy', 'hoa_don_gtgt', (int) $p['id'], null, ['ly_do' => $ly_do]);
        Flash::thanh_cong('Đã hủy hóa đơn ' . $p['so'] . '. Số hóa đơn được giữ lại; có thể lập hóa đơn mới từ đơn hàng.');
        $this->chuyen_huong('/hoa-don-gtgt/' . $p['id']);
    }

    public function xoa(array $t): void
    {
        $mo = new HoaDonGtgtMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ($p['trang_thai'] !== 'nhap') {
            $this->cu_xu_ly_loi(['Chỉ xóa được hóa đơn nháp. Hóa đơn đã phát hành phải hủy.'], '/hoa-don-gtgt/' . $p['id']);
        }
        $mo->xoa((int) $p['id']);
        NhatKy::ghi('xoa', 'hoa_don_gtgt', (int) $p['id']);
        Flash::thanh_cong('Đã xóa hóa đơn nháp.');
        $this->chuyen_huong('/hoa-don-gtgt');
    }
}

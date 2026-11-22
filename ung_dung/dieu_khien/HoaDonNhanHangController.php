<?php
declare(strict_types=1);

final class HoaDonNhanHangController extends Controller
{
    private function don_cho_xuat(int $id): ?array
    {
        $d = (new DonDatNccMo())->tim_cho_man_hinh($id);
        if (!$d) {
            return null;
        }
        return $d['trang_thai'] === 'dang_xu_ly' ? $d : null;
    }

    public function ds(array $t): void
    {
        $mo = new HoaDonNhanHangMo();
        $f = ['q' => $this->nhap('q'), 'kho' => $this->nhap_so('kho'), 'tt' => $this->nhap('tt'), 'don' => $this->nhap_so('don'), 'ncc' => $this->nhap_so('ncc'), 'tu' => $this->nhap('tu'), 'den' => $this->nhap('den')];
        if ($this->nhap('xuat') === '1') {
            $this->xuat_excel('hoa_don_nhan_hang.xuat', 'hoa_don_nhan_hang', 'Hóa đơn nhận hàng', ['Số', 'Ngày', 'Đơn đặt', 'Nhà cung cấp', 'Kho', 'Số HĐ của NCC', 'Tiền hàng', 'Chiết khấu', 'Thuế', 'Giá trị', 'Trạng thái'],
                array_map(static fn(array $d): array => [$d['so'], $d['ngay'], $d['so_don'], $d['ten_ncc'], $d['ten_kho'], $d['so_hoa_don_ncc'], (float) $d['tong_tien_hang'], (float) $d['tong_chiet_khau'], (float) $d['tong_thue'], (float) $d['tong_thanh_toan'], (int) $d['da_ghi_so'] ? 'Đã ghi sổ' : 'Nháp'], $mo->tim_kiem($f, 5000, 0)));
        }
        $pt = new PhanTrang($mo->dem_tim_kiem($f));
        $this->hien('hoa_don_nhan_hang/ds', ['tieu_de' => 'Hóa đơn nhận hàng', 'dong' => $mo->tim_kiem($f, $pt->kich_thuoc, $pt->lech), 'pt' => $pt, 'f' => $f, 'kho' => PhamViDuLieu::kho_hoat_dong()]);
    }

    public function xem(array $t): void
    {
        $mo = new HoaDonNhanHangMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $this->hien('hoa_don_nhan_hang/xem', ['tieu_de' => 'Phiếu ' . $p['so'], 'p' => $p, 'dong' => $mo->dong_cua((int) $p['id'])]);
    }

    public function tao_moi(array $t): void
    {
        $don = $this->don_cho_xuat($this->nhap_so('don_id'));
        if (!$don) {
            $this->cu_xu_ly_loi(['Hãy mở đơn đặt NCC đang xử lý rồi bấm "Nhận hàng".'], '/don-dat-ncc');
        }
        $mo = new HoaDonNhanHangMo();
        $con = array_values(array_filter($mo->dong_con_lai((int) $don['id']), static fn(array $l): bool => (float) $l['con_lai'] > 0));
        if (!$con) {
            $this->cu_xu_ly_loi(['Đơn này đã nhận đủ hàng.'], '/don-dat-ncc/' . $don['id']);
        }
        $kho_ds = PhamViDuLieu::kho_hoat_dong();
        $v = ['ngay' => date('Y-m-d'), 'kho_id' => $don['kho_id'] ?: (count($kho_ds) === 1 ? $kho_ds[0]['id'] : ''), 'ghi_chu' => ''];
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            [$du, $dong, $loi] = $this->doc($don, $con, null);
            if (!$loi) {
                $id = CoSoDuLieu::giao_dich(function () use ($mo, $du, $dong, $don): int {
                    $id = $mo->tao($du + ['so' => DaySo::tiep_theo('hoa_don_nhan_hang'), 'chi_nhanh_id' => (int) $don['chi_nhanh_id'], 'don_id' => (int) $don['id'], 'nha_cung_cap_id' => (int) $don['nha_cung_cap_id'], 'da_ghi_so' => 0]);
                    $mo->dat_dong($id, $dong);
                    return $id;
                });
                NhatKy::ghi('tao', 'hoa_don_nhan_hang', $id, null, ['don_id' => (int) $don['id']]);
                Flash::thanh_cong('Đã lưu hóa đơn nhận hàng (nháp). Bấm "Ghi sổ" để nhập kho và ghi nhận công nợ.');
                $this->chuyen_huong('/hoa-don-nhan-hang/' . $id);
            }
        }
        $this->bieu_mau('Nhận hàng cho đơn ' . $don['so'], $v, $loi, null, $don, $con);
    }

    public function sua(array $t): void
    {
        $mo = new HoaDonNhanHangMo();
        $b = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) $b['da_ghi_so']) {
            $this->cu_xu_ly_loi(['Phiếu đã ghi sổ. Hãy bỏ ghi sổ trước khi sửa.'], '/hoa-don-nhan-hang/' . $b['id']);
        }
        $don = (new DonDatNccMo())->tim_cho_man_hinh((int) $b['don_id']) ?? $this->khong_tim_thay();
        $con = array_values(array_filter($mo->dong_con_lai((int) $don['id']), static fn(array $l): bool => (float) $l['con_lai'] > 0));
        $da = [];
        foreach ($mo->dong_cua((int) $b['id']) as $l) {
            $da[(int) $l['don_dong_id']] = $l['so_luong'];
        }
        $v = $b + ['so_luong_cu' => $da];
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST + ['so_luong_cu' => []];
            [$du, $dong, $loi] = $this->doc($don, $con, $b);
            if (!$loi && $this->nhap_so('phien_ban') !== (int) $b['phien_ban']) {
                $loi[] = 'Phiếu vừa được người khác thay đổi. Hãy tải lại trang rồi sửa lại.';
            }
            if (!$loi) {
                $ok = CoSoDuLieu::giao_dich(function () use ($mo, $b, $du, $dong): bool {
                    $n = CoSoDuLieu::thuc_thi('UPDATE hoa_don_nhan_hang SET phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND phien_ban = ? AND da_ghi_so = 0 AND da_xoa = 0',
                        [(int) $b['id'], CongTyHienTai::bat_buoc(), (int) $b['phien_ban']]);
                    if ($n !== 1) {
                        return false;
                    }
                    $mo->cap_nhat((int) $b['id'], $du);
                    $mo->dat_dong((int) $b['id'], $dong);
                    return true;
                });
                if ($ok) {
                    NhatKy::ghi('sua', 'hoa_don_nhan_hang', (int) $b['id']);
                    Flash::thanh_cong('Đã lưu phiếu.');
                    $this->chuyen_huong('/hoa-don-nhan-hang/' . $b['id']);
                }
                $loi[] = 'Phiếu vừa được người khác thay đổi hoặc đã ghi sổ. Hãy tải lại trang.';
            }
        }
        $this->bieu_mau('Sửa phiếu ' . $b['so'], $v, $loi, $b, $don, $con);
    }

    /** @return array{0:array,1:array,2:string[]} */
    private function doc(array $don, array $con, ?array $b): array
    {
        $loi = [];
        $ngay = $this->nhap('ngay');
        if (!KiemTra::ngay($ngay)) {
            $loi[] = 'Ngày phiếu không hợp lệ.';
            $ngay = date('Y-m-d');
        } elseif ($ngay < $don['ngay']) {
            $loi[] = 'Ngày nhận không được trước ngày đơn đặt (' . ngay($don['ngay']) . ').';
        } elseif ($ngay > date('Y-m-d')) {
            $loi[] = 'Ngày nhận không được ở tương lai.';
        }
        $kho = $this->nhap_so('kho_id');
        if ((int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM kho WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0 AND dang_hoat_dong = 1', [$kho, CongTyHienTai::bat_buoc()]) === 0) {
            $loi[] = 'Hãy chọn kho nhận.';
        }
        $dong = [];
        $tinh = [];
        $nhap = $_POST['sl'] ?? [];
        foreach ($con as $l) {
            $gt = is_array($nhap) ? str_replace([',', ' '], '', trim((string) ($nhap[$l['id']] ?? ''))) : '';
            if ($gt === '' || $gt === '0') {
                continue;
            }
            if (!is_numeric($gt) || (float) $gt <= 0) {
                $loi[] = "{$l['ten_mat_hang']}: số lượng nhận phải lớn hơn 0.";
                continue;
            }
            $sl = round((float) $gt, 3);
            if ($sl > round((float) $l['con_lai'], 3)) {
                $loi[] = "{$l['ten_mat_hang']}: chỉ còn phải nhận " . so_luong($l['con_lai'], 3) . '.';
                continue;
            }
            $dong[] = ['don_dong_id' => (int) $l['id'], 'mat_hang_id' => (int) $l['mat_hang_id'], 'so_luong' => $sl];
            $tinh[] = ['so_luong' => $sl, 'don_gia' => (float) $l['don_gia'], 'ck' => (float) $l['chiet_khau_phan_tram'], 'thue' => (float) $l['thue_gtgt']];
        }
        $tong = DonDatNccMo::tinh($tinh);
        foreach ($dong as $i => &$d) {
            $d['thanh_tien'] = $tong['dong'][$i]['thanh_tien'];
            $d['tien_thue'] = $tong['dong'][$i]['thue_gtgt_tien'];
        }
        unset($d);
        if (!$dong && !$loi) {
            $loi[] = 'Hãy nhập số lượng nhận cho ít nhất một dòng.';
        }
        $sohd = mb_substr($this->nhap('so_hoa_don_ncc'), 0, 50);
        return [['ngay' => $ngay, 'kho_id' => $kho, 'so_hoa_don_ncc' => $sohd ?: null, 'ghi_chu' => $this->nhap('ghi_chu') ?: null,
                 'tong_tien_hang' => $tong['tien_hang'], 'tong_chiet_khau' => $tong['chiet_khau'], 'tong_thue' => $tong['thue'], 'tong_thanh_toan' => $tong['thanh_toan']], $dong, $loi];
    }

    private function bieu_mau(string $tieu_de, array $v, array $loi, ?array $b, array $don, array $con): void
    {
        $this->hien('hoa_don_nhan_hang/bieu_mau', ['tieu_de' => $tieu_de, 'v' => $v, 'loi' => $loi, 'b' => $b, 'don' => $don, 'con' => $con, 'kho' => PhamViDuLieu::kho_hoat_dong()]);
    }

    public function ghi_so(array $t): void
    {
        $mo = new HoaDonNhanHangMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $ct = CongTyHienTai::bat_buoc();
        try {
            CoSoDuLieu::giao_dich(function () use ($mo, $p, $ct): void {
                $don = CoSoDuLieu::lay_mot('SELECT trang_thai FROM don_dat_ncc WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0 FOR UPDATE', [(int) $p['don_id'], $ct]);
                if (!$don || $don['trang_thai'] !== 'dang_xu_ly') {
                    throw new KhoLoi('Đơn đặt NCC không còn ở trạng thái cho phép nhận hàng.');
                }
                KhoaSo::bat_buoc($p['ngay']);
                $moi = CoSoDuLieu::thuc_thi('UPDATE hoa_don_nhan_hang SET da_ghi_so = 1, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_ghi_so = 0 AND da_xoa = 0', [(int) $p['id'], $ct]);
                if ($moi !== 1) {
                    throw new KhoLoi('Phiếu này đã được ghi sổ.');
                }
                $con = [];
                foreach (CoSoDuLieu::lay_tat_ca('SELECT id, so_luong, so_luong_da_nhan FROM don_dat_ncc_dong WHERE don_id = ? AND cong_ty_id = ? FOR UPDATE', [(int) $p['don_id'], $ct]) as $l) {
                    $con[(int) $l['id']] = round((float) $l['so_luong'] - (float) $l['so_luong_da_nhan'], 3);
                }
                $tong = [];
                $tien_hang = [];
                foreach ($mo->dong_cua((int) $p['id']) as $l) {
                    if ((float) $l['so_luong'] > ($con[(int) $l['don_dong_id']] ?? 0) + 0.0005) {
                        throw new KhoLoi("{$l['ten_mat_hang']}: số lượng nhận vượt phần còn phải nhận (" . so_luong($con[(int) $l['don_dong_id']] ?? 0, 3) . ').');
                    }
                    $tong[(int) $l['mat_hang_id']] = ($tong[(int) $l['mat_hang_id']] ?? 0) + (float) $l['so_luong'];
                    $tien_hang[(int) $l['mat_hang_id']] = ($tien_hang[(int) $l['mat_hang_id']] ?? 0) + (float) $l['thanh_tien'];
                }
                // giá vốn nhập = thành tiền (sau chiết khấu, chưa thuế) / số lượng của từng mặt hàng
                $gia = [];
                foreach ($tong as $mh => $sl) {
                    $gia[$mh] = $sl > 0 ? $tien_hang[$mh] / $sl : 0.0;
                }
                KhoService::ap_dung('hoa_don_nhan_hang', (int) $p['id'], $p['ngay'], (int) $p['kho_id'], $tong, $gia);
                $mo->tinh_lai_nhan_hang((int) $p['don_id']);
            });
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/hoa-don-nhan-hang/' . $p['id']);
        }
        NhatKy::ghi('ghi_so', 'hoa_don_nhan_hang', (int) $p['id']);
        Flash::thanh_cong('Đã ghi sổ: nhập kho, ghi nhận công nợ phải trả và cập nhật nhận hàng của đơn ' . $p['so_don'] . '.');
        $this->chuyen_huong('/hoa-don-nhan-hang/' . $p['id']);
    }

    public function bo_ghi_so(array $t): void
    {
        $mo = new HoaDonNhanHangMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $ct = CongTyHienTai::bat_buoc();
        try {
            CoSoDuLieu::giao_dich(function () use ($mo, $p, $ct): void {
                if ((int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM chi_phi_bo_sung WHERE cong_ty_id = ? AND hoa_don_id = ? AND da_xoa = 0 AND da_ghi_so = 1', [$ct, (int) $p['id']]) > 0) {
                    throw new KhoLoi('Không bỏ ghi sổ được: hóa đơn đã có chi phí bổ sung ghi sổ. Hãy bỏ ghi sổ chi phí bổ sung trước.');
                }
                $don = CoSoDuLieu::lay_mot('SELECT trang_thai, da_ghi_so FROM don_dat_ncc WHERE id = ? AND cong_ty_id = ? FOR UPDATE', [(int) $p['don_id'], $ct]);
                if (!$don || in_array($don['trang_thai'], ['hoan_tat', 'da_huy'], true) || (int) $don['da_ghi_so'] === 1) {
                    throw new KhoLoi('Không bỏ ghi sổ được: đơn đặt đã hoàn tất, đã hủy hoặc đã ghi sổ. Hãy bỏ ghi sổ đơn đặt trước.');
                }
                KhoaSo::bat_buoc($p['ngay']);
                if (CoSoDuLieu::thuc_thi('UPDATE hoa_don_nhan_hang SET da_ghi_so = 0, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_ghi_so = 1 AND da_xoa = 0', [(int) $p['id'], $ct]) !== 1) {
                    throw new KhoLoi('Phiếu này chưa ghi sổ.');
                }
                KhoService::hoan('hoa_don_nhan_hang', (int) $p['id']);
                CoSoDuLieu::lay_tat_ca('SELECT id FROM don_dat_ncc_dong WHERE don_id = ? AND cong_ty_id = ? FOR UPDATE', [(int) $p['don_id'], $ct]);
                $mo->tinh_lai_nhan_hang((int) $p['don_id']);
                if ($ten = TraLaiHangMo::dong_tra_vuot('ncc', (int) $p['don_id'])) {
                    throw new KhoLoi("Không bỏ ghi sổ được: $ten đã được trả lại nhà cung cấp nhiều hơn số còn nhận. Hãy bỏ ghi sổ phiếu trả lại hàng trước.");
                }
            });
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/hoa-don-nhan-hang/' . $p['id']);
        }
        NhatKy::ghi('bo_ghi_so', 'hoa_don_nhan_hang', (int) $p['id']);
        Flash::thanh_cong('Đã bỏ ghi sổ: hoàn lại tồn kho, công nợ và tình trạng nhận hàng.');
        $this->chuyen_huong('/hoa-don-nhan-hang/' . $p['id']);
    }

    public function xoa(array $t): void
    {
        $mo = new HoaDonNhanHangMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) $p['da_ghi_so']) {
            $this->cu_xu_ly_loi(['Phiếu đã ghi sổ. Hãy bỏ ghi sổ trước khi xóa.'], '/hoa-don-nhan-hang/' . $p['id']);
        }
        $mo->xoa((int) $p['id']);
        NhatKy::ghi('xoa', 'hoa_don_nhan_hang', (int) $p['id'], ['so' => $p['so']]);
        Flash::thanh_cong('Đã xóa phiếu ' . $p['so'] . '.');
        $this->chuyen_huong('/don-dat-ncc/' . $p['don_id']);
    }
}

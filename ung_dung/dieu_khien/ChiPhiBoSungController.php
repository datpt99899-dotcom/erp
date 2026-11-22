<?php
declare(strict_types=1);

final class ChiPhiBoSungController extends Controller
{
    public function ds(array $t): void
    {
        $mo = new ChiPhiBoSungMo();
        $f = ['q' => $this->nhap('q'), 'tt' => $this->nhap('tt')];
        $pt = new PhanTrang($mo->dem_tim_kiem($f));
        $this->hien('chi_phi_bo_sung/ds', ['tieu_de' => 'Chi phí bổ sung', 'dong' => $mo->tim_kiem($f, $pt->kich_thuoc, $pt->lech), 'pt' => $pt, 'f' => $f]);
    }

    public function xem(array $t): void
    {
        $mo = new ChiPhiBoSungMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $dong = (int) $p['da_ghi_so'] === 1 ? $mo->dong_cua((int) $p['id']) : $this->xem_truoc($p);
        $this->hien('chi_phi_bo_sung/xem', ['tieu_de' => 'Chi phí bổ sung ' . $p['so'], 'p' => $p, 'dong' => $dong]);
    }

    private function xem_truoc(array $p): array
    {
        $kq = [];
        foreach (ChiPhiBoSungMo::phan_bo((int) $p['hoa_don_id'], (float) $p['so_tien'], (string) $p['cach_phan_bo']) as $mh => $tien) {
            $m = CoSoDuLieu::lay_mot('SELECT ma, ten FROM mat_hang WHERE id = ? AND cong_ty_id = ?', [$mh, CongTyHienTai::bat_buoc()]);
            $kq[] = ['ma_mat_hang' => $m['ma'], 'ten_mat_hang' => $m['ten'], 'so_tien' => $tien, 'tang_gia_von' => null];
        }
        return $kq;
    }

    public function tao_moi(array $t): void
    {
        $v = ['ngay' => date('Y-m-d'), 'cach_phan_bo' => 'gia_tri'];
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            [$du, $loi] = $this->doc(true);
            if (!$loi) {
                $id = (new ChiPhiBoSungMo())->tao($du + ['so' => DaySo::tiep_theo('chi_phi_bo_sung'), 'da_ghi_so' => 0]);
                NhatKy::ghi('tao', 'chi_phi_bo_sung', $id, null, ['so_tien' => $du['so_tien']]);
                Flash::thanh_cong('Đã lưu chi phí bổ sung (nháp). Ghi sổ để cộng vào giá vốn hàng tồn.');
                $this->chuyen_huong('/chi-phi-bo-sung/' . $id);
            }
        }
        $this->hien('chi_phi_bo_sung/bieu_mau', ['tieu_de' => 'Thêm chi phí bổ sung', 'v' => $v, 'loi' => $loi, 'b' => null, 'hoa_don' => ChiPhiBoSungMo::hoa_don_chon()]);
    }

    public function sua(array $t): void
    {
        $mo = new ChiPhiBoSungMo();
        $b = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) $b['da_ghi_so'] === 1) {
            $this->cu_xu_ly_loi(['Chi phí đã ghi sổ. Hãy bỏ ghi sổ trước khi sửa.'], '/chi-phi-bo-sung/' . $b['id']);
        }
        $v = $b;
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST + $b;
            [$du, $loi] = $this->doc(false, $b);
            if (!$loi && $this->nhap_so('phien_ban') !== (int) $b['phien_ban']) {
                $loi[] = 'Chứng từ vừa được người khác thay đổi. Hãy tải lại trang.';
            }
            if (!$loi) {
                $ok = CoSoDuLieu::thuc_thi('UPDATE chi_phi_bo_sung SET ngay = ?, ten_chi_phi = ?, so_tien = ?, cach_phan_bo = ?, ghi_chu = ?, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND phien_ban = ? AND da_ghi_so = 0 AND da_xoa = 0',
                    [$du['ngay'], $du['ten_chi_phi'], $du['so_tien'], $du['cach_phan_bo'], $du['ghi_chu'], (int) $b['id'], CongTyHienTai::bat_buoc(), (int) $b['phien_ban']]);
                if ($ok === 1) {
                    NhatKy::ghi('sua', 'chi_phi_bo_sung', (int) $b['id']);
                    Flash::thanh_cong('Đã lưu chi phí bổ sung.');
                    $this->chuyen_huong('/chi-phi-bo-sung/' . $b['id']);
                }
                $loi[] = 'Chứng từ vừa được người khác thay đổi. Hãy tải lại trang.';
            }
        }
        $this->hien('chi_phi_bo_sung/bieu_mau', ['tieu_de' => 'Sửa chi phí bổ sung ' . $b['so'], 'v' => $v, 'loi' => $loi, 'b' => $b, 'hoa_don' => ChiPhiBoSungMo::hoa_don_chon()]);
    }

    public function ghi_so(array $t): void
    {
        $mo = new ChiPhiBoSungMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $ct = CongTyHienTai::bat_buoc();
        try {
            CoSoDuLieu::giao_dich(function () use ($p, $ct): void {
                KhoaSo::bat_buoc((string) $p['ngay']);
                $hd = CoSoDuLieu::lay_mot('SELECT da_ghi_so, kho_id FROM hoa_don_nhan_hang WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0 FOR UPDATE', [(int) $p['hoa_don_id'], $ct]);
                if (!$hd || (int) $hd['da_ghi_so'] !== 1) {
                    throw new KhoLoi('Hóa đơn nhận hàng ' . $p['so_hoa_don'] . ' không còn ở trạng thái đã ghi sổ.');
                }
                if (CoSoDuLieu::thuc_thi('UPDATE chi_phi_bo_sung SET da_ghi_so = 1, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_ghi_so = 0 AND da_xoa = 0', [(int) $p['id'], $ct]) !== 1) {
                    throw new KhoLoi('Chứng từ này đã được ghi sổ.');
                }
                $pb = ChiPhiBoSungMo::phan_bo((int) $p['hoa_don_id'], (float) $p['so_tien'], (string) $p['cach_phan_bo']);
                if (!$pb) {
                    throw new KhoLoi('Hóa đơn nhận hàng không có mặt hàng là hàng hóa để phân bổ chi phí.');
                }
                foreach ($pb as $mh => $tien) {
                    $tang = KhoService::cong_gia_tri((int) $hd['kho_id'], (int) $mh, (float) $tien);
                    CoSoDuLieu::thuc_thi('INSERT INTO so_kho (cong_ty_id, kho_id, mat_hang_id, ngay, loai_chung_tu, chung_tu_id, so_luong, gia_von, nguoi_tao_id) VALUES (?, ?, ?, ?, ?, ?, 0, ?, ?)',
                        [$ct, (int) $hd['kho_id'], (int) $mh, $p['ngay'], 'chi_phi_bo_sung', (int) $p['id'], $tang, XacThuc::nguoi_dung()['id'] ?? null]);
                    CoSoDuLieu::thuc_thi('INSERT INTO chi_phi_bo_sung_dong (cong_ty_id, chi_phi_id, kho_id, mat_hang_id, so_tien, tang_gia_von) VALUES (?, ?, ?, ?, ?, ?)', [$ct, (int) $p['id'], (int) $hd['kho_id'], (int) $mh, $tien, $tang]);
                }
            });
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/chi-phi-bo-sung/' . $p['id']);
        }
        NhatKy::ghi('ghi_so', 'chi_phi_bo_sung', (int) $p['id'], null, ['so_tien' => $p['so_tien']]);
        Flash::thanh_cong('Đã ghi sổ: chi phí được cộng vào giá vốn hàng đang tồn.');
        $this->chuyen_huong('/chi-phi-bo-sung/' . $p['id']);
    }

    public function bo_ghi_so(array $t): void
    {
        $mo = new ChiPhiBoSungMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $ct = CongTyHienTai::bat_buoc();
        try {
            CoSoDuLieu::giao_dich(function () use ($mo, $p, $ct): void {
                KhoaSo::bat_buoc((string) $p['ngay']);
                if (CoSoDuLieu::thuc_thi('UPDATE chi_phi_bo_sung SET da_ghi_so = 0, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_ghi_so = 1 AND da_xoa = 0', [(int) $p['id'], $ct]) !== 1) {
                    throw new KhoLoi('Chứng từ này chưa ghi sổ.');
                }
                foreach ($mo->dong_cua((int) $p['id']) as $d) {
                    KhoService::tru_gia_tri((int) $d['kho_id'], (int) $d['mat_hang_id'], (float) $d['tang_gia_von']);
                }
                CoSoDuLieu::thuc_thi('DELETE FROM so_kho WHERE cong_ty_id = ? AND loai_chung_tu = ? AND chung_tu_id = ?', [$ct, 'chi_phi_bo_sung', (int) $p['id']]);
                CoSoDuLieu::thuc_thi('DELETE FROM chi_phi_bo_sung_dong WHERE chi_phi_id = ? AND cong_ty_id = ?', [(int) $p['id'], $ct]);
            });
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/chi-phi-bo-sung/' . $p['id']);
        }
        NhatKy::ghi('bo_ghi_so', 'chi_phi_bo_sung', (int) $p['id']);
        Flash::thanh_cong('Đã bỏ ghi sổ và rút lại phần chi phí khỏi giá vốn.');
        $this->chuyen_huong('/chi-phi-bo-sung/' . $p['id']);
    }

    public function xoa(array $t): void
    {
        $mo = new ChiPhiBoSungMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) $p['da_ghi_so'] === 1) {
            $this->cu_xu_ly_loi(['Chứng từ đã ghi sổ. Hãy bỏ ghi sổ trước khi xóa.'], '/chi-phi-bo-sung/' . $p['id']);
        }
        $mo->xoa((int) $p['id']);
        NhatKy::ghi('xoa', 'chi_phi_bo_sung', (int) $p['id'], ['so' => $p['so']]);
        Flash::thanh_cong('Đã xóa chi phí bổ sung ' . $p['so'] . '.');
        $this->chuyen_huong('/chi-phi-bo-sung');
    }

    /** @return array{0:array,1:string[]} */
    private function doc(bool $moi, ?array $b = null): array
    {
        $loi = [];
        $ngay = $this->nhap('ngay');
        if (!KiemTra::ngay($ngay)) {
            $loi[] = 'Ngày không hợp lệ.';
        }
        $ten = trim($this->nhap('ten_chi_phi'));
        if ($ten === '' || mb_strlen($ten) > 200) {
            $loi[] = 'Hãy nhập tên chi phí (tối đa 200 ký tự).';
        }
        $st = str_replace([',', ' '], '', $this->nhap('so_tien'));
        if (!is_numeric($st) || (float) $st <= 0 || (float) $st > 999999999999) {
            $loi[] = 'Số tiền phải lớn hơn 0.';
            $st = 0;
        }
        $cach = $this->nhap('cach_phan_bo');
        if (!isset(ChiPhiBoSungMo::CACH[$cach])) {
            $loi[] = 'Cách phân bổ không hợp lệ.';
            $cach = 'gia_tri';
        }
        $gc = trim($this->nhap('ghi_chu'));
        if (mb_strlen($gc) > 500) {
            $loi[] = 'Ghi chú tối đa 500 ký tự.';
        }
        $du = ['ngay' => $ngay, 'ten_chi_phi' => $ten, 'so_tien' => round((float) $st, 2), 'cach_phan_bo' => $cach, 'ghi_chu' => $gc ?: null];
        if ($moi) {
            $hd = array_values(array_filter(ChiPhiBoSungMo::hoa_don_chon(), fn(array $h): bool => (int) $h['id'] === $this->nhap_so('hoa_don_id')));
            if (!$hd) {
                $loi[] = 'Hãy chọn hóa đơn nhận hàng đã ghi sổ.';
            } else {
                $du['hoa_don_id'] = (int) $hd[0]['id'];
                $du['chi_nhanh_id'] = (int) $hd[0]['chi_nhanh_id'];
            }
        }
        return [$du, $loi];
    }
}

<?php
declare(strict_types=1);

final class LenhSanXuatController extends Controller
{
    public function ds(array $t): void
    {
        $mo = new LenhSanXuatMo();
        $f = ['q' => $this->nhap('q'), 'tt' => $this->nhap('tt'), 'dinh_muc' => $this->nhap_so('dinh_muc'), 'tu' => $this->nhap('tu'), 'den' => $this->nhap('den')];
        if ($this->nhap('xuat') === '1') {
            $this->xuat_excel('san_xuat.xuat', 'lenh_san_xuat', 'Lệnh sản xuất', ['Số', 'Ngày', 'Định mức', 'Thành phẩm', 'Số mẻ', 'Số lượng thành phẩm', 'Giá thành đơn vị', 'Trạng thái'],
                array_map(static fn(array $d): array => [$d['so'], $d['ngay'], $d['ten_dinh_muc'], $d['ten_thanh_pham'], (float) $d['so_me'], (float) $d['so_luong_tp'], $d['gia_thanh_don_vi'] !== null ? (float) $d['gia_thanh_don_vi'] : null, (int) $d['da_ghi_so'] ? 'Đã ghi sổ' : 'Nháp'], $mo->tim_kiem($f, 5000, 0)));
        }
        $pt = new PhanTrang($mo->dem_tim_kiem($f));
        $this->hien('lenh_san_xuat/ds', ['tieu_de' => 'Lệnh sản xuất', 'dong' => $mo->tim_kiem($f, $pt->kich_thuoc, $pt->lech), 'pt' => $pt, 'f' => $f, 'dinh_muc' => (new DinhMucMo())->tim_kiem([], 500, 0)]);
    }

    public function xem(array $t): void
    {
        $mo = new LenhSanXuatMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $this->hien('lenh_san_xuat/xem', ['tieu_de' => 'Lệnh ' . $p['so'], 'p' => $p, 'dong' => $mo->dong_cua((int) $p['id'])]);
    }

    public function tao_moi(array $t): void
    {
        $cn = PhamViDuLieu::chi_nhanh_duoc_dung();
        $v = ['ngay' => date('Y-m-d'), 'chi_nhanh_id' => $cn[0]['id'] ?? 0, 'so_me' => '1'];
        if (($dm = $this->nhap_so('dinh_muc_id')) > 0) {
            $v['dinh_muc_id'] = $dm;
        }
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            [$du, $dong, $loi] = $this->doc(null);
            if (!$loi) {
                $mo = new LenhSanXuatMo();
                $id = CoSoDuLieu::giao_dich(function () use ($mo, $du, $dong): int {
                    $id = $mo->tao($du + ['so' => DaySo::tiep_theo('lenh_san_xuat'), 'da_ghi_so' => 0]);
                    $mo->dat_dong($id, $dong);
                    return $id;
                });
                NhatKy::ghi('tao', 'lenh_san_xuat', $id);
                Flash::thanh_cong('Đã lưu lệnh sản xuất (nháp). Bấm "Ghi sổ" để xuất nguyên vật liệu và nhập thành phẩm.');
                $this->chuyen_huong('/lenh-san-xuat/' . $id);
            }
        }
        $this->bieu_mau('Thêm lệnh sản xuất', $v, $loi, null);
    }

    public function sua(array $t): void
    {
        $mo = new LenhSanXuatMo();
        $b = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) $b['da_ghi_so']) {
            $this->cu_xu_ly_loi(['Lệnh đã ghi sổ. Hãy bỏ ghi sổ trước khi sửa.'], '/lenh-san-xuat/' . $b['id']);
        }
        $v = $b;
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST + ['so' => $b['so']];
            [$du, $dong, $loi] = $this->doc($b);
            if (!$loi && $this->nhap_so('phien_ban') !== (int) $b['phien_ban']) {
                $loi[] = 'Lệnh vừa được người khác thay đổi. Hãy tải lại trang rồi sửa lại.';
            }
            if (!$loi) {
                $ok = CoSoDuLieu::giao_dich(function () use ($mo, $b, $du, $dong): bool {
                    if (CoSoDuLieu::thuc_thi('UPDATE lenh_san_xuat SET phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND phien_ban = ? AND da_ghi_so = 0 AND da_xoa = 0', [(int) $b['id'], CongTyHienTai::bat_buoc(), (int) $b['phien_ban']]) !== 1) {
                        return false;
                    }
                    $mo->cap_nhat((int) $b['id'], $du);
                    $mo->dat_dong((int) $b['id'], $dong);
                    return true;
                });
                if ($ok) {
                    NhatKy::ghi('sua', 'lenh_san_xuat', (int) $b['id']);
                    Flash::thanh_cong('Đã lưu lệnh.');
                    $this->chuyen_huong('/lenh-san-xuat/' . $b['id']);
                }
                $loi[] = 'Lệnh vừa được người khác thay đổi hoặc đã ghi sổ. Hãy tải lại trang.';
            }
        }
        $this->bieu_mau('Sửa lệnh ' . $b['so'], $v, $loi, $b);
    }

    /** Đọc form; nguyên vật liệu được tính từ định mức hiện tại × số mẻ rồi lưu lại làm công thức của lệnh. @return array{0:array,1:array,2:string[]} */
    private function doc(?array $b): array
    {
        $loi = [];
        $ct = CongTyHienTai::bat_buoc();
        $ngay = $this->nhap('ngay');
        if (!KiemTra::ngay($ngay)) {
            $loi[] = 'Ngày không hợp lệ.';
            $ngay = date('Y-m-d');
        } elseif ($ngay > date('Y-m-d')) {
            $loi[] = 'Ngày không được ở tương lai.';
        }
        $cn = $this->nhap_so('chi_nhanh_id');
        if (!in_array($cn, array_map(static fn(array $c): int => (int) $c['id'], PhamViDuLieu::chi_nhanh_duoc_dung()), true) && !($b && $cn === (int) $b['chi_nhanh_id'])) {
            $loi[] = 'Hãy chọn chi nhánh hợp lệ.';
        }
        $me = str_replace([',', ' '], '', $this->nhap('so_me'));
        if (!is_numeric($me) || (float) $me <= 0 || (float) $me > 999999) {
            $loi[] = 'Số mẻ phải lớn hơn 0.';
            $me = 1;
        }
        $nvl = $this->nhap_so('kho_nvl_id');
        $tpk = $this->nhap_so('kho_tp_id');
        foreach ([['kho nguyên vật liệu', $nvl], ['kho thành phẩm', $tpk]] as [$ten, $id]) {
            if ((int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM kho WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0 AND dang_hoat_dong = 1', [$id, $ct]) === 0) {
                $loi[] = "Hãy chọn $ten.";
            }
        }
        $dm = (new DinhMucMo())->tim_cho_man_hinh($this->nhap_so('dinh_muc_id'));
        $dong = [];
        $me = (float) $me;
        if (!$dm || (!(int) $dm['dang_hoat_dong'] && !($b && (int) $b['dinh_muc_id'] === (int) $dm['id']))) {
            $loi[] = 'Hãy chọn định mức đang sử dụng.';
            $dm = ['id' => 0, 'thanh_pham_id' => 0, 'so_luong_ra' => 0, 'chi_phi_khac' => 0];
        } else {
            foreach ((new DinhMucMo())->dong_cua((int) $dm['id']) as $l) {
                $dong[] = ['mat_hang_id' => (int) $l['mat_hang_id'], 'so_luong' => round((float) $l['so_luong'] * $me, 3)];
            }
            if (!$dong) {
                $loi[] = 'Định mức chưa có nguyên vật liệu.';
            }
        }
        $gc = trim($this->nhap('ghi_chu'));
        if (mb_strlen($gc) > 500) {
            $loi[] = 'Ghi chú tối đa 500 ký tự.';
        }
        $tp = round((float) $dm['so_luong_ra'] * $me, 3);
        if ($dm['id'] && $tp <= 0) {
            $loi[] = 'Số lượng thành phẩm quá nhỏ.';
        }
        return [['ngay' => $ngay, 'chi_nhanh_id' => $cn, 'dinh_muc_id' => (int) $dm['id'], 'so_me' => round($me, 3), 'thanh_pham_id' => (int) $dm['thanh_pham_id'], 'so_luong_tp' => $tp,
            'chi_phi_khac' => round((float) $dm['chi_phi_khac'] * $me, 2), 'kho_nvl_id' => $nvl, 'kho_tp_id' => $tpk, 'ghi_chu' => $gc ?: null], $dong, $loi];
    }

    private function bieu_mau(string $tieu_de, array $v, array $loi, ?array $b): void
    {
        $dm = (new DinhMucMo())->tim_kiem(['tt' => 'hoat_dong'], 500, 0);
        $this->hien('lenh_san_xuat/bieu_mau', ['tieu_de' => $tieu_de, 'v' => $v, 'loi' => $loi, 'b' => $b, 'chi_nhanh' => PhamViDuLieu::chi_nhanh_duoc_dung(), 'kho' => PhamViDuLieu::kho_hoat_dong(), 'dinh_muc' => $dm]);
    }

    public function ghi_so(array $t): void
    {
        $mo = new LenhSanXuatMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $ct = CongTyHienTai::bat_buoc();
        $gia_thanh = 0.0;
        try {
            CoSoDuLieu::giao_dich(function () use ($mo, $p, $ct, &$gia_thanh): void {
                KhoaSo::bat_buoc($p['ngay']);
                if (CoSoDuLieu::thuc_thi('UPDATE lenh_san_xuat SET da_ghi_so = 1, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_ghi_so = 0 AND da_xoa = 0', [(int) $p['id'], $ct]) !== 1) {
                    throw new KhoLoi('Lệnh này đã được ghi sổ.');
                }
                $nvl = [];
                foreach ($mo->dong_cua((int) $p['id']) as $l) {
                    $nvl[(int) $l['mat_hang_id']] = -(float) $l['so_luong'];
                }
                $gia = KhoService::ap_dung('san_xuat_nvl', (int) $p['id'], $p['ngay'], (int) $p['kho_nvl_id'], $nvl);
                $tong = (float) $p['chi_phi_khac'];
                foreach ($nvl as $mh => $sl) {
                    $tong += -$sl * (float) ($gia[$mh] ?? 0);
                }
                $sl_tp = (float) $p['so_luong_tp'];
                $gia_thanh = round($tong / $sl_tp, 4);
                KhoService::ap_dung('san_xuat_tp', (int) $p['id'], $p['ngay'], (int) $p['kho_tp_id'], [(int) $p['thanh_pham_id'] => $sl_tp], [(int) $p['thanh_pham_id'] => $gia_thanh]);
                CoSoDuLieu::thuc_thi('UPDATE lenh_san_xuat SET gia_thanh_don_vi = ? WHERE id = ? AND cong_ty_id = ?', [$gia_thanh, (int) $p['id'], $ct]);
            });
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/lenh-san-xuat/' . $p['id']);
        }
        NhatKy::ghi('ghi_so', 'lenh_san_xuat', (int) $p['id'], null, ['gia_thanh_don_vi' => $gia_thanh]);
        Flash::thanh_cong('Đã ghi sổ: xuất nguyên vật liệu, nhập ' . so_luong($p['so_luong_tp'], 3) . ' ' . $p['ten_thanh_pham'] . ' với giá thành ' . tien($gia_thanh) . '/đơn vị.');
        $this->chuyen_huong('/lenh-san-xuat/' . $p['id']);
    }

    public function bo_ghi_so(array $t): void
    {
        $p = (new LenhSanXuatMo())->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $ct = CongTyHienTai::bat_buoc();
        try {
            CoSoDuLieu::giao_dich(function () use ($p, $ct): void {
                KhoaSo::bat_buoc($p['ngay']);
                if (CoSoDuLieu::thuc_thi('UPDATE lenh_san_xuat SET da_ghi_so = 0, gia_thanh_don_vi = NULL, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_ghi_so = 1 AND da_xoa = 0', [(int) $p['id'], $ct]) !== 1) {
                    throw new KhoLoi('Lệnh này chưa ghi sổ.');
                }
                KhoService::hoan('san_xuat_tp', (int) $p['id']);
                KhoService::hoan('san_xuat_nvl', (int) $p['id']);
            });
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/lenh-san-xuat/' . $p['id']);
        }
        NhatKy::ghi('bo_ghi_so', 'lenh_san_xuat', (int) $p['id']);
        Flash::thanh_cong('Đã bỏ ghi sổ, nguyên vật liệu được trả lại kho và thành phẩm được rút khỏi kho.');
        $this->chuyen_huong('/lenh-san-xuat/' . $p['id']);
    }

    public function xoa(array $t): void
    {
        $mo = new LenhSanXuatMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) $p['da_ghi_so']) {
            $this->cu_xu_ly_loi(['Lệnh đã ghi sổ. Hãy bỏ ghi sổ trước khi xóa.'], '/lenh-san-xuat/' . $p['id']);
        }
        $mo->xoa((int) $p['id']);
        NhatKy::ghi('xoa', 'lenh_san_xuat', (int) $p['id'], ['so' => $p['so']]);
        Flash::thanh_cong('Đã xóa lệnh ' . $p['so'] . '.');
        $this->chuyen_huong('/lenh-san-xuat');
    }
}

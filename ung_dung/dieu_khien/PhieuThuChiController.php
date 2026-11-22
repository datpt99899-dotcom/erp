<?php
declare(strict_types=1);

final class PhieuThuChiController extends Controller
{
    private const DON_THU_DUOC = ['dang_xu_ly', 'da_san_xuat_xong', 'da_giao_hang', 'hoan_tat'];
    private const DON_TRA_DUOC = ['dang_xu_ly', 'da_nhan_hang', 'hoan_tat'];

    public function ds(array $t): void
    {
        $mo = new PhieuThuChiMo();
        $f = ['q' => $this->nhap('q'), 'loai' => $this->nhap('loai'), 'quy' => $this->nhap_so('quy'), 'tt' => $this->nhap('tt'), 'tu' => $this->nhap('tu'), 'den' => $this->nhap('den'),
              'doi_tac' => $this->nhap_so('doi_tac'), 'don_hang' => $this->nhap_so('don_hang'), 'don_dat_ncc' => $this->nhap_so('don_dat_ncc'), 'nhom' => $this->nhap('nhom')];
        if ($this->nhap('xuat') === '1') {
            $this->xuat_excel('phieu_thu_chi.xuat', 'phieu_thu_chi', 'Phiếu thu chi', ['Số', 'Ngày', 'Loại', 'Quỹ', 'Đối tác', 'Đơn', 'Lý do', 'Số tiền', 'Nhóm công nợ', 'Diễn giải', 'Trạng thái'],
                array_map(static fn(array $d): array => [$d['so'], $d['ngay'], $d['loai'] === 'thu' ? 'Thu' : 'Chi', $d['ten_quy'], $d['ten_doi_tac'], $d['so_don'], $d['ten_ly_do'], (float) $d['so_tien'],
                    $d['nhom_cong_no'] === 'nha_cung_cap' ? 'Nhà cung cấp' : 'Khách hàng', $d['dien_giai'], (int) $d['da_ghi_so'] ? 'Đã ghi sổ' : 'Nháp'], $mo->tim_kiem($f, 5000, 0)));
        }
        $pt = new PhanTrang($mo->dem_tim_kiem($f));
        $this->hien('phieu_thu_chi/ds', ['tieu_de' => 'Phiếu thu, phiếu chi', 'dong' => $mo->tim_kiem($f, $pt->kich_thuoc, $pt->lech), 'pt' => $pt, 'f' => $f,
            'tong' => $mo->tong_loc($f), 'quy' => $mo->cac_quy()]);
    }

    public function xem(array $t): void
    {
        $p = (new PhieuThuChiMo())->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $this->hien('phieu_thu_chi/xem', ['tieu_de' => 'Phiếu ' . $p['so'], 'p' => $p]);
    }

    public function tao_moi(array $t): void
    {
        $loai = $this->nhap('loai') === 'chi' ? 'chi' : 'thu';
        $v = ['loai' => $loai, 'ngay' => date('Y-m-d')];
        $cn = PhamViDuLieu::chi_nhanh_duoc_dung();
        $v['chi_nhanh_id'] = $cn[0]['id'] ?? 0;
        $don_goc = $this->nhap_so('don_hang_id');
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && $don_goc > 0 && ($d = (new DonHangKhachMo())->tim_cho_man_hinh($don_goc)) && in_array($d['trang_thai'], self::DON_THU_DUOC, true)) {
            $con = round((float) $d['tong_thanh_toan'] - (float) $d['tong_tra_lai'] - (new DonHangKhachMo())->da_thu($don_goc), 2);
            $v += ['don_hang_id' => $don_goc, 'so_don' => $d['so'], 'doi_tac_id' => (int) $d['khach_hang_id'], 'ten_doi_tac' => $d['ten_khach'], 'so_tien' => $con > 0 ? $con : '',
                   'chi_nhanh_id' => (int) $d['chi_nhanh_id'], 'dien_giai' => 'Thu tiền đơn ' . $d['so']];
            if (!empty($d['tien_te_id']) && $con > 0 && (float) $d['ty_gia'] > 0) {
                $v += ['tien_te_id' => (int) $d['tien_te_id'], 'ty_gia' => (float) $d['ty_gia'], 'so_tien_ngoai_te' => round($con / (float) $d['ty_gia'], 2)];
            }
            if ($con < -0.004) {
                $v['loai'] = $loai = 'chi';
                $v['so_tien'] = -$con;
                $v['dien_giai'] = 'Hoàn tiền hàng trả lại đơn ' . $d['so'];
            }
        }
        $ncc_goc = $this->nhap_so('don_dat_ncc_id');
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && $ncc_goc > 0 && ($d = (new DonDatNccMo())->tim_cho_man_hinh($ncc_goc)) && in_array($d['trang_thai'], self::DON_TRA_DUOC, true)) {
            $con = round((float) $d['tong_thanh_toan'] - (float) $d['tong_tra_lai'] - (new DonDatNccMo())->da_tra($ncc_goc), 2);
            $v = ['loai' => 'chi', 'ngay' => date('Y-m-d'), 'don_dat_ncc_id' => $ncc_goc, 'so_don' => $d['so'], 'doi_tac_id' => (int) $d['nha_cung_cap_id'], 'ten_doi_tac' => $d['ten_ncc'],
                  'so_tien' => $con > 0 ? $con : '', 'chi_nhanh_id' => (int) $d['chi_nhanh_id'], 'dien_giai' => 'Trả tiền đơn đặt ' . $d['so'], 'nhom_cong_no' => 'nha_cung_cap'];
            if (!empty($d['tien_te_id']) && $con > 0 && (float) $d['ty_gia'] > 0) {
                $v += ['tien_te_id' => (int) $d['tien_te_id'], 'ty_gia' => (float) $d['ty_gia'], 'so_tien_ngoai_te' => round($con / (float) $d['ty_gia'], 2)];
            }
            $loai = 'chi';
            if ($con < -0.004) {
                $v['loai'] = $loai = 'thu';
                $v['so_tien'] = -$con;
                $v['dien_giai'] = 'NCC hoàn tiền hàng trả lại đơn đặt ' . $d['so'];
            }
        }
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            $loai = $this->nhap('loai') === 'chi' ? 'chi' : 'thu';
            [$du, $loi] = $this->doc(null, $loai);
            if (!$loi) {
                $mo = new PhieuThuChiMo();
                $id = CoSoDuLieu::giao_dich(fn(): int => $mo->tao($du + ['so' => DaySo::tiep_theo($loai === 'thu' ? 'phieu_thu' : 'phieu_chi'), 'loai' => $loai, 'da_ghi_so' => 0]));
                NhatKy::ghi('tao', 'phieu_thu_chi', $id, null, ['loai' => $loai, 'so_tien' => $du['so_tien']]);
                Flash::thanh_cong('Đã lưu phiếu (nháp). Bấm "Ghi sổ" để cập nhật quỹ và công nợ.');
                $this->chuyen_huong('/phieu-thu-chi/' . $id);
            }
        }
        $this->bieu_mau($loai === 'thu' ? 'Thêm phiếu thu' : 'Thêm phiếu chi', $v, $loi, null, $loai);
    }

    public function sua(array $t): void
    {
        $mo = new PhieuThuChiMo();
        $b = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) $b['da_ghi_so']) {
            $this->cu_xu_ly_loi(['Phiếu đã ghi sổ. Hãy bỏ ghi sổ trước khi sửa.'], '/phieu-thu-chi/' . $b['id']);
        }
        $v = $b;
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST + ['so' => $b['so'], 'loai' => $b['loai']];
            [$du, $loi] = $this->doc($b, $b['loai']);
            if (!$loi && $this->nhap_so('phien_ban') !== (int) $b['phien_ban']) {
                $loi[] = 'Phiếu vừa được người khác thay đổi. Hãy tải lại trang rồi sửa lại.';
            }
            if (!$loi) {
                $ok = CoSoDuLieu::giao_dich(function () use ($mo, $b, $du): bool {
                    $n = CoSoDuLieu::thuc_thi('UPDATE phieu_thu_chi SET phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND phien_ban = ? AND da_ghi_so = 0 AND da_xoa = 0',
                        [(int) $b['id'], CongTyHienTai::bat_buoc(), (int) $b['phien_ban']]);
                    if ($n !== 1) {
                        return false;
                    }
                    $mo->cap_nhat((int) $b['id'], $du);
                    return true;
                });
                if ($ok) {
                    NhatKy::ghi('sua', 'phieu_thu_chi', (int) $b['id'], ['so_tien' => $b['so_tien']], ['so_tien' => $du['so_tien']]);
                    Flash::thanh_cong('Đã lưu phiếu.');
                    $this->chuyen_huong('/phieu-thu-chi/' . $b['id']);
                }
                $loi[] = 'Phiếu vừa được người khác thay đổi hoặc đã ghi sổ. Hãy tải lại trang.';
            }
        }
        $this->bieu_mau('Sửa phiếu ' . $b['so'], $v, $loi, $b, $b['loai']);
    }

    /** @return array{0:array,1:string[]} */
    private function doc(?array $b, string $loai): array
    {
        $loi = [];
        $ct = CongTyHienTai::bat_buoc();
        $ngay = $this->nhap('ngay');
        if (!KiemTra::ngay($ngay)) {
            $loi[] = 'Ngày phiếu không hợp lệ.';
            $ngay = date('Y-m-d');
        } elseif ($ngay > date('Y-m-d')) {
            $loi[] = 'Ngày phiếu không được ở tương lai.';
        }
        $cn = $this->nhap_so('chi_nhanh_id');
        if (!in_array($cn, array_map(static fn(array $c): int => (int) $c['id'], PhamViDuLieu::chi_nhanh_duoc_dung()), true) && !($b && $cn === (int) $b['chi_nhanh_id'])) {
            $loi[] = 'Hãy chọn chi nhánh hợp lệ.';
        }
        $quy = $this->nhap_so('tai_khoan_id');
        if ((int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM tai_khoan_quy WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0 AND dang_hoat_dong = 1', [$quy, $ct]) === 0) {
            $loi[] = 'Hãy chọn tài khoản quỹ.';
        }
        $ld = $this->nhap_so('ly_do_id');
        if ($ld > 0 && (int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM ly_do_thu_chi WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0 AND loai = ?', [$ld, $ct, $loai]) === 0) {
            $loi[] = 'Lý do không phù hợp với loại phiếu.';
            $ld = 0;
        }
        [$tt, $tg, $loi_tt] = TyGia::doc_tu_form($this->nhap('tien_te_id'), $this->nhap('ty_gia'));
        $st = str_replace([',', ' '], '', $this->nhap('so_tien'));
        if (!$tt && (!is_numeric($st) || (float) $st <= 0 || (float) $st > 999999999999)) {
            $loi[] = 'Số tiền phải lớn hơn 0.';
            $st = '0';
        }
        $st = round((float) $st, 2);
        $loi = array_merge($loi, $loi_tt);
        $ngoai = null;
        if ($tt) {
            $nt = NhapDuLieu::chuan_so($this->nhap('so_tien_ngoai_te'));
            if (!is_numeric($nt) || (float) $nt <= 0 || (float) $nt > 999999999999) {
                $loi[] = 'Số tiền ngoại tệ phải lớn hơn 0.';
                $nt = '0';
            }
            $ngoai = round((float) $nt, 4);
            $st = round($ngoai * $tg, 2);
        }
        $dt = $this->nhap_so('doi_tac_id');
        $don = $this->nhap_so('don_hang_id');
        $dncc = $this->nhap_so('don_dat_ncc_id');
        $nhom = $this->nhap('nhom_cong_no') === 'nha_cung_cap' ? 'nha_cung_cap' : 'khach_hang';
        if ($b) {
            $nhom = $b['nhom_cong_no'];
        }
        if ($don > 0 && $dncc > 0) {
            $loi[] = 'Một phiếu chỉ gắn với một đơn.';
            $dncc = 0;
        }
        if ($dncc > 0) {
            $dn = (new DonDatNccMo())->tim_cho_man_hinh($dncc);
            if (!$dn || !in_array($dn['trang_thai'], self::DON_TRA_DUOC, true)) {
                $loi[] = 'Đơn đặt NCC không hợp lệ hoặc chưa được xác nhận.';
                $dncc = 0;
            } else {
                $dt = (int) $dn['nha_cung_cap_id'];
                $nhom = 'nha_cung_cap';
            }
        } elseif ($don > 0) {
            $nhom = 'khach_hang';
        }
        if ($don > 0) {
            $d = (new DonHangKhachMo())->tim_cho_man_hinh($don);
            if (!$d || !in_array($d['trang_thai'], self::DON_THU_DUOC, true)) {
                $loi[] = 'Đơn hàng không hợp lệ hoặc chưa được xác nhận.';
                $don = 0;
            } else {
                $dt = (int) $d['khach_hang_id'];
            }
        }
        // Công nợ ghi theo tỷ giá của đơn khi cùng loại ngoại tệ; chênh với số tiền thực vào/ra quỹ là chênh lệch tỷ giá.
        $cong_no = $st;
        $don_tt = $d['tien_te_id'] ?? ($dn['tien_te_id'] ?? null);
        $don_tg = (float) ($d['ty_gia'] ?? ($dn['ty_gia'] ?? 1));
        if ($tt && $ngoai !== null && $don_tt && (int) $don_tt === $tt && $don_tg > 0 && ($don > 0 || $dncc > 0)) {
            $cong_no = round($ngoai * $don_tg, 2);
        }
        if ($dt > 0 && !(new DoiTacMo())->tim_cho_man_hinh($dt, 'tat_ca')) {
            $loi[] = 'Đối tác không hợp lệ.';
            $dt = 0;
        }
        if ($loai === 'thu' && $dt === 0 && $don === 0 && !$loi && $ld > 0 && CoSoDuLieu::lay_gia_tri('SELECT nhom FROM ly_do_thu_chi WHERE id = ? AND cong_ty_id = ?', [$ld, $ct]) === 'thu_tien_hang') {
            $loi[] = 'Thu tiền hàng cần chọn khách hàng.';
        }
        return [['ngay' => $ngay, 'chi_nhanh_id' => $cn, 'tai_khoan_id' => $quy, 'doi_tac_id' => $dt > 0 ? $dt : null, 'don_hang_id' => $don > 0 ? $don : null, 'don_dat_ncc_id' => $dncc > 0 ? $dncc : null, 'nhom_cong_no' => $nhom,
                 'ly_do_id' => $ld > 0 ? $ld : null, 'so_tien' => $st, 'tien_te_id' => $tt, 'ty_gia' => $tt ? $tg : 1.0, 'so_tien_ngoai_te' => $ngoai, 'so_tien_cong_no' => $cong_no, 'dien_giai' => $this->nhap('dien_giai') ?: null], $loi];
    }

    private function bieu_mau(string $tieu_de, array $v, array $loi, ?array $b, string $loai): void
    {
        if (!empty($v['doi_tac_id']) && empty($v['ten_doi_tac']) && ($dt = (new DoiTacMo())->tim_cho_man_hinh((int) $v['doi_tac_id'], 'tat_ca'))) {
            $v['ten_doi_tac'] = $dt['ten'];
        }
        if (!empty($v['don_hang_id']) && empty($v['so_don']) && ($d = (new DonHangKhachMo())->tim_cho_man_hinh((int) $v['don_hang_id']))) {
            $v['so_don'] = $d['so'];
        }
        if (!empty($v['don_dat_ncc_id']) && empty($v['so_don']) && ($d = (new DonDatNccMo())->tim_cho_man_hinh((int) $v['don_dat_ncc_id']))) {
            $v['so_don'] = $d['so'];
        }
        $this->hien('phieu_thu_chi/bieu_mau', ['tien_te' => TyGia::ds_tien_te(), 'tieu_de' => $tieu_de, 'v' => $v, 'loi' => $loi, 'b' => $b, 'loai' => $loai, 'chi_nhanh' => PhamViDuLieu::chi_nhanh_duoc_dung(),
            'quy' => array_values(array_filter((new PhieuThuChiMo())->cac_quy(), static fn(array $q): bool => (int) $q['dang_hoat_dong'] === 1)),
            'ly_do' => CoSoDuLieu::lay_tat_ca('SELECT id, ten FROM ly_do_thu_chi WHERE cong_ty_id = ? AND da_xoa = 0 AND dang_hoat_dong = 1 AND loai = ? ORDER BY thu_tu, ten', [CongTyHienTai::bat_buoc(), $loai])]);
    }

    /** Kiểm tra ràng buộc sau khi thay đổi sổ: quỹ không âm, đơn không thu quá/âm. @throws KhoLoi */
    private function kiem_tra_sau(array $p, PhieuThuChiMo $mo): void
    {
        $so_du = $mo->so_du_quy((int) $p['tai_khoan_id']);
        if ($so_du < -0.004) {
            throw new KhoLoi('Số dư quỹ "' . $p['ten_quy'] . '" không đủ (sau thao tác sẽ âm ' . tien(-$so_du, false) . ').');
        }
        if ($p['don_dat_ncc_id']) {
            $dn = new DonDatNccMo();
            $tong = (float) CoSoDuLieu::lay_gia_tri('SELECT tong_thanh_toan - tong_tra_lai FROM don_dat_ncc WHERE id = ? AND cong_ty_id = ?', [(int) $p['don_dat_ncc_id'], CongTyHienTai::bat_buoc()]);
            $da = $dn->da_tra((int) $p['don_dat_ncc_id']);
            if ($p['loai'] === 'chi' && $da > $tong + 0.004) {
                throw new KhoLoi('Số đã trả vượt tổng giá trị đơn đặt ' . $p['so_don'] . ' (' . tien($tong, false) . ').');
            }
            if ($da < -0.004) {
                throw new KhoLoi('Số hoàn tiền vượt số đã trả của đơn đặt ' . $p['so_don'] . '.');
            }
        }
        if ($p['don_hang_id']) {
            $dh = new DonHangKhachMo();
            $tong = (float) CoSoDuLieu::lay_gia_tri('SELECT tong_thanh_toan - tong_tra_lai FROM don_hang_khach WHERE id = ? AND cong_ty_id = ?', [(int) $p['don_hang_id'], CongTyHienTai::bat_buoc()]);
            $da = $dh->da_thu((int) $p['don_hang_id']);
            if ($p['loai'] === 'thu' && $da > $tong + 0.004) {
                throw new KhoLoi('Số đã thu vượt tổng giá trị đơn ' . $p['so_don'] . ' (' . tien($tong, false) . ').');
            }
            if ($da < -0.004) {
                throw new KhoLoi('Số hoàn tiền vượt số đã thu của đơn ' . $p['so_don'] . '.');
            }
        }
    }

    /** Khóa quỹ và đơn liên quan rồi chạy $viec trong cùng một giao dịch. */
    private function thao_tac(array $p, callable $viec): void
    {
        $ct = CongTyHienTai::bat_buoc();
        $mo = new PhieuThuChiMo();
        CoSoDuLieu::giao_dich(function () use ($p, $viec, $ct, $mo): void {
            CoSoDuLieu::lay_mot('SELECT id FROM tai_khoan_quy WHERE id = ? AND cong_ty_id = ? FOR UPDATE', [(int) $p['tai_khoan_id'], $ct]);
            if ($p['don_hang_id']) {
                CoSoDuLieu::lay_mot('SELECT id FROM don_hang_khach WHERE id = ? AND cong_ty_id = ? FOR UPDATE', [(int) $p['don_hang_id'], $ct]);
            }
            if ($p['don_dat_ncc_id']) {
                CoSoDuLieu::lay_mot('SELECT id FROM don_dat_ncc WHERE id = ? AND cong_ty_id = ? FOR UPDATE', [(int) $p['don_dat_ncc_id'], $ct]);
            }
            $viec();
            $this->kiem_tra_sau($p, $mo);
            if ($p['don_hang_id']) {
                (new DonHangKhachMo())->tinh_lai_thanh_toan((int) $p['don_hang_id']);
            }
            if ($p['don_dat_ncc_id']) {
                (new DonDatNccMo())->tinh_lai_thanh_toan((int) $p['don_dat_ncc_id']);
            }
        });
    }

    public function ghi_so(array $t): void
    {
        $p = (new PhieuThuChiMo())->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        try {
            $this->thao_tac($p, function () use ($p): void {
                if ($p['don_dat_ncc_id']) {
                    $st = CoSoDuLieu::lay_gia_tri('SELECT trang_thai FROM don_dat_ncc WHERE id = ? AND cong_ty_id = ?', [(int) $p['don_dat_ncc_id'], CongTyHienTai::bat_buoc()]);
                    if (!in_array($st, self::DON_TRA_DUOC, true)) {
                        throw new KhoLoi('Đơn đặt NCC không còn ở trạng thái cho phép trả tiền.');
                    }
                }
                if ($p['don_hang_id']) {
                    $st = CoSoDuLieu::lay_gia_tri('SELECT trang_thai FROM don_hang_khach WHERE id = ? AND cong_ty_id = ?', [(int) $p['don_hang_id'], CongTyHienTai::bat_buoc()]);
                    if (!in_array($st, self::DON_THU_DUOC, true)) {
                        throw new KhoLoi('Đơn hàng không còn ở trạng thái cho phép thu tiền.');
                    }
                }
                KhoaSo::bat_buoc($p['ngay']);
                if (CoSoDuLieu::thuc_thi('UPDATE phieu_thu_chi SET da_ghi_so = 1, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_ghi_so = 0 AND da_xoa = 0', [(int) $p['id'], CongTyHienTai::bat_buoc()]) !== 1) {
                    throw new KhoLoi('Phiếu này đã được ghi sổ.');
                }
            });
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/phieu-thu-chi/' . $p['id']);
        }
        NhatKy::ghi('ghi_so', 'phieu_thu_chi', (int) $p['id']);
        Flash::thanh_cong('Đã ghi sổ: quỹ và công nợ đã cập nhật.');
        $this->chuyen_huong('/phieu-thu-chi/' . $p['id']);
    }

    public function bo_ghi_so(array $t): void
    {
        $p = (new PhieuThuChiMo())->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        try {
            $this->thao_tac($p, function () use ($p): void {
                KhoaSo::bat_buoc($p['ngay']);
                if (CoSoDuLieu::thuc_thi('UPDATE phieu_thu_chi SET da_ghi_so = 0, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_ghi_so = 1 AND da_xoa = 0', [(int) $p['id'], CongTyHienTai::bat_buoc()]) !== 1) {
                    throw new KhoLoi('Phiếu này chưa ghi sổ.');
                }
            });
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/phieu-thu-chi/' . $p['id']);
        }
        NhatKy::ghi('bo_ghi_so', 'phieu_thu_chi', (int) $p['id']);
        Flash::thanh_cong('Đã bỏ ghi sổ: quỹ và công nợ đã hoàn lại.');
        $this->chuyen_huong('/phieu-thu-chi/' . $p['id']);
    }

    public function xoa(array $t): void
    {
        $mo = new PhieuThuChiMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) $p['da_ghi_so']) {
            $this->cu_xu_ly_loi(['Phiếu đã ghi sổ. Hãy bỏ ghi sổ trước khi xóa.'], '/phieu-thu-chi/' . $p['id']);
        }
        $mo->xoa((int) $p['id']);
        NhatKy::ghi('xoa', 'phieu_thu_chi', (int) $p['id'], ['so' => $p['so']]);
        Flash::thanh_cong('Đã xóa phiếu ' . $p['so'] . '.');
        $this->chuyen_huong('/phieu-thu-chi');
    }
}

<?php
declare(strict_types=1);

final class BangLuongController extends Controller
{
    public function ds(array $t): void
    {
        $mo = new BangLuongMo();
        $f = ['nam' => $this->nhap_so('nam'), 'tt' => $this->nhap('tt'), 'chi_nhanh' => $this->nhap_so('chi_nhanh')];
        $pt = new PhanTrang($mo->dem_tim_kiem($f));
        $this->hien('bang_luong/ds', ['tieu_de' => 'Bảng lương', 'dong' => $mo->tim_kiem($f, $pt->kich_thuoc, $pt->lech), 'pt' => $pt, 'f' => $f, 'chi_nhanh' => PhamViDuLieu::chi_nhanh_duoc_dung()]);
    }

    public function phieu_luong(array $t): void
    {
        $mo = new BangLuongMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $dong = ctype_digit((string) $t['dong']) ? (int) $t['dong'] : 0;
        $d = null;
        foreach ($mo->dong_cua((int) $p['id']) as $x) {
            if ((int) $x['id'] === $dong) {
                $d = $x;
            }
        }
        if (!$d) {
            $this->khong_tim_thay();
        }
        $ct = CoSoDuLieu::lay_mot('SELECT ten, ten_hien_thi, ma_so_thue, dia_chi, dien_thoai FROM cong_ty WHERE id = ?', [CongTyHienTai::bat_buoc()]) ?? [];
        $dau = sprintf('%04d-%02d-01', (int) $p['nam'], (int) $p['thang']);
        $cc = ChamCong::tong_hop($dau, date('Y-m-t', strtotime($dau)))[(int) $d['nhan_vien_id']] ?? null;
        $this->hien('bang_luong/phieu_luong', ['tieu_de' => 'Phiếu lương ' . $d['ho_ten'], 'p' => $p, 'd' => $d, 'ct' => $ct, 'cc' => $cc], 'in');
    }

    public function xem(array $t): void
    {
        $mo = new BangLuongMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ($this->nhap('xuat') === '1') {
            $this->xuat_excel('tien_luong.xuat', 'bang_luong_' . $p['nam'] . '_' . $p['thang'], 'Bảng lương', ['Mã', 'Họ tên', 'Ngày công', 'Lương theo công', 'Phụ cấp', 'Thưởng', 'Tổng thu nhập', 'Bảo hiểm', 'Thuế TNCN', 'Khấu trừ khác', 'Thực lĩnh'],
                array_map(static fn(array $d): array => [$d['ma_nv'], $d['ho_ten'], (float) $d['ngay_cong'], (float) $d['luong_theo_cong'], (float) $d['phu_cap'], (float) $d['thuong'], (float) $d['tong_thu_nhap'], (float) $d['bh_nv'], (float) $d['thue_tncn'], (float) $d['khau_tru_khac'], (float) $d['thuc_linh']], $mo->dong_cua((int) $p['id'])));
        }
        $this->hien('bang_luong/xem', ['tieu_de' => 'Bảng lương ' . $p['so'], 'p' => $p, 'dong' => $mo->dong_cua((int) $p['id']),
            'quy' => array_values(array_filter((new PhieuThuChiMo())->cac_quy(), static fn(array $q): bool => (int) $q['dang_hoat_dong'] === 1))]);
    }

    public function tao_moi(array $t): void
    {
        $v = ['nam' => (int) date('Y'), 'thang' => (int) date('n'), 'chi_nhanh_id' => (PhamViDuLieu::chi_nhanh_duoc_dung()[0]['id'] ?? 0)];
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            $nam = $this->nhap_so('nam');
            $thang = $this->nhap_so('thang');
            $cn = $this->nhap_so('chi_nhanh_id');
            $gc = trim($this->nhap('ghi_chu'));
            $mo = new BangLuongMo();
            if ($nam < 2000 || $nam > 2100 || $thang < 1 || $thang > 12) {
                $loi[] = 'Tháng hoặc năm không hợp lệ.';
            }
            if (!in_array($cn, array_map('intval', array_column(PhamViDuLieu::chi_nhanh_duoc_dung(), 'id')), true)) {
                $loi[] = 'Chi nhánh không hợp lệ.';
            }
            if (mb_strlen($gc) > 500) {
                $loi[] = 'Ghi chú tối đa 500 ký tự.';
            }
            if (!$loi && $mo->da_co($cn, $nam, $thang)) {
                $loi[] = "Chi nhánh này đã có bảng lương tháng $thang/$nam.";
            }
            $nv = $loi ? [] : (new NhanVienMo())->dang_lam_cua_chi_nhanh($cn);
            if (!$loi && !$nv) {
                $loi[] = 'Chi nhánh chưa có nhân viên đang làm.';
            }
            if (!$loi) {
                $ts = BangLuongMo::thong_so();
                $dau_thang = sprintf('%04d-%02d-01', $nam, $thang);
                $cc = ChamCong::tong_hop($dau_thang, date('Y-m-t', strtotime($dau_thang)));
                $id = CoSoDuLieu::giao_dich(function () use ($mo, $nam, $thang, $cn, $gc, $ts, $nv, $cc): int {
                    $id = $mo->tao(['so' => DaySo::tiep_theo('bang_luong'), 'nam' => $nam, 'thang' => $thang, 'chi_nhanh_id' => $cn, 'ngay_cong_chuan' => $ts['ngay_cong_chuan'], 'giam_tru_ban_than' => $ts['giam_tru_ban_than'],
                        'giam_tru_phu_thuoc' => $ts['giam_tru_phu_thuoc'], 'ty_le_bh' => $ts['ty_le_bh'], 'tran_bh' => $ts['tran_bh'], 'ghi_chu' => $gc ?: null, 'da_ghi_so' => 0]);
                    foreach ($nv as $i => $n) {
                        $c = $cc[(int) $n['id']] ?? null; // có chấm công thì lấy công thực tế và tiền tăng ca vào cột thưởng
                        CoSoDuLieu::thuc_thi('INSERT INTO bang_luong_dong (cong_ty_id, bang_luong_id, so_dong, nhan_vien_id, ma_nv, ho_ten, so_nguoi_phu_thuoc, dong_bao_hiem, luong_co_ban, phu_cap, ngay_cong, thuong)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [CongTyHienTai::bat_buoc(), $id, $i + 1, (int) $n['id'], $n['ma'], $n['ho_ten'], (int) $n['so_nguoi_phu_thuoc'], (int) $n['dong_bao_hiem'], $n['luong_co_ban'], $n['phu_cap'],
                            $c ? $c['cong'] : $ts['ngay_cong_chuan'], $c ? ChamCong::tien_tang_ca((float) $n['luong_co_ban'], (float) $ts['ngay_cong_chuan'], $c['tang_ca']) : 0]);
                    }
                    $mo->tinh_lai($mo->tim_cho_man_hinh($id));
                    return $id;
                });
                NhatKy::ghi('tao', 'bang_luong', $id, null, ['ky' => "$thang/$nam", 'so_nv' => count($nv)]);
                Flash::thanh_cong('Đã tạo bảng lương (nháp) cho ' . count($nv) . ' nhân viên. Ngày công và tiền tăng ca lấy từ chấm công (nhân viên chưa chấm công được tính đủ công chuẩn). Kiểm tra lại, nhập thêm thưởng, khấu trừ rồi ghi sổ.');
                $this->chuyen_huong('/bang-luong/' . $id . '/sua');
            }
        }
        $this->hien('bang_luong/tao_moi', ['tieu_de' => 'Thêm bảng lương', 'v' => $v, 'loi' => $loi, 'chi_nhanh' => PhamViDuLieu::chi_nhanh_duoc_dung()]);
    }

    public function sua(array $t): void
    {
        $mo = new BangLuongMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) $p['da_ghi_so']) {
            $this->cu_xu_ly_loi(['Bảng lương đã ghi sổ. Hãy bỏ ghi sổ trước khi sửa.'], '/bang-luong/' . $p['id']);
        }
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nhap = [];
            $so = static fn(mixed $x): string => str_replace([',', ' '], '', (string) $x);
            foreach ($mo->dong_cua((int) $p['id']) as $d) {
                $r = $_POST['dong'][$d['id']] ?? [];
                $c = $so($r['ngay_cong'] ?? $d['ngay_cong']);
                $th = $so($r['thuong'] ?? '0') ?: '0';
                $kt = $so($r['khau_tru_khac'] ?? '0') ?: '0';
                if (!is_numeric($c) || (float) $c < 0 || (float) $c > 31 || !is_numeric($th) || (float) $th < 0 || (float) $th > 999999999999 || !is_numeric($kt) || (float) $kt < 0 || (float) $kt > 999999999999) {
                    $loi[] = 'Dòng "' . $d['ho_ten'] . '": ngày công (0–31), thưởng và khấu trừ phải là số không âm.';
                    continue;
                }
                $nhap[(int) $d['id']] = [(float) $c, (float) $th, (float) $kt];
            }
            $gc = trim($this->nhap('ghi_chu'));
            if (mb_strlen($gc) > 500) {
                $loi[] = 'Ghi chú tối đa 500 ký tự.';
            }
            if (!$loi && $this->nhap_so('phien_ban') !== (int) $p['phien_ban']) {
                $loi[] = 'Bảng lương vừa được người khác thay đổi. Hãy tải lại trang rồi sửa lại.';
            }
            if (!$loi) {
                $ok = CoSoDuLieu::giao_dich(function () use ($mo, $p, $nhap, $gc): bool {
                    if (CoSoDuLieu::thuc_thi('UPDATE bang_luong SET ghi_chu = ?, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND phien_ban = ? AND da_ghi_so = 0 AND da_xoa = 0', [$gc ?: null, (int) $p['id'], CongTyHienTai::bat_buoc(), (int) $p['phien_ban']]) !== 1) {
                        return false;
                    }
                    $mo->tinh_lai($p, $nhap);
                    return true;
                });
                if ($ok) {
                    NhatKy::ghi('sua', 'bang_luong', (int) $p['id']);
                    Flash::thanh_cong('Đã lưu và tính lại bảng lương.');
                    $this->chuyen_huong('/bang-luong/' . $p['id']);
                }
                $loi[] = 'Bảng lương vừa được người khác thay đổi hoặc đã ghi sổ. Hãy tải lại trang.';
            }
        }
        $this->hien('bang_luong/sua', ['tieu_de' => 'Sửa bảng lương ' . $p['so'], 'p' => $p, 'dong' => $mo->dong_cua((int) $p['id']), 'loi' => $loi]);
    }

    private function cuoi_thang(array $p): string
    {
        return date('Y-m-t', strtotime(sprintf('%04d-%02d-01', (int) $p['nam'], (int) $p['thang'])));
    }

    public function ghi_so(array $t): void
    {
        $p = (new BangLuongMo())->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        try {
            CoSoDuLieu::giao_dich(function () use ($p): void {
                KhoaSo::bat_buoc($this->cuoi_thang($p));
                if (CoSoDuLieu::thuc_thi('UPDATE bang_luong SET da_ghi_so = 1, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_ghi_so = 0 AND da_xoa = 0', [(int) $p['id'], CongTyHienTai::bat_buoc()]) !== 1) {
                    throw new KhoLoi('Bảng lương này đã được ghi sổ.');
                }
            });
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/bang-luong/' . $p['id']);
        }
        NhatKy::ghi('ghi_so', 'bang_luong', (int) $p['id'], null, ['thuc_linh' => $p['tong_thuc_linh']]);
        Flash::thanh_cong('Đã chốt bảng lương. Bấm "Tạo phiếu chi lương" để chi trả.');
        $this->chuyen_huong('/bang-luong/' . $p['id']);
    }

    public function bo_ghi_so(array $t): void
    {
        $p = (new BangLuongMo())->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ($p['phieu_chi_id'] && $p['so_phieu_chi'] !== null) {
            $this->cu_xu_ly_loi(['Bảng lương đã có phiếu chi ' . $p['so_phieu_chi'] . '. Hãy xóa phiếu chi (nếu còn nháp) hoặc bỏ ghi sổ phiếu chi trước.'], '/bang-luong/' . $p['id']);
        }
        try {
            CoSoDuLieu::giao_dich(function () use ($p): void {
                KhoaSo::bat_buoc($this->cuoi_thang($p));
                if (CoSoDuLieu::thuc_thi('UPDATE bang_luong SET da_ghi_so = 0, phieu_chi_id = NULL, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_ghi_so = 1 AND da_xoa = 0', [(int) $p['id'], CongTyHienTai::bat_buoc()]) !== 1) {
                    throw new KhoLoi('Bảng lương này chưa ghi sổ.');
                }
            });
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/bang-luong/' . $p['id']);
        }
        NhatKy::ghi('bo_ghi_so', 'bang_luong', (int) $p['id']);
        Flash::thanh_cong('Đã bỏ ghi sổ bảng lương.');
        $this->chuyen_huong('/bang-luong/' . $p['id']);
    }

    /** Tạo phiếu chi (nháp) cho tổng thực lĩnh; người dùng ghi sổ phiếu chi ở màn Phiếu thu, phiếu chi. */
    public function tao_phieu_chi(array $t): void
    {
        $p = (new BangLuongMo())->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $ve = '/bang-luong/' . $p['id'];
        if (!(int) $p['da_ghi_so']) {
            $this->cu_xu_ly_loi(['Hãy ghi sổ bảng lương trước.'], $ve);
        }
        if ($p['phieu_chi_id'] && $p['so_phieu_chi'] !== null) {
            $this->cu_xu_ly_loi(['Bảng lương đã có phiếu chi ' . $p['so_phieu_chi'] . '.'], $ve);
        }
        if ((float) $p['tong_thuc_linh'] <= 0) {
            $this->cu_xu_ly_loi(['Tổng thực lĩnh bằng 0, không có gì để chi.'], $ve);
        }
        $quy_id = $this->nhap_so('tai_khoan_id');
        $quy = array_values(array_filter((new PhieuThuChiMo())->cac_quy(), static fn(array $q): bool => (int) $q['id'] === $quy_id && (int) $q['dang_hoat_dong'] === 1));
        if (!$quy) {
            $this->cu_xu_ly_loi(['Hãy chọn quỹ chi lương.'], $ve);
        }
        $ngay = $this->nhap('ngay');
        if (!KiemTra::ngay($ngay)) {
            $ngay = min(date('Y-m-d'), $this->cuoi_thang($p));
        }
        $id = CoSoDuLieu::giao_dich(function () use ($p, $quy_id, $ngay): int {
            $pc = (new PhieuThuChiMo())->tao(['so' => DaySo::tiep_theo('phieu_chi'), 'loai' => 'chi', 'ngay' => $ngay, 'chi_nhanh_id' => (int) $p['chi_nhanh_id'], 'tai_khoan_id' => $quy_id, 'doi_tac_id' => null, 'ly_do_id' => PhieuThuChiMo::ly_do_theo_nhom('tra_luong'),
                'nhom_cong_no' => 'nha_cung_cap', 'so_tien' => $p['tong_thuc_linh'], 'so_tien_cong_no' => $p['tong_thuc_linh'], 'dien_giai' => 'Chi lương tháng ' . $p['thang'] . '/' . $p['nam'] . ' (' . $p['so'] . ')', 'da_ghi_so' => 0]);
            CoSoDuLieu::thuc_thi('UPDATE bang_luong SET phieu_chi_id = ?, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ?', [$pc, (int) $p['id'], CongTyHienTai::bat_buoc()]);
            return $pc;
        });
        NhatKy::ghi('tao_phieu_chi', 'bang_luong', (int) $p['id'], null, ['phieu_chi_id' => $id]);
        Flash::thanh_cong('Đã tạo phiếu chi lương (nháp). Hãy ghi sổ phiếu chi để trừ quỹ.');
        $this->chuyen_huong('/phieu-thu-chi/' . $id);
    }

    public function xoa(array $t): void
    {
        $mo = new BangLuongMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) $p['da_ghi_so']) {
            $this->cu_xu_ly_loi(['Bảng lương đã ghi sổ. Hãy bỏ ghi sổ trước khi xóa.'], '/bang-luong/' . $p['id']);
        }
        $mo->xoa((int) $p['id']);
        NhatKy::ghi('xoa', 'bang_luong', (int) $p['id'], ['so' => $p['so']]);
        Flash::thanh_cong('Đã xóa bảng lương ' . $p['so'] . '.');
        $this->chuyen_huong('/bang-luong');
    }
}

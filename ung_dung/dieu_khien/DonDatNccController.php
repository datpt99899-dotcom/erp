<?php
declare(strict_types=1);

final class DonDatNccController extends Controller
{
    private function dm(string $khoa_dm, array $loc = ['dang_hoat_dong' => 1]): array
    {
        $cfg = (static fn(): array => require GOC . '/ung_dung/cau_hinh/danh_muc_chung.php')();
        return (new DanhMucMo($cfg[$khoa_dm]))->danh_sach($loc, 'ten ASC');
    }

    /** Chi nhánh người dùng được lập đơn. */
    private function chi_nhanh_duoc_dung(): array
    {
        $ds = $this->dm('chi_nhanh');
        $nd = XacThuc::nguoi_dung();
        if ((int) $nd['la_quan_tri'] === 1 || $nd['pham_vi_du_lieu'] === 'tat_ca') {
            return $ds;
        }
        $cho_phep = PhamViDuLieu::chi_nhanh_cua_toi();
        return array_values(array_filter($ds, static fn(array $c): bool => in_array((int) $c['id'], $cho_phep, true)));
    }

    public function ds(array $t): void
    {
        $mo = new DonDatNccMo();
        $f = [
            'q' => $this->nhap('q'), 'tt' => $this->nhap('tt'), 'nhan' => $this->nhap('nhan'), 'thanh_toan' => $this->nhap('thanh_toan'),
            'ncc' => $this->nhap_so('ncc'), 'chi_nhanh' => $this->nhap_so('chi_nhanh'), 'phu_trach' => $this->nhap_so('phu_trach'),
            'tu' => $this->nhap('tu'), 'den' => $this->nhap('den'),
        ];
        if ($this->nhap('xuat') === '1') {
            $tt = DonDatNccMo::TRANG_THAI;
            $this->xuat_excel('don_dat_ncc.xuat', 'don_dat_ncc', 'Đơn đặt NCC', ['Số', 'Ngày', 'Mã NCC', 'Nhà cung cấp', 'Chi nhánh', 'Trạng thái', 'Nhận hàng', 'Trả tiền', 'Đến hạn', 'Tiền hàng', 'Chiết khấu', 'Thuế', 'Tổng thanh toán', 'Phụ trách'],
                array_map(static fn(array $d): array => [$d['so'], $d['ngay'], $d['ma_ncc'], $d['ten_ncc'], $d['ten_chi_nhanh'], $tt[$d['trang_thai']][0], DonDatNccMo::TINH_TRANG[$d['tinh_trang_nhan']], DonDatNccMo::TINH_TRANG[$d['tinh_trang_thanh_toan']],
                    $d['ngay_den_han'], (float) $d['tong_tien_hang'], (float) $d['tong_chiet_khau'], (float) $d['tong_thue'], (float) $d['tong_thanh_toan'], $d['ten_phu_trach']], $mo->tim_kiem($f, 5000, 0)));
        }
        $pt = new PhanTrang($mo->dem_tim_kiem($f));
        $this->hien('don_dat_ncc/ds', [
            'tieu_de' => 'Đơn đặt nhà cung cấp', 'dong' => $mo->tim_kiem($f, $pt->kich_thuoc, $pt->lech), 'pt' => $pt, 'f' => $f, 'tong' => $mo->tong_loc($f),
            'chi_nhanh' => $this->dm('chi_nhanh', []), 'nguoi' => (new NguoiDungMo())->danh_sach(['dang_hoat_dong' => 1], 'ho_ten ASC'),
        ]);
    }

    public function xem(array $t): void
    {
        $mo = new DonDatNccMo();
        $d = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $this->hien('don_dat_ncc/xem', ['tieu_de' => 'Đơn đặt ' . $d['so'], 'd' => $d, 'dong' => $mo->dong_cua((int) $d['id']), 'phieu' => $mo->phieu_lien_quan((int) $d['id']),
            'nhan' => XacThuc::co_quyen('hoa_don_nhan_hang.xem') ? (new HoaDonNhanHangMo())->tim_kiem(['don' => (int) $d['id']], 50, 0) : [],
            'chi' => XacThuc::co_quyen('phieu_thu_chi.xem') ? (new PhieuThuChiMo())->tim_kiem(['don_dat_ncc' => (int) $d['id']], 50, 0) : []]);
    }

    public function tao_moi(array $t): void
    {
        $nd = XacThuc::nguoi_dung();
        $cn = $this->chi_nhanh_duoc_dung();
        $v = ['ngay' => date('Y-m-d'), 'nguoi_phu_trach_id' => (int) $nd['id'], 'chi_nhanh_id' => $cn[0]['id'] ?? 0, 'dong' => []];
        $kh_sao = $this->nhap_so('nha_cung_cap_id');
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && $kh_sao > 0 && ($k = (new DoiTacMo())->tim_cho_man_hinh($kh_sao, 'nha_cung_cap'))) {
            $v += ['nha_cung_cap_id' => (int) $k['id'], 'ten_ncc' => $k['ten'], 'dieu_khoan_id' => $k['dieu_khoan_id'], 'han_thanh_toan_ngay' => $k['han_thanh_toan_ngay']];
        }
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            [$du, $dong, $loi] = $this->doc(null);
            if (!$loi) {
                $mo = new DonDatNccMo();
                $id = CoSoDuLieu::giao_dich(function () use ($mo, $du, $dong): int {
                    $du['so'] = DaySo::tiep_theo('don_dat_ncc');
                    $du['trang_thai'] = 'nhap';
                    $id = $mo->tao($du);
                    $mo->dat_dong($id, $dong);
                    return $id;
                });
                NhatKy::ghi('tao', 'don_dat_ncc', $id, null, ['nha_cung_cap_id' => $du['nha_cung_cap_id'], 'tong_thanh_toan' => $du['tong_thanh_toan']]);
                Flash::thanh_cong('Đã lưu đơn đặt (nháp).');
                $this->chuyen_huong('/don-dat-ncc/' . $id);
            }
        }
        $this->bieu_mau('Thêm đơn đặt', $v, $loi, null);
    }

    public function sua(array $t): void
    {
        $mo = new DonDatNccMo();
        $b = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if (!DonDatNccMo::cho_sua($b) || $mo->phieu_lien_quan((int) $b['id'])) {
            $this->cu_xu_ly_loi(['Đơn này không còn sửa được (đã ghi sổ, đã hủy/hoàn tất, hoặc đã phát sinh nhận hàng, trả tiền).'], '/don-dat-ncc/' . $b['id']);
        }
        $v = $b + ['dong' => $mo->dong_cua((int) $b['id'])];
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST + ['so' => $b['so']];
            [$du, $dong, $loi] = $this->doc($b);
            if (!$loi && $this->nhap_so('phien_ban') !== (int) $b['phien_ban']) {
                $loi[] = 'Đơn đặt vừa được người khác thay đổi. Hãy tải lại trang để xem bản mới nhất rồi sửa lại.';
            }
            if (!$loi) {
                $ok = CoSoDuLieu::giao_dich(function () use ($mo, $b, $du, $dong): bool {
                    $n = CoSoDuLieu::thuc_thi(
                        'UPDATE don_dat_ncc SET phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND phien_ban = ? AND da_xoa = 0 AND da_ghi_so = 0
                           AND trang_thai IN (\'nhap\',\'dang_xu_ly\') AND tinh_trang_nhan = \'chua\' AND tinh_trang_thanh_toan = \'chua\'',
                        [(int) $b['id'], CongTyHienTai::bat_buoc(), (int) $b['phien_ban']]
                    );
                    if ($n !== 1) {
                        return false;
                    }
                    $mo->cap_nhat((int) $b['id'], $du);
                    $mo->dat_dong((int) $b['id'], $dong);
                    return true;
                });
                if ($ok) {
                    NhatKy::ghi('sua', 'don_dat_ncc', (int) $b['id'], ['tong_thanh_toan' => $b['tong_thanh_toan'], 'nha_cung_cap_id' => $b['nha_cung_cap_id']], ['tong_thanh_toan' => $du['tong_thanh_toan'], 'nha_cung_cap_id' => $du['nha_cung_cap_id']]);
                    Flash::thanh_cong('Đã lưu đơn đặt.');
                    $this->chuyen_huong('/don-dat-ncc/' . $b['id']);
                }
                $loi[] = 'Đơn đặt vừa được người khác thay đổi hoặc không còn sửa được. Hãy tải lại trang.';
            }
        }
        $this->bieu_mau('Sửa đơn đặt ' . $b['so'], $v, $loi, $b);
    }

    /** @return array{0:array,1:array,2:string[]} */
    private function doc(?array $b): array
    {
        $loi = [];
        $ct = CongTyHienTai::bat_buoc();
        $ngay = $this->nhap('ngay');
        if (!KiemTra::ngay($ngay)) {
            $loi[] = 'Ngày đơn đặt không hợp lệ.';
            $ngay = date('Y-m-d');
        } elseif ($ngay > date('Y-m-d', strtotime('+30 days'))) {
            $loi[] = 'Ngày đơn đặt không được muộn hơn hôm nay quá 30 ngày.';
        }
        $giao = $this->nhap('ngay_nhan_du_kien');
        if ($giao !== '' && !KiemTra::ngay($giao)) {
            $loi[] = 'Ngày nhận dự kiến không hợp lệ.';
            $giao = '';
        } elseif ($giao !== '' && $giao < $ngay) {
            $loi[] = 'Ngày nhận dự kiến không được trước ngày đơn đặt.';
        }
        $cn = $this->nhap_so('chi_nhanh_id');
        if (!in_array($cn, array_map(static fn(array $c): int => (int) $c['id'], $this->chi_nhanh_duoc_dung()), true)) {
            if (!($b && $cn === (int) $b['chi_nhanh_id'])) {
                $loi[] = 'Hãy chọn chi nhánh hợp lệ.';
            }
        }
        $kh = (new DoiTacMo())->tim_cho_man_hinh($this->nhap_so('nha_cung_cap_id'), 'nha_cung_cap');
        if (!$kh || ((int) $kh['dang_hoat_dong'] !== 1 && !($b && (int) $b['nha_cung_cap_id'] === (int) $kh['id']))) {
            $loi[] = 'Hãy chọn nhà cung cấp đang hoạt động.';
        }
        $kho = $this->nhap_so('kho_id');
        if ($kho > 0 && (int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM kho WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0', [$kho, $ct]) === 0) {
            $loi[] = 'Kho không hợp lệ.';
            $kho = 0;
        }
        $dk = $this->nhap_so('dieu_khoan_id');
        if ($dk > 0 && (int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM dieu_khoan_thanh_toan WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0', [$dk, $ct]) === 0) {
            $loi[] = 'Điều khoản thanh toán không hợp lệ.';
            $dk = 0;
        }
        $han = $this->nhap('han_thanh_toan_ngay', '0');
        if ($han === '' || !ctype_digit($han) || (int) $han > 365) {
            $loi[] = 'Hạn thanh toán là số ngày từ 0 đến 365.';
            $han = '0';
        }
        $pt = $this->nhap_so('nguoi_phu_trach_id');
        if ((int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM nguoi_dung WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0', [$pt, $ct]) === 0) {
            $loi[] = 'Người phụ trách không hợp lệ.';
        }
        
        // Dòng hàng: đơn vị và thuế lấy từ danh mục, không tin dữ liệu gửi lên.
        [$tien_te, $ty_gia, $loi_tt] = TyGia::doc_tu_form($this->nhap('tien_te_id'), $this->nhap('ty_gia'));
        $loi = array_merge($loi, $loi_tt);
        $dong = [];
        $tinh = [];
        $ds = $_POST['dong'] ?? [];
        foreach (is_array($ds) ? $ds : [] as $d) {
            if (!is_array($d) || trim((string) ($d['mat_hang_id'] ?? '')) === '') {
                continue;
            }
            $mh = CoSoDuLieu::lay_mot(
                'SELECT m.id, m.ten, m.don_vi_id, m.thue_suat_id, IF(t.chiu_thue = 1, t.ty_le, 0) AS ty_le
                   FROM mat_hang m LEFT JOIN thue_suat t ON t.id = m.thue_suat_id AND t.cong_ty_id = m.cong_ty_id
                  WHERE m.id = ? AND m.cong_ty_id = ? AND m.da_xoa = 0', [(int) $d['mat_hang_id'], $ct]
            );
            $so_dong = count($dong) + 1;
            if (!$mh) {
                $loi[] = "Dòng $so_dong: mặt hàng không hợp lệ.";
                continue;
            }
            $s = static fn(mixed $x): string => str_replace([',', ' '], '', trim((string) $x));
            $sl = $s($d['so_luong'] ?? '');
            $dg = $s($d['don_gia'] ?? '0') ?: '0';
            $ck = $s($d['chiet_khau_phan_tram'] ?? '0') ?: '0';
            if (!is_numeric($sl) || (float) $sl <= 0 || (float) $sl > 999999999) {
                $loi[] = "Dòng $so_dong ({$mh['ten']}): số lượng phải lớn hơn 0.";
                continue;
            }
            if (!is_numeric($dg) || (float) $dg < 0 || (float) $dg > 999999999999) {
                $loi[] = "Dòng $so_dong ({$mh['ten']}): đơn giá phải là số không âm.";
                continue;
            }
            if (!is_numeric($ck) || (float) $ck < 0 || (float) $ck > 100) {
                $loi[] = "Dòng $so_dong ({$mh['ten']}): chiết khấu từ 0 đến 100%.";
                continue;
            }
            $dg_ngoai = null;
            if ($tien_te) { // đơn lập bằng ngoại tệ: đơn giá nhập là ngoại tệ, sổ sách lưu VND
                $dg_ngoai = round((float) $dg, 4);
                $dg = (string) round((float) $dg * $ty_gia, 2);
            }
            $dong[] = ['mat_hang_id' => (int) $mh['id'], 'mo_ta' => mb_substr(trim((string) ($d['mo_ta'] ?? '')), 0, 500) ?: null, 'don_gia_ngoai_te' => $dg_ngoai,
                       'so_luong' => round((float) $sl, 3), 'don_vi_id' => (int) $mh['don_vi_id'], 'don_gia' => round((float) $dg, 2),
                       'ck' => round((float) $ck, 2), 'thue_suat_id' => $mh['thue_suat_id'], 'thue' => (float) $mh['ty_le']];
            $tinh[] = ['so_luong' => round((float) $sl, 3), 'don_gia' => round((float) $dg, 2), 'ck' => round((float) $ck, 2), 'thue' => (float) $mh['ty_le']];
        }
        if (!$dong && !$loi) {
            $loi[] = 'Đơn đặt cần ít nhất một dòng hàng.';
        }
        if (count($dong) > 200) {
            $loi[] = 'Tối đa 200 dòng hàng trong một đơn.';
        }
        $tong = DonDatNccMo::tinh($tinh);
        foreach ($dong as $i => &$d) {
            $d['thanh_tien'] = $tong['dong'][$i]['thanh_tien'];
        }
        unset($d);
        $han_n = (int) $han;
        $du = [
            'ngay' => $ngay, 'chi_nhanh_id' => $cn, 'nha_cung_cap_id' => (int) ($kh['id'] ?? 0), 'kho_id' => $kho > 0 ? $kho : null,
            'ngay_nhan_du_kien' => $giao !== '' ? $giao : null, 'dieu_khoan_id' => $dk > 0 ? $dk : null, 'han_thanh_toan_ngay' => $han_n,
            'ngay_den_han' => date('Y-m-d', strtotime($ngay . " +$han_n days")), 'nguoi_phu_trach_id' => $pt, 'ghi_chu' => $this->nhap('ghi_chu') ?: null,
            'tien_te_id' => $tien_te, 'ty_gia' => $ty_gia,
            'tong_tien_hang' => $tong['tien_hang'], 'tong_chiet_khau' => $tong['chiet_khau'], 'tong_thue' => $tong['thue'], 'tong_thanh_toan' => $tong['thanh_toan'],
        ];
        return [$du, $dong, $loi];
    }

    private function bieu_mau(string $tieu_de, array $v, array $loi, ?array $b): void
    {
        if (!empty($v['nha_cung_cap_id']) && empty($v['ten_ncc'])) {
            $k = (new DoiTacMo())->tim_cho_man_hinh((int) $v['nha_cung_cap_id'], 'nha_cung_cap');
            $v['ten_ncc'] = $k['ten'] ?? '';
        }
        // Dòng hiển thị lại sau khi lỗi: dựng từ dữ liệu gửi lên.
        if (isset($v['dong']) && is_array($v['dong']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $hien = [];
            foreach ($v['dong'] as $d) {
                if (!is_array($d) || trim((string) ($d['mat_hang_id'] ?? '')) === '') {
                    continue;
                }
                $mh = CoSoDuLieu::lay_mot(
                    'SELECT m.ma AS ma_mat_hang, m.ten AS ten_mat_hang, v.ten AS ten_don_vi, IF(t.chiu_thue = 1, t.ty_le, 0) AS thue_gtgt
                       FROM mat_hang m LEFT JOIN don_vi_tinh v ON v.id = m.don_vi_id AND v.cong_ty_id = m.cong_ty_id
                       LEFT JOIN thue_suat t ON t.id = m.thue_suat_id AND t.cong_ty_id = m.cong_ty_id WHERE m.id = ? AND m.cong_ty_id = ?',
                    [(int) $d['mat_hang_id'], CongTyHienTai::bat_buoc()]
                );
                if ($mh) {
                    $hien[] = $mh + $d;
                }
            }
            $v['dong'] = $hien;
        }
        $this->hien('don_dat_ncc/bieu_mau', [
            'tieu_de' => $tieu_de, 'v' => $v, 'loi' => $loi, 'b' => $b, 'chi_nhanh' => $this->chi_nhanh_duoc_dung(), 'kho' => $this->dm('kho'),
            'tien_te' => TyGia::ds_tien_te(), 'dieu_khoan' => $this->dm('dieu_khoan_thanh_toan'), 'nguoi' => (new NguoiDungMo())->danh_sach(['dang_hoat_dong' => 1], 'ho_ten ASC'),
        ]);
    }

    private function don_cua_toi(array $t): array
    {
        $d = (new DonDatNccMo())->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        return $d;
    }

    private function ket_thuc(string $thong_bao, array $d, string $hanh_dong, mixed $cu = null, mixed $moi = null): never
    {
        NhatKy::ghi($hanh_dong, 'don_dat_ncc', (int) $d['id'], $cu, $moi);
        Flash::thanh_cong($thong_bao);
        $this->chuyen_huong('/don-dat-ncc/' . $d['id']);
    }

    public function xac_nhan(array $t): void
    {
        $d = $this->don_cua_toi($t);
        $mo = new DonDatNccMo();
        if ($d['trang_thai'] !== 'nhap' || (int) $d['da_ghi_so'] || !$mo->doi_trang_thai((int) $d['id'], ['nhap'], 'dang_xu_ly')) {
            $this->cu_xu_ly_loi(['Chỉ xác nhận được đơn đang ở trạng thái nháp.'], '/don-dat-ncc/' . $d['id']);
        }
        $this->ket_thuc('Đã xác nhận đơn đặt.', $d, 'xac_nhan', ['trang_thai' => 'nhap'], ['trang_thai' => 'dang_xu_ly']);
    }

    public function huy(array $t): void
    {
        $d = $this->don_cua_toi($t);
        $mo = new DonDatNccMo();
        if ($p = $mo->phieu_lien_quan((int) $d['id'])) {
            $ds = [];
            foreach ($p as $n => $s) {
                $ds[] = "$s $n";
            }
            $this->cu_xu_ly_loi(['Không hủy được vì đã có ' . implode(', ', $ds) . '. Hãy xử lý các phiếu đó trước.'], '/don-dat-ncc/' . $d['id']);
        }
        if ($d['tinh_trang_nhan'] !== 'chua' || $d['tinh_trang_thanh_toan'] !== 'chua' || !$mo->doi_trang_thai((int) $d['id'], ['nhap', 'dang_xu_ly'], 'da_huy')) {
            $this->cu_xu_ly_loi(['Đơn này không hủy được (đã ghi sổ, đã nhận hàng/trả tiền, hoặc đã hủy/hoàn tất).'], '/don-dat-ncc/' . $d['id']);
        }
        $this->ket_thuc('Đã hủy đơn đặt.', $d, 'huy', ['trang_thai' => $d['trang_thai']], ['trang_thai' => 'da_huy']);
    }

    public function ghi_so(array $t): void
    {
        $d = $this->don_cua_toi($t);
        try {
            KhoaSo::bat_buoc($d['ngay']);
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/don-dat-ncc/' . $d['id']);
        }
        $n = in_array($d['trang_thai'], ['nhap', 'da_huy'], true) ? 0 : CoSoDuLieu::thuc_thi(
            'UPDATE don_dat_ncc SET da_ghi_so = 1, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_ghi_so = 0 AND da_xoa = 0 AND trang_thai NOT IN (\'nhap\',\'da_huy\')',
            [(int) $d['id'], CongTyHienTai::bat_buoc()]
        );
        if ($n !== 1) {
            $this->cu_xu_ly_loi(['Chỉ ghi sổ được đơn đã xác nhận và chưa ghi sổ.'], '/don-dat-ncc/' . $d['id']);
        }
        $this->ket_thuc('Đã ghi sổ. Đơn được khóa, không sửa được nữa.', $d, 'ghi_so');
    }

    public function bo_ghi_so(array $t): void
    {
        $d = $this->don_cua_toi($t);
        try {
            KhoaSo::bat_buoc($d['ngay']);
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/don-dat-ncc/' . $d['id']);
        }
        $n = CoSoDuLieu::thuc_thi(
            'UPDATE don_dat_ncc SET da_ghi_so = 0, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_ghi_so = 1 AND da_xoa = 0',
            [(int) $d['id'], CongTyHienTai::bat_buoc()]
        );
        if ($n !== 1) {
            $this->cu_xu_ly_loi(['Đơn này chưa ghi sổ.'], '/don-dat-ncc/' . $d['id']);
        }
        $this->ket_thuc('Đã bỏ ghi sổ.', $d, 'bo_ghi_so');
    }

    public function xoa(array $t): void
    {
        $d = $this->don_cua_toi($t);
        if (!in_array($d['trang_thai'], ['nhap', 'da_huy'], true) || (int) $d['da_ghi_so']) {
            $this->cu_xu_ly_loi(['Chỉ xóa được đơn nháp hoặc đơn đã hủy, chưa ghi sổ.'], '/don-dat-ncc/' . $d['id']);
        }
        (new DonDatNccMo())->xoa((int) $d['id']);
        NhatKy::ghi('xoa', 'don_dat_ncc', (int) $d['id'], ['so' => $d['so'], 'tong_thanh_toan' => $d['tong_thanh_toan']]);
        Flash::thanh_cong('Đã xóa đơn ' . $d['so'] . '.');
        $this->chuyen_huong('/don-dat-ncc');
    }

    public function sao_chep(array $t): void
    {
        $d = $this->don_cua_toi($t);
        $mo = new DonDatNccMo();
        $cn = array_map(static fn(array $c): int => (int) $c['id'], $this->chi_nhanh_duoc_dung());
        if (!in_array((int) $d['chi_nhanh_id'], $cn, true)) {
            $this->cu_xu_ly_loi(['Bạn không được lập đơn ở chi nhánh của đơn này.'], '/don-dat-ncc/' . $d['id']);
        }
        $dong = [];
        foreach ($mo->dong_cua((int) $d['id']) as $l) {
            $dong[] = ['mat_hang_id' => (int) $l['mat_hang_id'], 'mo_ta' => $l['mo_ta'], 'so_luong' => (float) $l['so_luong'], 'don_vi_id' => (int) $l['don_vi_id'],
                       'don_gia' => (float) $l['don_gia'], 'ck' => (float) $l['chiet_khau_phan_tram'], 'thue_suat_id' => $l['thue_suat_id'], 'thue' => (float) $l['thue_gtgt'], 'thanh_tien' => (float) $l['thanh_tien']];
        }
        $nd = XacThuc::nguoi_dung();
        $id = CoSoDuLieu::giao_dich(function () use ($mo, $d, $dong, $nd): int {
            $moi = $mo->tao([
                'so' => DaySo::tiep_theo('don_dat_ncc'), 'ngay' => date('Y-m-d'), 'chi_nhanh_id' => (int) $d['chi_nhanh_id'], 'nha_cung_cap_id' => (int) $d['nha_cung_cap_id'],
                'trang_thai' => 'nhap', 'kho_id' => $d['kho_id'], 'ngay_nhan_du_kien' => null, 'dieu_khoan_id' => $d['dieu_khoan_id'],
                'han_thanh_toan_ngay' => $d['han_thanh_toan_ngay'], 'ngay_den_han' => date('Y-m-d', strtotime('+' . (int) $d['han_thanh_toan_ngay'] . ' days')),
                'nguoi_phu_trach_id' => (int) $nd['id'], 'tong_tien_hang' => $d['tong_tien_hang'], 'tong_chiet_khau' => $d['tong_chiet_khau'], 'tong_thue' => $d['tong_thue'],
                'tong_thanh_toan' => $d['tong_thanh_toan'], 'da_ghi_so' => 0, 'ghi_chu' => $d['ghi_chu'],
            ]);
            $mo->dat_dong($moi, $dong);
            return $moi;
        });
        NhatKy::ghi('sao_chep', 'don_dat_ncc', $id, ['tu_don' => $d['so']]);
        Flash::thanh_cong('Đã sao chép thành đơn nháp mới. Kiểm tra lại đơn giá trước khi xác nhận.');
        $this->chuyen_huong('/don-dat-ncc/' . $id . '/sua');
    }
}

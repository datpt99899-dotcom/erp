<?php
declare(strict_types=1);

final class NhanVienController extends Controller
{
    public function ds(array $t): void
    {
        $mo = new NhanVienMo();
        $f = ['q' => $this->nhap('q'), 'tt' => $this->nhap('tt'), 'chi_nhanh' => $this->nhap_so('chi_nhanh')];
        if ($this->nhap('xuat') === '1') {
            $this->xuat_excel('tien_luong.xuat', 'nhan_vien', 'Nhân viên', ['Mã', 'Họ tên', 'Chức vụ', 'Chi nhánh', 'Lương cơ bản', 'Phụ cấp', 'Người phụ thuộc', 'Đóng bảo hiểm', 'Trạng thái'],
                array_map(static fn(array $d): array => [$d['ma'], $d['ho_ten'], $d['chuc_vu'], $d['ten_chi_nhanh'], (float) $d['luong_co_ban'], (float) $d['phu_cap'], (int) $d['so_nguoi_phu_thuoc'], (int) $d['dong_bao_hiem'] ? 'Có' : 'Không', (int) $d['dang_lam'] ? 'Đang làm' : 'Đã nghỉ'], $mo->tim_kiem($f, 5000, 0)));
        }
        $pt = new PhanTrang($mo->dem_tim_kiem($f));
        $this->hien('nhan_vien/ds', ['tieu_de' => 'Nhân viên', 'dong' => $mo->tim_kiem($f, $pt->kich_thuoc, $pt->lech), 'pt' => $pt, 'f' => $f, 'chi_nhanh' => PhamViDuLieu::chi_nhanh_duoc_dung()]);
    }

    public function tao_moi(array $t): void
    {
        $v = ['chi_nhanh_id' => (PhamViDuLieu::chi_nhanh_duoc_dung()[0]['id'] ?? 0), 'dong_bao_hiem' => 1, 'dang_lam' => 1, 'so_nguoi_phu_thuoc' => 0, 'ngay_vao_lam' => date('Y-m-d')];
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            [$du, $loi] = $this->doc();
            if (!$loi) {
                $id = (new NhanVienMo())->tao($du + ['ma' => DaySo::tiep_theo('nhan_vien')]);
                NhatKy::ghi('tao', 'nhan_vien', $id, null, ['ho_ten' => $du['ho_ten']]);
                Flash::thanh_cong('Đã thêm nhân viên.');
                $this->chuyen_huong('/nhan-vien/' . $id . '/sua');
            }
        }
        $this->bieu_mau('Thêm nhân viên', $v, $loi, null);
    }

    public function sua(array $t): void
    {
        $mo = new NhanVienMo();
        $b = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $v = $b;
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST + ['ma' => $b['ma']];
            [$du, $loi] = $this->doc($b);
            if (!$loi && $this->nhap_so('phien_ban') !== (int) $b['phien_ban']) {
                $loi[] = 'Hồ sơ vừa được người khác thay đổi. Hãy tải lại trang rồi sửa lại.';
            }
            if (!$loi) {
                $n = CoSoDuLieu::giao_dich(function () use ($mo, $b, $du): int {
                    $n = CoSoDuLieu::thuc_thi('UPDATE nhan_vien SET phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND phien_ban = ? AND da_xoa = 0', [(int) $b['id'], CongTyHienTai::bat_buoc(), (int) $b['phien_ban']]);
                    if ($n === 1) {
                        $mo->cap_nhat((int) $b['id'], $du);
                    }
                    return $n;
                });
                if ($n === 1) {
                    NhatKy::ghi('sua', 'nhan_vien', (int) $b['id']);
                    Flash::thanh_cong('Đã lưu hồ sơ. Bảng lương đã tạo giữ nguyên số liệu lúc tạo.');
                    $this->chuyen_huong('/nhan-vien');
                }
                $loi[] = 'Hồ sơ vừa được người khác thay đổi. Hãy tải lại trang.';
            }
        }
        $this->bieu_mau('Sửa nhân viên ' . $b['ma'], $v, $loi, $b);
    }

    public function xoa(array $t): void
    {
        $mo = new NhanVienMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM bang_luong_dong d JOIN bang_luong b ON b.id = d.bang_luong_id AND b.da_xoa = 0 WHERE d.cong_ty_id = ? AND d.nhan_vien_id = ?', [CongTyHienTai::bat_buoc(), (int) $p['id']]) > 0) {
            $this->cu_xu_ly_loi(['Nhân viên đã có trong bảng lương. Hãy đánh dấu "Đã nghỉ" thay vì xóa.'], '/nhan-vien');
        }
        $mo->xoa((int) $p['id']);
        NhatKy::ghi('xoa', 'nhan_vien', (int) $p['id'], ['ma' => $p['ma']]);
        Flash::thanh_cong('Đã xóa nhân viên ' . $p['ma'] . '.');
        $this->chuyen_huong('/nhan-vien');
    }

    /** @return array{0:array,1:string[]} */
    private function doc(?array $b = null): array
    {
        $loi = [];
        $ten = trim($this->nhap('ho_ten'));
        if ($ten === '' || mb_strlen($ten) > 150) {
            $loi[] = 'Hãy nhập họ tên (tối đa 150 ký tự).';
        }
        $cn = $this->nhap_so('chi_nhanh_id');
        if (!in_array($cn, array_map('intval', array_column(PhamViDuLieu::chi_nhanh_duoc_dung(), 'id')), true)) {
            $loi[] = 'Chi nhánh không hợp lệ.';
        }
        $so = static function (string $s, string $mac_dinh = '0'): string {
            $s = str_replace([',', ' '], '', $s);
            return $s === '' ? $mac_dinh : $s;
        };
        $lcb = $so($this->nhap('luong_co_ban'));
        $pc = $so($this->nhap('phu_cap'));
        foreach ([['Lương cơ bản', &$lcb], ['Phụ cấp', &$pc]] as [$nhan, &$gt]) {
            if (!is_numeric($gt) || (float) $gt < 0 || (float) $gt > 999999999999) {
                $loi[] = "$nhan không hợp lệ.";
                $gt = '0';
            }
        }
        unset($gt);
        $pt = $this->nhap_so('so_nguoi_phu_thuoc');
        if ($pt > 20) {
            $loi[] = 'Số người phụ thuộc không hợp lệ.';
            $pt = 0;
        }
        $ngay = $this->nhap('ngay_vao_lam');
        if ($ngay !== '' && !KiemTra::ngay($ngay)) {
            $loi[] = 'Ngày vào làm không hợp lệ.';
            $ngay = '';
        }
        $nghi = $this->nhap('ngay_nghi_viec');
        $sinh = $this->nhap('ngay_sinh');
        foreach ([['Ngày nghỉ việc', &$nghi], ['Ngày sinh', &$sinh]] as [$nhan, &$d]) {
            if ($d !== '' && !KiemTra::ngay($d)) {
                $loi[] = "$nhan không hợp lệ.";
                $d = '';
            }
        }
        unset($d);
        if ($nghi !== '' && $ngay !== '' && $nghi < $ngay) {
            $loi[] = 'Ngày nghỉ việc không được trước ngày vào làm.';
        }
        if ($sinh !== '' && ($sinh > date('Y-m-d') || ($ngay !== '' && $sinh >= $ngay))) {
            $loi[] = 'Ngày sinh không hợp lệ.';
        }
        $em = trim($this->nhap('email'));
        if ($em !== '' && (mb_strlen($em) > 150 || !filter_var($em, FILTER_VALIDATE_EMAIL))) {
            $loi[] = 'Email không hợp lệ.';
        }
        $mst = preg_replace('/[\s.-]/', '', $this->nhap('ma_so_thue'));
        if ($mst !== '' && !KiemTra::ma_so_thue($mst)) {
            $loi[] = 'Mã số thuế cá nhân không hợp lệ (10 hoặc 13 chữ số).';
        }
        $nh = trim($this->nhap('ngan_hang'));
        $stk = preg_replace('/\s+/', '', $this->nhap('so_tai_khoan'));
        if (mb_strlen($nh) > 100 || ($stk !== '' && !preg_match('/^[0-9A-Za-z]{4,40}$/', $stk))) {
            $loi[] = 'Ngân hàng hoặc số tài khoản không hợp lệ.';
        }
        if (!(int) ($this->nhap('dang_lam') === '0' ? 0 : 1) && $nghi === '') {
            $nghi = date('Y-m-d');
        }
        $cv = trim($this->nhap('chuc_vu'));
        $dt = trim($this->nhap('dien_thoai'));
        $gc = trim($this->nhap('ghi_chu'));
        if (mb_strlen($cv) > 100 || mb_strlen($dt) > 30 || mb_strlen($gc) > 500) {
            $loi[] = 'Chức vụ, điện thoại hoặc ghi chú quá dài.';
        }
        return [['ho_ten' => $ten, 'chuc_vu' => $cv ?: null, 'chi_nhanh_id' => $cn, 'ngay_vao_lam' => $ngay ?: null, 'ngay_nghi_viec' => $this->nhap('dang_lam') === '0' ? ($nghi ?: null) : null, 'dien_thoai' => $dt ?: null, 'email' => $em ?: null, 'ma_so_thue' => $mst ?: null, 'ngay_sinh' => $sinh ?: null, 'ngan_hang' => $nh ?: null, 'so_tai_khoan' => $stk ?: null, 'luong_co_ban' => round((float) $lcb, 2), 'phu_cap' => round((float) $pc, 2),
            'so_nguoi_phu_thuoc' => $pt, 'dong_bao_hiem' => $this->nhap('dong_bao_hiem') === '1' ? 1 : 0, 'dang_lam' => $this->nhap('dang_lam') === '0' ? 0 : 1, 'ghi_chu' => $gc ?: null], $loi];
    }

    private function bieu_mau(string $tieu_de, array $v, array $loi, ?array $b): void
    {
        $this->hien('nhan_vien/bieu_mau', ['tieu_de' => $tieu_de, 'v' => $v, 'loi' => $loi, 'b' => $b, 'chi_nhanh' => PhamViDuLieu::chi_nhanh_duoc_dung()]);
    }
}

<?php
declare(strict_types=1);

final class DinhMucController extends Controller
{
    public function ds(array $t): void
    {
        $mo = new DinhMucMo();
        $f = ['q' => $this->nhap('q'), 'tt' => $this->nhap('tt')];
        $pt = new PhanTrang($mo->dem_tim_kiem($f));
        $this->hien('dinh_muc/ds', ['tieu_de' => 'Định mức', 'dong' => $mo->tim_kiem($f, $pt->kich_thuoc, $pt->lech), 'pt' => $pt, 'f' => $f]);
    }

    public function xem(array $t): void
    {
        $mo = new DinhMucMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $this->hien('dinh_muc/xem', ['tieu_de' => 'Định mức ' . $p['ma'], 'p' => $p, 'dong' => $mo->dong_cua((int) $p['id'])]);
    }

    public function tao_moi(array $t): void
    {
        $v = ['so_luong_ra' => '1', 'chi_phi_khac' => '0', 'dang_hoat_dong' => 1, 'dong' => []];
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            [$du, $dong, $loi] = $this->doc();
            if (!$loi) {
                $mo = new DinhMucMo();
                $id = CoSoDuLieu::giao_dich(function () use ($mo, $du, $dong): int {
                    $id = $mo->tao($du + ['ma' => DaySo::tiep_theo('dinh_muc')]);
                    $mo->dat_dong($id, $dong);
                    return $id;
                });
                NhatKy::ghi('tao', 'dinh_muc', $id, null, ['ten' => $du['ten']]);
                Flash::thanh_cong('Đã lưu định mức.');
                $this->chuyen_huong('/dinh-muc/' . $id);
            }
        }
        $this->bieu_mau('Thêm định mức', $v, $loi, null);
    }

    public function sua(array $t): void
    {
        $mo = new DinhMucMo();
        $b = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $v = $b + ['dong' => $mo->dong_cua((int) $b['id'])];
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST + ['ma' => $b['ma']];
            [$du, $dong, $loi] = $this->doc();
            if (!$loi && $this->nhap_so('phien_ban') !== (int) $b['phien_ban']) {
                $loi[] = 'Định mức vừa được người khác thay đổi. Hãy tải lại trang rồi sửa lại.';
            }
            if (!$loi) {
                $ok = CoSoDuLieu::giao_dich(function () use ($mo, $b, $du, $dong): bool {
                    if (CoSoDuLieu::thuc_thi('UPDATE dinh_muc SET phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND phien_ban = ? AND da_xoa = 0', [(int) $b['id'], CongTyHienTai::bat_buoc(), (int) $b['phien_ban']]) !== 1) {
                        return false;
                    }
                    $mo->cap_nhat((int) $b['id'], $du);
                    $mo->dat_dong((int) $b['id'], $dong);
                    return true;
                });
                if ($ok) {
                    NhatKy::ghi('sua', 'dinh_muc', (int) $b['id']);
                    Flash::thanh_cong('Đã lưu định mức. Các lệnh sản xuất đã tạo giữ nguyên công thức cũ.');
                    $this->chuyen_huong('/dinh-muc/' . $b['id']);
                }
                $loi[] = 'Định mức vừa được người khác thay đổi. Hãy tải lại trang.';
            }
        }
        $this->bieu_mau('Sửa định mức ' . $b['ma'], $v, $loi, $b);
    }

    public function xoa(array $t): void
    {
        $mo = new DinhMucMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM lenh_san_xuat WHERE cong_ty_id = ? AND dinh_muc_id = ? AND da_xoa = 0', [CongTyHienTai::bat_buoc(), (int) $p['id']]) > 0) {
            $this->cu_xu_ly_loi(['Định mức đã có lệnh sản xuất. Hãy ngừng sử dụng thay vì xóa.'], '/dinh-muc/' . $p['id']);
        }
        $mo->xoa((int) $p['id']);
        NhatKy::ghi('xoa', 'dinh_muc', (int) $p['id'], ['ma' => $p['ma']]);
        Flash::thanh_cong('Đã xóa định mức ' . $p['ma'] . '.');
        $this->chuyen_huong('/dinh-muc');
    }

    /** @return array{0:array,1:array,2:string[]} */
    private function doc(): array
    {
        $loi = [];
        $ten = trim($this->nhap('ten'));
        if ($ten === '' || mb_strlen($ten) > 200) {
            $loi[] = 'Hãy nhập tên định mức (tối đa 200 ký tự).';
        }
        $tp = $this->nhap_so('thanh_pham_id');
        $m = CoSoDuLieu::lay_mot("SELECT id FROM mat_hang WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0 AND loai = 'hang_hoa'", [$tp, CongTyHienTai::bat_buoc()]);
        if (!$m) {
            $loi[] = 'Hãy chọn thành phẩm là hàng hóa.';
        }
        $ra = str_replace([',', ' '], '', $this->nhap('so_luong_ra'));
        if (!is_numeric($ra) || (float) $ra <= 0 || (float) $ra > 999999999) {
            $loi[] = 'Số lượng thành phẩm mỗi mẻ phải lớn hơn 0.';
            $ra = 1;
        }
        $cp = str_replace([',', ' '], '', $this->nhap('chi_phi_khac', '0'));
        if ($cp === '') {
            $cp = '0';
        }
        if (!is_numeric($cp) || (float) $cp < 0 || (float) $cp > 999999999999) {
            $loi[] = 'Chi phí khác không hợp lệ.';
            $cp = 0;
        }
        [$dong, $l2] = DongKho::doc(false);
        foreach ($dong as $d) {
            if ((int) $d['mat_hang_id'] === $tp && $tp > 0) {
                $l2[] = 'Thành phẩm không được là nguyên vật liệu của chính nó.';
            }
        }
        $gc = trim($this->nhap('ghi_chu'));
        if (mb_strlen($gc) > 500) {
            $loi[] = 'Ghi chú tối đa 500 ký tự.';
        }
        return [['ten' => $ten, 'thanh_pham_id' => $tp, 'so_luong_ra' => round((float) $ra, 3), 'chi_phi_khac' => round((float) $cp, 2), 'dang_hoat_dong' => $this->nhap('dang_hoat_dong') === '1' ? 1 : 0, 'ghi_chu' => $gc ?: null], $dong, array_merge($loi, $l2)];
    }

    private function bieu_mau(string $tieu_de, array $v, array $loi, ?array $b): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_array($v['dong'] ?? null)) {
            $v['dong'] = DongKho::lam_giau($v['dong']);
        }
        $this->hien('dinh_muc/bieu_mau', ['tieu_de' => $tieu_de, 'v' => $v, 'loi' => $loi, 'b' => $b, 'hang_hoa' => DinhMucMo::hang_hoa()]);
    }
}

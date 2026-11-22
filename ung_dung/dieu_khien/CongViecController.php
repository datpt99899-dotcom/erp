<?php
declare(strict_types=1);

final class CongViecController extends Controller
{
    public function ds(array $t): void
    {
        $mo = new CongViecMo();
        $toi = $this->co_dinh['toi'] ?? false;
        $f = ['q' => $this->nhap('q'), 'tt' => $this->nhap('tt', $toi ? 'dang_mo' : ''), 'uu_tien' => $this->nhap('uu_tien'), 'nguoi_nhan' => $toi ? 0 : $this->nhap_so('nguoi_nhan'), 'co_hoi' => $this->nhap_so('co_hoi'), 'toi' => $toi];
        if ($this->nhap('xuat') === '1') {
            $this->xuat_excel('cong_viec.xuat', 'cong_viec', 'Công việc', ['Tiêu đề', 'Người nhận', 'Người giao', 'Hạn', 'Ưu tiên', 'Trạng thái', 'Khách hàng', 'Cơ hội'],
                array_map(static fn(array $d): array => [$d['tieu_de'], $d['ten_nguoi_nhan'], $d['ten_nguoi_giao'], $d['han'], CongViecMo::UU_TIEN[$d['uu_tien']], CongViecMo::TRANG_THAI[$d['trang_thai']], $d['ten_khach_hang'], $d['ten_co_hoi']], $mo->tim_kiem($f, 5000, 0)));
        }
        $pt = new PhanTrang($mo->dem_tim_kiem($f));
        $this->hien('cong_viec/ds', ['tieu_de' => $toi ? 'Công việc của tôi' : 'Tất cả công việc', 'dong' => $mo->tim_kiem($f, $pt->kich_thuoc, $pt->lech), 'pt' => $pt, 'f' => $f, 'toi' => $toi,
            'nguoi' => CongViecMo::nguoi_nhan_duoc_chon(), 'TT' => CongViecMo::TRANG_THAI, 'UT' => CongViecMo::UU_TIEN]);
    }

    public function tao_moi(array $t): void
    {
        $v = ['uu_tien' => 'trung_binh', 'nguoi_nhan_id' => (int) XacThuc::nguoi_dung()['id']];
        $ch = $this->nhap_so('co_hoi_id');
        if ($ch > 0 && ($c = (new CoHoiBanHangMo())->tim_cho_man_hinh($ch))) {
            $v += ['co_hoi_id' => $ch, 'khach_hang_id' => $c['khach_hang_id'], 'ten_khach_hang' => $c['ten_khach_hang'], 'ten_co_hoi' => $c['ten']];
        }
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            [$du, $loi] = $this->doc();
            if (!$loi) {
                $id = (new CongViecMo())->tao($du + ['trang_thai' => 'moi']);
                NhatKy::ghi('tao', 'cong_viec', $id, null, ['tieu_de' => $du['tieu_de'], 'nguoi_nhan_id' => $du['nguoi_nhan_id']]);
                Flash::thanh_cong('Đã giao việc.');
                $this->chuyen_huong('/cong-viec/' . $id);
            }
        }
        $this->bieu_mau('Thêm công việc', $v, $loi, null);
    }

    public function xem(array $t): void
    {
        $p = (new CongViecMo())->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $this->hien('cong_viec/xem', ['tieu_de' => $p['tieu_de'], 'p' => $p, 'TT' => CongViecMo::TRANG_THAI, 'UT' => CongViecMo::UU_TIEN]);
    }

    public function sua(array $t): void
    {
        $mo = new CongViecMo();
        $b = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $v = $b;
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            [$du, $loi] = $this->doc();
            if (!$loi && $this->nhap_so('phien_ban') !== (int) $b['phien_ban']) {
                $loi[] = 'Công việc vừa được người khác thay đổi. Hãy tải lại trang rồi sửa lại.';
            }
            if (!$loi) {
                $n = CoSoDuLieu::giao_dich(function () use ($mo, $b, $du): int {
                    $n = CoSoDuLieu::thuc_thi('UPDATE cong_viec SET phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND phien_ban = ? AND da_xoa = 0', [(int) $b['id'], CongTyHienTai::bat_buoc(), (int) $b['phien_ban']]);
                    if ($n === 1) {
                        $mo->cap_nhat((int) $b['id'], $du);
                    }
                    return $n;
                });
                if ($n === 1) {
                    NhatKy::ghi('sua', 'cong_viec', (int) $b['id']);
                    Flash::thanh_cong('Đã lưu công việc.');
                    $this->chuyen_huong('/cong-viec/' . $b['id']);
                }
                $loi[] = 'Công việc vừa được người khác thay đổi. Hãy tải lại trang.';
            }
        }
        $this->bieu_mau('Sửa công việc', $v, $loi, $b);
    }

    public function trang_thai(array $t): void
    {
        $p = (new CongViecMo())->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $tt = $this->nhap('trang_thai');
        if (!isset(CongViecMo::TRANG_THAI[$tt])) {
            $this->cu_xu_ly_loi(['Trạng thái không hợp lệ.'], '/cong-viec/' . $p['id']);
        }
        $xong = $tt === 'xong';
        CoSoDuLieu::thuc_thi('UPDATE cong_viec SET trang_thai = ?, ngay_xong = ' . ($xong ? 'NOW()' : 'NULL') . ', phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0', [$tt, (int) $p['id'], CongTyHienTai::bat_buoc()]);
        NhatKy::ghi('doi_trang_thai', 'cong_viec', (int) $p['id'], ['trang_thai' => $p['trang_thai']], ['trang_thai' => $tt]);
        Flash::thanh_cong('Đã chuyển sang "' . CongViecMo::TRANG_THAI[$tt] . '".');
        $this->chuyen_huong($this->nhap('ve') === 'ds' ? '/cong-viec-cua-toi' : '/cong-viec/' . $p['id']);
    }

    public function xoa(array $t): void
    {
        $mo = new CongViecMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $mo->xoa((int) $p['id']);
        NhatKy::ghi('xoa', 'cong_viec', (int) $p['id'], ['tieu_de' => $p['tieu_de']]);
        Flash::thanh_cong('Đã xóa công việc.');
        $this->chuyen_huong('/cong-viec');
    }

    /** @return array{0:array,1:string[]} */
    private function doc(): array
    {
        $loi = [];
        $tieu = trim($this->nhap('tieu_de'));
        if ($tieu === '' || mb_strlen($tieu) > 200) {
            $loi[] = 'Hãy nhập tiêu đề (tối đa 200 ký tự).';
        }
        $mt = trim($this->nhap('mo_ta'));
        if (mb_strlen($mt) > 2000) {
            $loi[] = 'Mô tả tối đa 2000 ký tự.';
        }
        $nn = $this->nhap_so('nguoi_nhan_id');
        if (!in_array($nn, array_map('intval', array_column(CongViecMo::nguoi_nhan_duoc_chon(), 'id')), true)) {
            $loi[] = 'Hãy chọn người nhận việc đang hoạt động.';
        }
        $han = $this->nhap('han');
        if ($han !== '' && !KiemTra::ngay($han)) {
            $loi[] = 'Hạn không hợp lệ.';
            $han = '';
        }
        $ut = $this->nhap('uu_tien', 'trung_binh');
        if (!isset(CongViecMo::UU_TIEN[$ut])) {
            $loi[] = 'Mức ưu tiên không hợp lệ.';
            $ut = 'trung_binh';
        }
        $kh = $this->nhap_so('khach_hang_id');
        if ($kh > 0 && !(new DoiTacMo())->tim_cho_man_hinh($kh, 'khach_hang')) {
            $loi[] = 'Khách hàng không hợp lệ.';
        }
        $ch = $this->nhap_so('co_hoi_id');
        if ($ch > 0) {
            $c = (new CoHoiBanHangMo())->tim_cho_man_hinh($ch);
            if (!$c) {
                $loi[] = 'Cơ hội không hợp lệ.';
            } elseif ($kh === 0) {
                $kh = (int) $c['khach_hang_id'];
            }
        }
        return [['tieu_de' => $tieu, 'mo_ta' => $mt ?: null, 'nguoi_nhan_id' => $nn, 'han' => $han ?: null, 'uu_tien' => $ut, 'khach_hang_id' => $kh ?: null, 'co_hoi_id' => $ch ?: null], $loi];
    }

    private function bieu_mau(string $tieu_de, array $v, array $loi, ?array $b): void
    {
        $this->hien('cong_viec/bieu_mau', ['tieu_de' => $tieu_de, 'v' => $v, 'loi' => $loi, 'b' => $b, 'nguoi' => CongViecMo::nguoi_nhan_duoc_chon(), 'UT' => CongViecMo::UU_TIEN]);
    }
}

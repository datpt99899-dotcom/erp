<?php
declare(strict_types=1);

final class SuKienCrmController extends Controller
{
    public function ds(array $t): void
    {
        $mo = new SuKienCrmMo();
        $f = ['q' => $this->nhap('q'), 'loai' => $this->nhap('loai'), 'tt' => $this->nhap('tt'), 'khach_hang' => $this->nhap_so('khach_hang'), 'co_hoi' => $this->nhap_so('co_hoi')];
        if ($this->nhap('xuat') === '1') {
            $this->xuat_excel('crm.xuat', 'su_kien_crm', 'Sự kiện', ['Loại', 'Tiêu đề', 'Khách hàng', 'Cơ hội', 'Hạn', 'Trạng thái'],
                array_map(static fn(array $d): array => [SuKienCrmMo::LOAI[$d['loai']], $d['tieu_de'], $d['ten_khach_hang'], $d['ten_co_hoi'], $d['han'], (int) $d['da_xong'] ? 'Đã xong' : 'Chưa xong'], $mo->tim_kiem($f, 5000, 0)));
        }
        $pt = new PhanTrang($mo->dem_tim_kiem($f));
        $this->hien('su_kien_crm/ds', ['tieu_de' => 'Sự kiện chăm sóc', 'dong' => $mo->tim_kiem($f, $pt->kich_thuoc, $pt->lech), 'pt' => $pt, 'f' => $f, 'LOAI' => SuKienCrmMo::LOAI, 'qua_han' => $mo->dem_qua_han()]);
    }

    public function tao_moi(array $t): void
    {
        $v = ['loai' => 'goi_dien', 'han' => date('Y-m-d'), 'chi_nhanh_id' => (PhamViDuLieu::chi_nhanh_duoc_dung()[0]['id'] ?? 0)];
        $ch = $this->nhap_so('co_hoi_id');
        if ($ch > 0 && ($c = (new CoHoiBanHangMo())->tim_cho_man_hinh($ch))) {
            $v += ['co_hoi_id' => $ch, 'khach_hang_id' => $c['khach_hang_id'], 'ten_khach_hang' => $c['ten_khach_hang'], 'chi_nhanh_id' => $c['chi_nhanh_id']];
        } elseif (($kh = $this->nhap_so('khach_hang_id')) > 0 && ($d = (new DoiTacMo())->tim_cho_man_hinh($kh, 'khach_hang'))) {
            $v += ['khach_hang_id' => $kh, 'ten_khach_hang' => $d['ten']];
        }
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            [$du, $loi] = $this->doc();
            if (!$loi) {
                $id = (new SuKienCrmMo())->tao($du + ['da_xong' => 0]);
                NhatKy::ghi('tao', 'su_kien_crm', $id, null, ['tieu_de' => $du['tieu_de']]);
                Flash::thanh_cong('Đã thêm sự kiện.');
                $this->chuyen_huong($du['co_hoi_id'] ? '/co-hoi-ban-hang/' . $du['co_hoi_id'] : '/su-kien-crm');
            }
        }
        $this->bieu_mau('Thêm sự kiện chăm sóc', $v, $loi, null);
    }

    public function sua(array $t): void
    {
        $mo = new SuKienCrmMo();
        $b = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $v = $b;
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            [$du, $loi] = $this->doc();
            if (!$loi && $this->nhap_so('phien_ban') !== (int) $b['phien_ban']) {
                $loi[] = 'Sự kiện vừa được người khác thay đổi. Hãy tải lại trang rồi sửa lại.';
            }
            if (!$loi) {
                $n = CoSoDuLieu::giao_dich(function () use ($mo, $b, $du): int {
                    $n = CoSoDuLieu::thuc_thi('UPDATE su_kien_crm SET phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND phien_ban = ? AND da_xoa = 0', [(int) $b['id'], CongTyHienTai::bat_buoc(), (int) $b['phien_ban']]);
                    if ($n === 1) {
                        $mo->cap_nhat((int) $b['id'], $du);
                    }
                    return $n;
                });
                if ($n === 1) {
                    NhatKy::ghi('sua', 'su_kien_crm', (int) $b['id']);
                    Flash::thanh_cong('Đã lưu sự kiện.');
                    $this->chuyen_huong('/su-kien-crm');
                }
                $loi[] = 'Sự kiện vừa được người khác thay đổi. Hãy tải lại trang.';
            }
        }
        $this->bieu_mau('Sửa sự kiện', $v, $loi, $b);
    }

    /** Đánh dấu xong / mở lại. */
    public function hoan_thanh(array $t): void
    {
        $p = (new SuKienCrmMo())->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $xong = $this->nhap('xong') === '1' ? 1 : 0;
        CoSoDuLieu::thuc_thi('UPDATE su_kien_crm SET da_xong = ?, ngay_xong = ' . ($xong ? 'NOW()' : 'NULL') . ', phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0', [$xong, (int) $p['id'], CongTyHienTai::bat_buoc()]);
        NhatKy::ghi($xong ? 'hoan_thanh' : 'mo_lai', 'su_kien_crm', (int) $p['id']);
        Flash::thanh_cong($xong ? 'Đã đánh dấu hoàn thành.' : 'Đã mở lại sự kiện.');
        $this->chuyen_huong($this->nhap('ve') === 'co_hoi' && $p['co_hoi_id'] ? '/co-hoi-ban-hang/' . $p['co_hoi_id'] : '/su-kien-crm');
    }

    public function xoa(array $t): void
    {
        $mo = new SuKienCrmMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $mo->xoa((int) $p['id']);
        NhatKy::ghi('xoa', 'su_kien_crm', (int) $p['id'], ['tieu_de' => $p['tieu_de']]);
        Flash::thanh_cong('Đã xóa sự kiện.');
        $this->chuyen_huong('/su-kien-crm');
    }

    /** @return array{0:array,1:string[]} */
    private function doc(): array
    {
        $loi = [];
        $loai = $this->nhap('loai');
        if (!isset(SuKienCrmMo::LOAI[$loai])) {
            $loi[] = 'Loại sự kiện không hợp lệ.';
            $loai = 'khac';
        }
        $tieu = trim($this->nhap('tieu_de'));
        if ($tieu === '' || mb_strlen($tieu) > 200) {
            $loi[] = 'Hãy nhập tiêu đề (tối đa 200 ký tự).';
        }
        $nd = trim($this->nhap('noi_dung'));
        if (mb_strlen($nd) > 1000) {
            $loi[] = 'Nội dung tối đa 1000 ký tự.';
        }
        $han = $this->nhap('han');
        if ($han !== '' && !KiemTra::ngay($han)) {
            $loi[] = 'Hạn không hợp lệ.';
            $han = '';
        }
        $cn = $this->nhap_so('chi_nhanh_id');
        if (!in_array($cn, array_map('intval', array_column(PhamViDuLieu::chi_nhanh_duoc_dung(), 'id')), true)) {
            $loi[] = 'Chi nhánh không hợp lệ.';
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
        return [['loai' => $loai, 'tieu_de' => $tieu, 'noi_dung' => $nd ?: null, 'chi_nhanh_id' => $cn, 'khach_hang_id' => $kh ?: null, 'co_hoi_id' => $ch ?: null, 'han' => $han ?: null], $loi];
    }

    private function bieu_mau(string $tieu_de, array $v, array $loi, ?array $b): void
    {
        $this->hien('su_kien_crm/bieu_mau', ['tieu_de' => $tieu_de, 'v' => $v, 'loi' => $loi, 'b' => $b, 'chi_nhanh' => PhamViDuLieu::chi_nhanh_duoc_dung(), 'LOAI' => SuKienCrmMo::LOAI]);
    }
}

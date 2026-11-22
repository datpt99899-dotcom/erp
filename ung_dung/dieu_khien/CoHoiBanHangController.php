<?php
declare(strict_types=1);

final class CoHoiBanHangController extends Controller
{
    public function ds(array $t): void
    {
        $mo = new CoHoiBanHangMo();
        $f = ['q' => $this->nhap('q'), 'gd' => $this->nhap('gd'), 'khach_hang' => $this->nhap_so('khach_hang')];
        if ($this->nhap('xuat') === '1') {
            $this->xuat_excel('crm.xuat', 'co_hoi_ban_hang', 'Cơ hội bán hàng', ['Số', 'Tên cơ hội', 'Khách hàng', 'Giai đoạn', 'Giá trị dự kiến', 'Xác suất (%)', 'Ngày dự kiến chốt'],
                array_map(static fn(array $d): array => [$d['so'], $d['ten'], $d['ten_khach_hang'], CoHoiBanHangMo::GIAI_DOAN[$d['giai_doan']], (float) $d['gia_tri_du_kien'], (int) $d['xac_suat'], $d['ngay_du_kien_chot']], $mo->tim_kiem($f, 5000, 0)));
        }
        $pt = new PhanTrang($mo->dem_tim_kiem($f));
        $this->hien('co_hoi_ban_hang/ds', ['tieu_de' => 'Cơ hội bán hàng', 'dong' => $mo->tim_kiem($f, $pt->kich_thuoc, $pt->lech), 'pt' => $pt, 'f' => $f, 'tong' => $mo->tong_hop($f), 'GD' => CoHoiBanHangMo::GIAI_DOAN]);
    }

    public function xem(array $t): void
    {
        $p = (new CoHoiBanHangMo())->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $sk = (new SuKienCrmMo())->tim_kiem(['co_hoi' => (int) $p['id']], 100, 0);
        $this->hien('co_hoi_ban_hang/xem', ['tieu_de' => 'Cơ hội ' . $p['so'], 'p' => $p, 'sk' => $sk, 'GD' => CoHoiBanHangMo::GIAI_DOAN, 'LOAI' => SuKienCrmMo::LOAI]);
    }

    public function tao_moi(array $t): void
    {
        $v = ['giai_doan' => 'moi', 'xac_suat' => 10, 'chi_nhanh_id' => (PhamViDuLieu::chi_nhanh_duoc_dung()[0]['id'] ?? 0)];
        $kh = $this->nhap_so('khach_hang_id');
        if ($kh > 0 && ($d = (new DoiTacMo())->tim_cho_man_hinh($kh, 'khach_hang'))) {
            $v += ['khach_hang_id' => $kh, 'ten_khach_hang' => $d['ten']];
        }
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            [$du, $loi] = $this->doc();
            if (!$loi) {
                $mo = new CoHoiBanHangMo();
                $id = CoSoDuLieu::giao_dich(fn(): int => $mo->tao($du + ['so' => DaySo::tiep_theo('co_hoi_ban_hang'), 'giai_doan' => 'moi', 'xac_suat' => CoHoiBanHangMo::XAC_SUAT['moi']]));
                NhatKy::ghi('tao', 'co_hoi_ban_hang', $id, null, ['ten' => $du['ten']]);
                Flash::thanh_cong('Đã tạo cơ hội bán hàng.');
                $this->chuyen_huong('/co-hoi-ban-hang/' . $id);
            }
        }
        $this->bieu_mau('Thêm cơ hội bán hàng', $v, $loi, null);
    }

    public function sua(array $t): void
    {
        $mo = new CoHoiBanHangMo();
        $b = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $v = $b;
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            [$du, $loi] = $this->doc();
            if (!$loi && $this->nhap_so('phien_ban') !== (int) $b['phien_ban']) {
                $loi[] = 'Cơ hội vừa được người khác thay đổi. Hãy tải lại trang rồi sửa lại.';
            }
            if (!$loi) {
                $n = CoSoDuLieu::giao_dich(function () use ($mo, $b, $du): int {
                    $n = CoSoDuLieu::thuc_thi('UPDATE co_hoi_ban_hang SET phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND phien_ban = ? AND da_xoa = 0', [(int) $b['id'], CongTyHienTai::bat_buoc(), (int) $b['phien_ban']]);
                    if ($n === 1) {
                        $mo->cap_nhat((int) $b['id'], $du);
                    }
                    return $n;
                });
                if ($n === 1) {
                    NhatKy::ghi('sua', 'co_hoi_ban_hang', (int) $b['id']);
                    Flash::thanh_cong('Đã lưu cơ hội.');
                    $this->chuyen_huong('/co-hoi-ban-hang/' . $b['id']);
                }
                $loi[] = 'Cơ hội vừa được người khác thay đổi. Hãy tải lại trang.';
            }
        }
        $this->bieu_mau('Sửa cơ hội ' . $b['so'], $v, $loi, $b);
    }

    /** Chuyển giai đoạn (cần quyền sửa). Thua phải có lý do. */
    public function giai_doan(array $t): void
    {
        $mo = new CoHoiBanHangMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $gd = $this->nhap('giai_doan');
        $ly = trim($this->nhap('ly_do_thua'));
        if (!isset(CoHoiBanHangMo::GIAI_DOAN[$gd])) {
            $this->cu_xu_ly_loi(['Giai đoạn không hợp lệ.'], '/co-hoi-ban-hang/' . $p['id']);
        }
        if ($gd === 'thua' && ($ly === '' || mb_strlen($ly) > 300)) {
            $this->cu_xu_ly_loi(['Hãy nhập lý do thua (tối đa 300 ký tự).'], '/co-hoi-ban-hang/' . $p['id']);
        }
        $n = CoSoDuLieu::thuc_thi('UPDATE co_hoi_ban_hang SET giai_doan = ?, xac_suat = ?, ly_do_thua = ?, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0',
            [$gd, CoHoiBanHangMo::XAC_SUAT[$gd], $gd === 'thua' ? $ly : null, (int) $p['id'], CongTyHienTai::bat_buoc()]);
        if ($n !== 1 && $p['giai_doan'] !== $gd) {
            $this->cu_xu_ly_loi(['Không cập nhật được cơ hội.'], '/co-hoi-ban-hang/' . $p['id']);
        }
        NhatKy::ghi('doi_giai_doan', 'co_hoi_ban_hang', (int) $p['id'], ['giai_doan' => $p['giai_doan']], ['giai_doan' => $gd]);
        Flash::thanh_cong('Đã chuyển sang giai đoạn "' . CoHoiBanHangMo::GIAI_DOAN[$gd] . '".');
        $this->chuyen_huong('/co-hoi-ban-hang/' . $p['id']);
    }

    public function xoa(array $t): void
    {
        $mo = new CoHoiBanHangMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM su_kien_crm WHERE cong_ty_id = ? AND co_hoi_id = ? AND da_xoa = 0', [CongTyHienTai::bat_buoc(), (int) $p['id']]) > 0) {
            $this->cu_xu_ly_loi(['Cơ hội còn sự kiện chăm sóc. Hãy xóa các sự kiện trước.'], '/co-hoi-ban-hang/' . $p['id']);
        }
        $mo->xoa((int) $p['id']);
        NhatKy::ghi('xoa', 'co_hoi_ban_hang', (int) $p['id'], ['so' => $p['so']]);
        Flash::thanh_cong('Đã xóa cơ hội ' . $p['so'] . '.');
        $this->chuyen_huong('/co-hoi-ban-hang');
    }

    /** @return array{0:array,1:string[]} */
    private function doc(): array
    {
        $loi = [];
        $ten = trim($this->nhap('ten'));
        if ($ten === '' || mb_strlen($ten) > 200) {
            $loi[] = 'Hãy nhập tên cơ hội (tối đa 200 ký tự).';
        }
        $kh = $this->nhap_so('khach_hang_id');
        $d = $kh > 0 ? (new DoiTacMo())->tim_cho_man_hinh($kh, 'khach_hang') : null;
        if (!$d || !(int) $d['dang_hoat_dong']) {
            $loi[] = 'Hãy chọn khách hàng đang hoạt động.';
        }
        $gt = str_replace([',', ' '], '', $this->nhap('gia_tri_du_kien'));
        if ($gt === '') {
            $gt = '0';
        }
        if (!is_numeric($gt) || (float) $gt < 0 || (float) $gt > 999999999999) {
            $loi[] = 'Giá trị dự kiến không hợp lệ.';
            $gt = 0;
        }
        $ngay = $this->nhap('ngay_du_kien_chot');
        if ($ngay !== '' && !KiemTra::ngay($ngay)) {
            $loi[] = 'Ngày dự kiến chốt không hợp lệ.';
            $ngay = '';
        }
        $cn = $this->nhap_so('chi_nhanh_id');
        if (!in_array($cn, array_map('intval', array_column(PhamViDuLieu::chi_nhanh_duoc_dung(), 'id')), true)) {
            $loi[] = 'Chi nhánh không hợp lệ.';
        }
        $gc = trim($this->nhap('ghi_chu'));
        if (mb_strlen($gc) > 1000) {
            $loi[] = 'Ghi chú tối đa 1000 ký tự.';
        }
        return [['ten' => $ten, 'khach_hang_id' => $kh, 'chi_nhanh_id' => $cn, 'gia_tri_du_kien' => round((float) $gt, 2), 'ngay_du_kien_chot' => $ngay ?: null, 'ghi_chu' => $gc ?: null], $loi];
    }

    private function bieu_mau(string $tieu_de, array $v, array $loi, ?array $b): void
    {
        $this->hien('co_hoi_ban_hang/bieu_mau', ['tieu_de' => $tieu_de, 'v' => $v, 'loi' => $loi, 'b' => $b, 'chi_nhanh' => PhamViDuLieu::chi_nhanh_duoc_dung()]);
    }
}

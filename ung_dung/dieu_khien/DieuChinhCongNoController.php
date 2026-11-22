<?php
declare(strict_types=1);

final class DieuChinhCongNoController extends Controller
{
    private const NHOM = ['khach_hang' => 'Khách hàng (phải thu)', 'nha_cung_cap' => 'Nhà cung cấp (phải trả)'];
    private const KIEU = ['tang' => 'Tăng nợ', 'giam' => 'Giảm nợ'];

    public function ds(array $t): void
    {
        $mo = new DieuChinhCongNoMo();
        $f = ['q' => $this->nhap('q'), 'nhom' => $this->nhap('nhom'), 'tt' => $this->nhap('tt'), 'doi_tac' => $this->nhap_so('doi_tac')];
        if ($this->nhap('xuat') === '1') {
            $this->xuat_excel('dieu_chinh_cong_no.xuat', 'dieu_chinh_cong_no', 'Điều chỉnh công nợ', ['Số', 'Ngày', 'Đối tác', 'Nhóm công nợ', 'Kiểu', 'Số tiền', 'Lý do', 'Trạng thái'],
                array_map(static fn(array $d): array => [$d['so'], $d['ngay'], $d['ten_doi_tac'], self::NHOM[$d['nhom_cong_no']], self::KIEU[$d['kieu']], (float) $d['so_tien'], $d['ly_do'], (int) $d['da_ghi_so'] ? 'Đã ghi sổ' : 'Nháp'], $mo->tim_kiem($f, 5000, 0)));
        }
        $pt = new PhanTrang($mo->dem_tim_kiem($f));
        $this->hien('dieu_chinh_cong_no/ds', ['tieu_de' => 'Điều chỉnh công nợ', 'dong' => $mo->tim_kiem($f, $pt->kich_thuoc, $pt->lech), 'pt' => $pt, 'f' => $f, 'NHOM' => self::NHOM, 'KIEU' => self::KIEU]);
    }

    public function xem(array $t): void
    {
        $p = (new DieuChinhCongNoMo())->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $this->hien('dieu_chinh_cong_no/xem', ['tieu_de' => 'Phiếu ' . $p['so'], 'p' => $p, 'NHOM' => self::NHOM, 'KIEU' => self::KIEU]);
    }

    public function tao_moi(array $t): void
    {
        $v = ['ngay' => date('Y-m-d'), 'nhom_cong_no' => $this->nhap('nhom') === 'nha_cung_cap' ? 'nha_cung_cap' : 'khach_hang', 'kieu' => 'giam', 'chi_nhanh_id' => (PhamViDuLieu::chi_nhanh_duoc_dung()[0]['id'] ?? 0)];
        $dt = $this->nhap_so('doi_tac_id');
        if ($dt > 0 && ($d = (new DoiTacMo())->tim_cho_man_hinh($dt, 'tat_ca'))) {
            $v += ['doi_tac_id' => $dt, 'ten_doi_tac' => $d['ten']];
        }
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            [$du, $loi] = $this->doc();
            if (!$loi) {
                $mo = new DieuChinhCongNoMo();
                $id = CoSoDuLieu::giao_dich(fn(): int => $mo->tao($du + ['so' => DaySo::tiep_theo('dieu_chinh_cong_no'), 'da_ghi_so' => 0]));
                NhatKy::ghi('tao', 'dieu_chinh_cong_no', $id, null, ['so_tien' => $du['so_tien'], 'kieu' => $du['kieu']]);
                Flash::thanh_cong('Đã lưu phiếu điều chỉnh (nháp). Bấm "Ghi sổ" để công nợ có hiệu lực.');
                $this->chuyen_huong('/dieu-chinh-cong-no/' . $id);
            }
        }
        $this->bieu_mau('Thêm phiếu điều chỉnh công nợ', $v, $loi, null);
    }

    public function sua(array $t): void
    {
        $mo = new DieuChinhCongNoMo();
        $b = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) $b['da_ghi_so']) {
            $this->cu_xu_ly_loi(['Phiếu đã ghi sổ. Hãy bỏ ghi sổ trước khi sửa.'], '/dieu-chinh-cong-no/' . $b['id']);
        }
        $v = $b + ['ten_doi_tac' => $b['ten_doi_tac']];
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            [$du, $loi] = $this->doc();
            if (!$loi && $this->nhap_so('phien_ban') !== (int) $b['phien_ban']) {
                $loi[] = 'Phiếu vừa được người khác thay đổi. Hãy tải lại trang rồi sửa lại.';
            }
            if (!$loi) {
                $n = CoSoDuLieu::giao_dich(function () use ($mo, $b, $du): int {
                    $n = CoSoDuLieu::thuc_thi('UPDATE dieu_chinh_cong_no SET phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND phien_ban = ? AND da_ghi_so = 0 AND da_xoa = 0', [(int) $b['id'], CongTyHienTai::bat_buoc(), (int) $b['phien_ban']]);
                    if ($n === 1) {
                        $mo->cap_nhat((int) $b['id'], $du);
                    }
                    return $n;
                });
                if ($n === 1) {
                    NhatKy::ghi('sua', 'dieu_chinh_cong_no', (int) $b['id']);
                    Flash::thanh_cong('Đã lưu phiếu.');
                    $this->chuyen_huong('/dieu-chinh-cong-no/' . $b['id']);
                }
                $loi[] = 'Phiếu vừa được người khác thay đổi hoặc đã ghi sổ. Hãy tải lại trang.';
            }
        }
        $this->bieu_mau('Sửa phiếu ' . $b['so'], $v, $loi, $b);
    }

    /** @return array{0:array,1:string[]} */
    private function doc(): array
    {
        $loi = [];
        $ngay = $this->nhap('ngay');
        if (!KiemTra::ngay($ngay)) {
            $loi[] = 'Ngày phiếu không hợp lệ.';
            $ngay = date('Y-m-d');
        }
        $nhom = $this->nhap('nhom_cong_no') === 'nha_cung_cap' ? 'nha_cung_cap' : 'khach_hang';
        $kieu = $this->nhap('kieu') === 'tang' ? 'tang' : 'giam';
        $dt = $this->nhap_so('doi_tac_id');
        $d = $dt > 0 ? (new DoiTacMo())->tim_cho_man_hinh($dt, $nhom === 'khach_hang' ? 'khach_hang' : 'nha_cung_cap') : null;
        if (!$d || !(int) $d['dang_hoat_dong']) {
            $loi[] = 'Hãy chọn ' . ($nhom === 'khach_hang' ? 'khách hàng' : 'nhà cung cấp') . ' đang hoạt động.';
        }
        $st = str_replace([',', ' '], '', $this->nhap('so_tien'));
        if (!is_numeric($st) || (float) $st <= 0 || (float) $st > 999999999999) {
            $loi[] = 'Số tiền phải lớn hơn 0.';
            $st = 0;
        }
        $cn = $this->nhap_so('chi_nhanh_id');
        if (!in_array($cn, array_map('intval', array_column(PhamViDuLieu::chi_nhanh_duoc_dung(), 'id')), true)) {
            $loi[] = 'Chi nhánh không hợp lệ.';
        }
        $ly = trim($this->nhap('ly_do'));
        if ($ly === '' || mb_strlen($ly) > 500) {
            $loi[] = 'Hãy nhập lý do điều chỉnh (tối đa 500 ký tự).';
        }
        return [['ngay' => $ngay, 'chi_nhanh_id' => $cn, 'doi_tac_id' => $dt, 'nhom_cong_no' => $nhom, 'kieu' => $kieu, 'so_tien' => round((float) $st, 2), 'ly_do' => $ly], $loi];
    }

    private function bieu_mau(string $tieu_de, array $v, array $loi, ?array $b): void
    {
        $this->hien('dieu_chinh_cong_no/bieu_mau', ['tieu_de' => $tieu_de, 'v' => $v, 'loi' => $loi, 'b' => $b, 'chi_nhanh' => PhamViDuLieu::chi_nhanh_duoc_dung(), 'NHOM' => self::NHOM, 'KIEU' => self::KIEU]);
    }

    public function ghi_so(array $t): void
    {
        $p = (new DieuChinhCongNoMo())->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        try {
            KhoaSo::bat_buoc($p['ngay']);
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/dieu-chinh-cong-no/' . $p['id']);
        }
        $n = CoSoDuLieu::thuc_thi('UPDATE dieu_chinh_cong_no SET da_ghi_so = 1, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_ghi_so = 0 AND da_xoa = 0', [(int) $p['id'], CongTyHienTai::bat_buoc()]);
        if ($n !== 1) {
            $this->cu_xu_ly_loi(['Phiếu này đã được ghi sổ.'], '/dieu-chinh-cong-no/' . $p['id']);
        }
        NhatKy::ghi('ghi_so', 'dieu_chinh_cong_no', (int) $p['id'], null, ['kieu' => $p['kieu'], 'so_tien' => $p['so_tien']]);
        Flash::thanh_cong('Đã ghi sổ: công nợ của ' . $p['ten_doi_tac'] . ' đã được điều chỉnh.');
        $this->chuyen_huong('/dieu-chinh-cong-no/' . $p['id']);
    }

    public function bo_ghi_so(array $t): void
    {
        $p = (new DieuChinhCongNoMo())->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        try {
            KhoaSo::bat_buoc($p['ngay']);
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/dieu-chinh-cong-no/' . $p['id']);
        }
        $n = CoSoDuLieu::thuc_thi('UPDATE dieu_chinh_cong_no SET da_ghi_so = 0, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_ghi_so = 1 AND da_xoa = 0', [(int) $p['id'], CongTyHienTai::bat_buoc()]);
        if ($n !== 1) {
            $this->cu_xu_ly_loi(['Phiếu này chưa ghi sổ.'], '/dieu-chinh-cong-no/' . $p['id']);
        }
        NhatKy::ghi('bo_ghi_so', 'dieu_chinh_cong_no', (int) $p['id']);
        Flash::thanh_cong('Đã bỏ ghi sổ phiếu điều chỉnh.');
        $this->chuyen_huong('/dieu-chinh-cong-no/' . $p['id']);
    }

    public function xoa(array $t): void
    {
        $mo = new DieuChinhCongNoMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) $p['da_ghi_so']) {
            $this->cu_xu_ly_loi(['Phiếu đã ghi sổ. Hãy bỏ ghi sổ trước khi xóa.'], '/dieu-chinh-cong-no/' . $p['id']);
        }
        $mo->xoa((int) $p['id']);
        NhatKy::ghi('xoa', 'dieu_chinh_cong_no', (int) $p['id'], ['so' => $p['so']]);
        Flash::thanh_cong('Đã xóa phiếu ' . $p['so'] . '.');
        $this->chuyen_huong('/dieu-chinh-cong-no');
    }
}

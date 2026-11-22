<?php
declare(strict_types=1);

final class NopThueController extends Controller
{
    public function ds(array $t): void
    {
        $mo = new NopThueMo();
        $f = ['loai' => $this->nhap('loai'), 'nam' => $this->nhap_so('nam'), 'tt' => $this->nhap('tt')];
        if ($this->nhap('xuat') === '1') {
            $this->xuat_excel('nop_thue.xuat', 'nop_thue', 'Nộp thuế', ['Số', 'Ngày', 'Loại thuế', 'Kỳ', 'Số tiền', 'Phiếu chi', 'Trạng thái'],
                array_map(static fn(array $d): array => [$d['so'], $d['ngay'], ToKhaiThue::LOAI[$d['loai_thue']], $d['thang'] . '/' . $d['nam'], (float) $d['so_tien'], $d['so_phieu_chi'], (int) $d['phieu_chi_da_ghi'] ? 'Đã nộp' : 'Chưa nộp'], $mo->tim_kiem($f, 5000, 0)));
        }
        $pt = new PhanTrang($mo->dem_tim_kiem($f));
        $this->hien('nop_thue/ds', ['tieu_de' => 'Nộp thuế', 'dong' => $mo->tim_kiem($f, $pt->kich_thuoc, $pt->lech), 'pt' => $pt, 'f' => $f, 'LOAI' => ToKhaiThue::LOAI]);
    }

    /** Gợi ý số thuế còn phải nộp của kỳ (theo tờ khai tháng): GTGT và TNCN. */
    public function goi_y(array $t): void
    {
        $loai = $this->nhap('loai_thue');
        $thang = max(1, min(12, $this->nhap_so('thang')));
        $nam = max(2000, min(2100, $this->nhap_so('nam')));
        if (!in_array($loai, ['gtgt', 'tncn'], true)) {
            $this->json(['ok' => false]);
        }
        $kq = ToKhaiThue::tinh($nam, 'thang', $thang);
        $phai = $loai === 'gtgt' ? $kq['gtgt_phai_nop'] : $kq['tncn'];
        $da = (float) ($kq['da_nop'][$loai] ?? 0);
        $this->json(['ok' => true, 'phai_nop' => round((float) $phai, 2), 'da_nop' => round($da, 2), 'con_lai' => max(0.0, round((float) $phai - $da, 2))]);
    }

    public function tao_moi(array $t): void
    {
        $v = ['ngay' => date('Y-m-d'), 'nam' => (int) date('Y'), 'thang' => (int) date('n'), 'loai_thue' => 'gtgt', 'chi_nhanh_id' => (PhamViDuLieu::chi_nhanh_duoc_dung()[0]['id'] ?? 0)];
        if (isset(ToKhaiThue::LOAI[$this->nhap('loai_thue')])) {
            $v['loai_thue'] = $this->nhap('loai_thue');
            $nam = $this->nhap_so('nam') ?: $v['nam'];
            $thang = max(1, min(12, $this->nhap_so('thang') ?: $v['thang']));
            $kq = ToKhaiThue::tinh($nam, 'thang', $thang);
            $v['nam'] = $nam;
            $v['thang'] = $thang;
            $v['so_tien'] = $v['loai_thue'] === 'gtgt' ? $kq['gtgt_phai_nop'] - $kq['da_nop']['gtgt'] : ($v['loai_thue'] === 'tncn' ? $kq['tncn'] - $kq['da_nop']['tncn'] : 0);
            $v['so_tien'] = max(0, $v['so_tien']);
        }
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            [$du, $quy, $loi] = $this->doc();
            if (!$loi) {
                $id = CoSoDuLieu::giao_dich(function () use ($du, $quy): int {
                    $so = DaySo::tiep_theo('nop_thue');
                    $pc = (new PhieuThuChiMo())->tao(['so' => DaySo::tiep_theo('phieu_chi'), 'loai' => 'chi', 'ngay' => $du['ngay'], 'chi_nhanh_id' => $du['chi_nhanh_id'], 'tai_khoan_id' => $quy, 'doi_tac_id' => null, 'ly_do_id' => PhieuThuChiMo::ly_do_theo_nhom('nop_thue'),
                        'nhom_cong_no' => 'nha_cung_cap', 'so_tien' => $du['so_tien'], 'so_tien_cong_no' => $du['so_tien'], 'dien_giai' => 'Nộp ' . mb_strtolower(ToKhaiThue::LOAI[$du['loai_thue']]) . ' kỳ ' . $du['thang'] . '/' . $du['nam'] . ' (' . $so . ')', 'da_ghi_so' => 0]);
                    return (new NopThueMo())->tao($du + ['so' => $so, 'phieu_chi_id' => $pc]);
                });
                NhatKy::ghi('tao', 'nop_thue', $id, null, ['loai' => $du['loai_thue'], 'so_tien' => $du['so_tien']]);
                Flash::thanh_cong('Đã tạo khoản nộp thuế và phiếu chi (nháp). Ghi sổ phiếu chi để trừ quỹ và xác nhận đã nộp.');
                $this->chuyen_huong('/nop-thue');
            }
        }
        $this->hien('nop_thue/bieu_mau', ['tieu_de' => 'Thêm khoản nộp thuế', 'v' => $v, 'loi' => $loi, 'LOAI' => ToKhaiThue::LOAI, 'chi_nhanh' => PhamViDuLieu::chi_nhanh_duoc_dung(),
            'quy' => array_values(array_filter((new PhieuThuChiMo())->cac_quy(), static fn(array $q): bool => (int) $q['dang_hoat_dong'] === 1))]);
    }

    public function xoa(array $t): void
    {
        $mo = new NopThueMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ($p['so_phieu_chi'] !== null && (int) $p['phieu_chi_da_ghi']) {
            $this->cu_xu_ly_loi(['Phiếu chi ' . $p['so_phieu_chi'] . ' đã ghi sổ. Hãy bỏ ghi sổ phiếu chi trước khi xóa khoản nộp thuế.'], '/nop-thue');
        }
        CoSoDuLieu::giao_dich(function () use ($mo, $p): void {
            if ($p['phieu_chi_id']) {
                (new PhieuThuChiMo())->xoa((int) $p['phieu_chi_id']);
            }
            $mo->xoa((int) $p['id']);
        });
        NhatKy::ghi('xoa', 'nop_thue', (int) $p['id'], ['so' => $p['so']]);
        Flash::thanh_cong('Đã xóa khoản nộp thuế ' . $p['so'] . ' và phiếu chi nháp đi kèm.');
        $this->chuyen_huong('/nop-thue');
    }

    /** @return array{0:array,1:int,2:string[]} */
    private function doc(): array
    {
        $loi = [];
        $ngay = $this->nhap('ngay');
        if (!KiemTra::ngay($ngay)) {
            $loi[] = 'Ngày nộp không hợp lệ.';
            $ngay = date('Y-m-d');
        }
        $loai = $this->nhap('loai_thue');
        if (!isset(ToKhaiThue::LOAI[$loai])) {
            $loi[] = 'Loại thuế không hợp lệ.';
            $loai = 'khac';
        }
        $nam = $this->nhap_so('nam');
        $thang = $this->nhap_so('thang');
        if ($nam < 2000 || $nam > 2100 || $thang < 1 || $thang > 12) {
            $loi[] = 'Kỳ thuế (tháng/năm) không hợp lệ.';
        }
        $cn = $this->nhap_so('chi_nhanh_id');
        if (!in_array($cn, array_map('intval', array_column(PhamViDuLieu::chi_nhanh_duoc_dung(), 'id')), true)) {
            $loi[] = 'Chi nhánh không hợp lệ.';
        }
        $st = str_replace([',', ' '], '', $this->nhap('so_tien'));
        if (!is_numeric($st) || (float) $st <= 0 || (float) $st > 999999999999) {
            $loi[] = 'Số tiền phải lớn hơn 0.';
            $st = 0;
        }
        $quy_id = $this->nhap_so('tai_khoan_id');
        if (!array_filter((new PhieuThuChiMo())->cac_quy(), static fn(array $q): bool => (int) $q['id'] === $quy_id && (int) $q['dang_hoat_dong'] === 1)) {
            $loi[] = 'Hãy chọn quỹ nộp thuế.';
        }
        $gc = trim($this->nhap('ghi_chu'));
        if (mb_strlen($gc) > 500) {
            $loi[] = 'Ghi chú tối đa 500 ký tự.';
        }
        return [['ngay' => $ngay, 'loai_thue' => $loai, 'nam' => $nam, 'thang' => $thang, 'chi_nhanh_id' => $cn, 'so_tien' => round((float) $st, 2), 'ghi_chu' => $gc ?: null], $quy_id, $loi];
    }
}

<?php
declare(strict_types=1);

/** Phiếu nhập / xuất kho khác (nhập đầu kỳ, nhập mua, xuất hủy, điều chỉnh). */
final class PhieuKhoController extends Controller
{
    private const LOAI = ['nhap' => ['Nhập kho', 'phieu_nhap_kho'], 'xuat' => ['Xuất kho', 'phieu_xuat_kho_khac']];

    public function ds(array $t): void
    {
        $mo = new PhieuKhoMo();
        $f = ['q' => $this->nhap('q'), 'loai' => $this->nhap('loai'), 'kho' => $this->nhap_so('kho'), 'tt' => $this->nhap('tt'), 'tu' => $this->nhap('tu'), 'den' => $this->nhap('den')];
        $pt = new PhanTrang($mo->dem_tim_kiem($f));
        $this->hien('phieu_kho/ds', ['tieu_de' => 'Phiếu nhập, xuất kho', 'dong' => $mo->tim_kiem($f, $pt->kich_thuoc, $pt->lech), 'pt' => $pt, 'f' => $f, 'kho' => PhamViDuLieu::kho_hoat_dong()]);
    }

    public function xem(array $t): void
    {
        $mo = new PhieuKhoMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $this->hien('phieu_kho/xem', ['tieu_de' => 'Phiếu ' . $p['so'], 'p' => $p, 'dong' => $mo->dong_cua((int) $p['id'])]);
    }

    public function tao_moi(array $t): void
    {
        $loai = $this->nhap('loai') === 'xuat' ? 'xuat' : 'nhap';
        $cn = PhamViDuLieu::chi_nhanh_duoc_dung();
        $v = ['loai' => $loai, 'ngay' => date('Y-m-d'), 'chi_nhanh_id' => $cn[0]['id'] ?? 0, 'dong' => []];
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            $loai = $this->nhap('loai') === 'xuat' ? 'xuat' : 'nhap';
            [$du, $dong, $loi] = $this->doc(null, $loai);
            if (!$loi) {
                $mo = new PhieuKhoMo();
                $id = CoSoDuLieu::giao_dich(function () use ($mo, $du, $dong, $loai): int {
                    $id = $mo->tao($du + ['so' => DaySo::tiep_theo(self::LOAI[$loai][1]), 'loai' => $loai, 'da_ghi_so' => 0]);
                    $mo->dat_dong($id, $dong);
                    return $id;
                });
                NhatKy::ghi('tao', 'phieu_kho', $id, null, ['loai' => $loai]);
                Flash::thanh_cong('Đã lưu phiếu (nháp). Bấm "Ghi sổ" để cập nhật tồn kho.');
                $this->chuyen_huong('/phieu-kho/' . $id);
            }
        }
        $this->bieu_mau(self::LOAI[$loai][0] === 'Nhập kho' ? 'Thêm phiếu nhập kho' : 'Thêm phiếu xuất kho khác', $v, $loi, null, $loai);
    }

    public function sua(array $t): void
    {
        $mo = new PhieuKhoMo();
        $b = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) $b['da_ghi_so']) {
            $this->cu_xu_ly_loi(['Phiếu đã ghi sổ. Hãy bỏ ghi sổ trước khi sửa.'], '/phieu-kho/' . $b['id']);
        }
        $v = $b + ['dong' => $mo->dong_cua((int) $b['id'])];
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST + ['so' => $b['so'], 'loai' => $b['loai']];
            [$du, $dong, $loi] = $this->doc($b, $b['loai']);
            if (!$loi && $this->nhap_so('phien_ban') !== (int) $b['phien_ban']) {
                $loi[] = 'Phiếu vừa được người khác thay đổi. Hãy tải lại trang rồi sửa lại.';
            }
            if (!$loi) {
                $ok = CoSoDuLieu::giao_dich(function () use ($mo, $b, $du, $dong): bool {
                    $n = CoSoDuLieu::thuc_thi('UPDATE phieu_kho SET phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND phien_ban = ? AND da_ghi_so = 0 AND da_xoa = 0',
                        [(int) $b['id'], CongTyHienTai::bat_buoc(), (int) $b['phien_ban']]);
                    if ($n !== 1) {
                        return false;
                    }
                    $mo->cap_nhat((int) $b['id'], $du);
                    $mo->dat_dong((int) $b['id'], $dong);
                    return true;
                });
                if ($ok) {
                    NhatKy::ghi('sua', 'phieu_kho', (int) $b['id']);
                    Flash::thanh_cong('Đã lưu phiếu.');
                    $this->chuyen_huong('/phieu-kho/' . $b['id']);
                }
                $loi[] = 'Phiếu vừa được người khác thay đổi hoặc đã ghi sổ. Hãy tải lại trang.';
            }
        }
        $this->bieu_mau('Sửa phiếu ' . $b['so'], $v, $loi, $b, $b['loai']);
    }

    /** @return array{0:array,1:array,2:string[]} */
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
        $kho = $this->nhap_so('kho_id');
        if ((int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM kho WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0 AND dang_hoat_dong = 1', [$kho, $ct]) === 0) {
            $loi[] = 'Hãy chọn kho.';
        }
        $dong = [];
        $gop = [];
        foreach (is_array($_POST['dong'] ?? null) ? $_POST['dong'] : [] as $d) {
            if (!is_array($d) || trim((string) ($d['mat_hang_id'] ?? '')) === '') {
                continue;
            }
            $mh = CoSoDuLieu::lay_mot('SELECT id, ma, ten, loai FROM mat_hang WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0', [(int) $d['mat_hang_id'], $ct]);
            $n = count($dong) + 1;
            if (!$mh) {
                $loi[] = "Dòng $n: mặt hàng không hợp lệ.";
                continue;
            }
            if ($mh['loai'] !== 'hang_hoa') {
                $loi[] = "Dòng $n: \"{$mh['ten']}\" là dịch vụ, không có tồn kho.";
                continue;
            }
            $sl = str_replace([',', ' '], '', trim((string) ($d['so_luong'] ?? '')));
            if (!is_numeric($sl) || (float) $sl <= 0 || (float) $sl > 999999999) {
                $loi[] = "Dòng $n ({$mh['ten']}): số lượng phải lớn hơn 0.";
                continue;
            }
            if (isset($gop[$mh['id']])) {
                $loi[] = "Mặt hàng \"{$mh['ten']}\" xuất hiện hai lần, hãy gộp thành một dòng.";
                continue;
            }
            $gop[$mh['id']] = true;
            $dong[] = ['mat_hang_id' => (int) $mh['id'], 'so_luong' => round((float) $sl, 3)];
        }
        if (!$dong && !$loi) {
            $loi[] = 'Phiếu cần ít nhất một dòng hàng.';
        }
        return [['ngay' => $ngay, 'chi_nhanh_id' => $cn, 'kho_id' => $kho, 'ly_do' => $this->nhap('ly_do') ?: null], $dong, $loi];
    }

    private function bieu_mau(string $tieu_de, array $v, array $loi, ?array $b, string $loai): void
    {
        if (isset($v['dong']) && is_array($v['dong']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $hien = [];
            foreach ($v['dong'] as $d) {
                if (is_array($d) && trim((string) ($d['mat_hang_id'] ?? '')) !== '' && ($mh = CoSoDuLieu::lay_mot(
                    'SELECT m.ma AS ma_mat_hang, m.ten AS ten_mat_hang, v.ten AS ten_don_vi FROM mat_hang m LEFT JOIN don_vi_tinh v ON v.id = m.don_vi_id AND v.cong_ty_id = m.cong_ty_id WHERE m.id = ? AND m.cong_ty_id = ?',
                    [(int) $d['mat_hang_id'], CongTyHienTai::bat_buoc()]))) {
                    $hien[] = $mh + $d;
                }
            }
            $v['dong'] = $hien;
        }
        $this->hien('phieu_kho/bieu_mau', ['tieu_de' => $tieu_de, 'v' => $v, 'loi' => $loi, 'b' => $b, 'loai' => $loai, 'chi_nhanh' => PhamViDuLieu::chi_nhanh_duoc_dung(), 'kho' => PhamViDuLieu::kho_hoat_dong()]);
    }

    public function ghi_so(array $t): void
    {
        $mo = new PhieuKhoMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $ct = CongTyHienTai::bat_buoc();
        try {
            CoSoDuLieu::giao_dich(function () use ($mo, $p, $ct): void {
                KhoaSo::bat_buoc($p['ngay']);
                if (CoSoDuLieu::thuc_thi('UPDATE phieu_kho SET da_ghi_so = 1, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_ghi_so = 0 AND da_xoa = 0', [(int) $p['id'], $ct]) !== 1) {
                    throw new KhoLoi('Phiếu này đã được ghi sổ.');
                }
                $dau = $p['loai'] === 'nhap' ? 1 : -1;
                $tong = [];
                foreach ($mo->dong_cua((int) $p['id']) as $l) {
                    $tong[(int) $l['mat_hang_id']] = ($tong[(int) $l['mat_hang_id']] ?? 0) + $dau * (float) $l['so_luong'];
                }
                KhoService::ap_dung('phieu_kho', (int) $p['id'], $p['ngay'], (int) $p['kho_id'], $tong);
            });
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/phieu-kho/' . $p['id']);
        }
        NhatKy::ghi('ghi_so', 'phieu_kho', (int) $p['id']);
        Flash::thanh_cong('Đã ghi sổ, tồn kho đã cập nhật.');
        $this->chuyen_huong('/phieu-kho/' . $p['id']);
    }

    public function bo_ghi_so(array $t): void
    {
        $p = (new PhieuKhoMo())->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $ct = CongTyHienTai::bat_buoc();
        try {
            CoSoDuLieu::giao_dich(function () use ($p, $ct): void {
                KhoaSo::bat_buoc($p['ngay']);
                if (CoSoDuLieu::thuc_thi('UPDATE phieu_kho SET da_ghi_so = 0, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_ghi_so = 1 AND da_xoa = 0', [(int) $p['id'], $ct]) !== 1) {
                    throw new KhoLoi('Phiếu này chưa ghi sổ.');
                }
                KhoService::hoan('phieu_kho', (int) $p['id']);
            });
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/phieu-kho/' . $p['id']);
        }
        NhatKy::ghi('bo_ghi_so', 'phieu_kho', (int) $p['id']);
        Flash::thanh_cong('Đã bỏ ghi sổ, tồn kho đã hoàn lại.');
        $this->chuyen_huong('/phieu-kho/' . $p['id']);
    }

    public function xoa(array $t): void
    {
        $mo = new PhieuKhoMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) $p['da_ghi_so']) {
            $this->cu_xu_ly_loi(['Phiếu đã ghi sổ. Hãy bỏ ghi sổ trước khi xóa.'], '/phieu-kho/' . $p['id']);
        }
        $mo->xoa((int) $p['id']);
        NhatKy::ghi('xoa', 'phieu_kho', (int) $p['id'], ['so' => $p['so']]);
        Flash::thanh_cong('Đã xóa phiếu ' . $p['so'] . '.');
        $this->chuyen_huong('/phieu-kho');
    }
}

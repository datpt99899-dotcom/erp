<?php
declare(strict_types=1);

/** Phiếu chuyển kho: lấy hàng ở kho đi, đưa vào kho đến. */
final class PhieuChuyenKhoController extends Controller
{
    public function ds(array $t): void
    {
        $mo = new PhieuChuyenKhoMo();
        $f = ['q' => $this->nhap('q'), 'kho' => $this->nhap_so('kho'), 'tt' => $this->nhap('tt'), 'tu' => $this->nhap('tu'), 'den' => $this->nhap('den')];
        $pt = new PhanTrang($mo->dem_tim_kiem($f));
        $this->hien('phieu_chuyen_kho/ds', ['tieu_de' => 'Phiếu chuyển kho', 'dong' => $mo->tim_kiem($f, $pt->kich_thuoc, $pt->lech), 'pt' => $pt, 'f' => $f, 'kho' => PhamViDuLieu::kho_hoat_dong()]);
    }

    public function xem(array $t): void
    {
        $mo = new PhieuChuyenKhoMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $this->hien('phieu_chuyen_kho/xem', ['tieu_de' => 'Phiếu ' . $p['so'], 'p' => $p, 'dong' => $mo->dong_cua((int) $p['id'])]);
    }

    public function tao_moi(array $t): void
    {
        $cn = PhamViDuLieu::chi_nhanh_duoc_dung();
        $v = ['ngay' => date('Y-m-d'), 'chi_nhanh_id' => $cn[0]['id'] ?? 0, 'dong' => []];
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            [$du, $dong, $loi] = $this->doc(null);
            if (!$loi) {
                $mo = new PhieuChuyenKhoMo();
                $id = CoSoDuLieu::giao_dich(function () use ($mo, $du, $dong): int {
                    $id = $mo->tao($du + ['so' => DaySo::tiep_theo('phieu_chuyen_kho'), 'da_ghi_so' => 0]);
                    $mo->dat_dong($id, $dong);
                    return $id;
                });
                NhatKy::ghi('tao', 'phieu_chuyen_kho', $id);
                Flash::thanh_cong('Đã lưu phiếu chuyển kho (nháp). Bấm "Ghi sổ" để chuyển hàng.');
                $this->chuyen_huong('/phieu-chuyen-kho/' . $id);
            }
        }
        $this->bieu_mau('Thêm phiếu chuyển kho', $v, $loi, null);
    }

    public function sua(array $t): void
    {
        $mo = new PhieuChuyenKhoMo();
        $b = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) $b['da_ghi_so']) {
            $this->cu_xu_ly_loi(['Phiếu đã ghi sổ. Hãy bỏ ghi sổ trước khi sửa.'], '/phieu-chuyen-kho/' . $b['id']);
        }
        $v = $b + ['dong' => $mo->dong_cua((int) $b['id'])];
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST + ['so' => $b['so']];
            [$du, $dong, $loi] = $this->doc($b);
            if (!$loi && $this->nhap_so('phien_ban') !== (int) $b['phien_ban']) {
                $loi[] = 'Phiếu vừa được người khác thay đổi. Hãy tải lại trang rồi sửa lại.';
            }
            if (!$loi) {
                $ok = CoSoDuLieu::giao_dich(function () use ($mo, $b, $du, $dong): bool {
                    if (CoSoDuLieu::thuc_thi('UPDATE phieu_chuyen_kho SET phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND phien_ban = ? AND da_ghi_so = 0 AND da_xoa = 0', [(int) $b['id'], CongTyHienTai::bat_buoc(), (int) $b['phien_ban']]) !== 1) {
                        return false;
                    }
                    $mo->cap_nhat((int) $b['id'], $du);
                    $mo->dat_dong((int) $b['id'], $dong);
                    return true;
                });
                if ($ok) {
                    NhatKy::ghi('sua', 'phieu_chuyen_kho', (int) $b['id']);
                    Flash::thanh_cong('Đã lưu phiếu.');
                    $this->chuyen_huong('/phieu-chuyen-kho/' . $b['id']);
                }
                $loi[] = 'Phiếu vừa được người khác thay đổi hoặc đã ghi sổ. Hãy tải lại trang.';
            }
        }
        $this->bieu_mau('Sửa phiếu ' . $b['so'], $v, $loi, $b);
    }

    /** @return array{0:array,1:array,2:string[]} */
    private function doc(?array $b): array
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
        $di = $this->nhap_so('kho_di_id');
        $den = $this->nhap_so('kho_den_id');
        foreach ([['kho đi', $di], ['kho đến', $den]] as [$ten, $id]) {
            if ((int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM kho WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0 AND dang_hoat_dong = 1', [$id, $ct]) === 0) {
                $loi[] = "Hãy chọn $ten.";
            }
        }
        if ($di > 0 && $di === $den) {
            $loi[] = 'Kho đi và kho đến phải khác nhau.';
        }
        [$dong, $l2] = DongKho::doc(false);
        return [['ngay' => $ngay, 'chi_nhanh_id' => $cn, 'kho_di_id' => $di, 'kho_den_id' => $den, 'ly_do' => $this->nhap('ly_do') ?: null], $dong, array_merge($loi, $l2)];
    }

    private function bieu_mau(string $tieu_de, array $v, array $loi, ?array $b): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_array($v['dong'] ?? null)) {
            $v['dong'] = DongKho::lam_giau($v['dong']);
        }
        $this->hien('phieu_chuyen_kho/bieu_mau', ['tieu_de' => $tieu_de, 'v' => $v, 'loi' => $loi, 'b' => $b, 'chi_nhanh' => PhamViDuLieu::chi_nhanh_duoc_dung(), 'kho' => PhamViDuLieu::kho_hoat_dong()]);
    }

    public function ghi_so(array $t): void
    {
        $mo = new PhieuChuyenKhoMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $ct = CongTyHienTai::bat_buoc();
        try {
            CoSoDuLieu::giao_dich(function () use ($mo, $p, $ct): void {
                KhoaSo::bat_buoc($p['ngay']);
                if (CoSoDuLieu::thuc_thi('UPDATE phieu_chuyen_kho SET da_ghi_so = 1, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_ghi_so = 0 AND da_xoa = 0', [(int) $p['id'], $ct]) !== 1) {
                    throw new KhoLoi('Phiếu này đã được ghi sổ.');
                }
                $tong = [];
                foreach ($mo->dong_cua((int) $p['id']) as $l) {
                    $tong[(int) $l['mat_hang_id']] = (float) $l['so_luong'];
                }
                $gia = KhoService::ap_dung('chuyen_kho_xuat', (int) $p['id'], $p['ngay'], (int) $p['kho_di_id'], array_map(static fn(float $x): float => -$x, $tong));
                KhoService::ap_dung('chuyen_kho_nhap', (int) $p['id'], $p['ngay'], (int) $p['kho_den_id'], $tong, $gia); // chuyển kho giữ nguyên giá vốn
            });
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/phieu-chuyen-kho/' . $p['id']);
        }
        NhatKy::ghi('ghi_so', 'phieu_chuyen_kho', (int) $p['id']);
        Flash::thanh_cong('Đã ghi sổ, hàng đã chuyển từ ' . $p['ten_kho_di'] . ' sang ' . $p['ten_kho_den'] . '.');
        $this->chuyen_huong('/phieu-chuyen-kho/' . $p['id']);
    }

    public function bo_ghi_so(array $t): void
    {
        $p = (new PhieuChuyenKhoMo())->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $ct = CongTyHienTai::bat_buoc();
        try {
            CoSoDuLieu::giao_dich(function () use ($p, $ct): void {
                KhoaSo::bat_buoc($p['ngay']);
                if (CoSoDuLieu::thuc_thi('UPDATE phieu_chuyen_kho SET da_ghi_so = 0, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_ghi_so = 1 AND da_xoa = 0', [(int) $p['id'], $ct]) !== 1) {
                    throw new KhoLoi('Phiếu này chưa ghi sổ.');
                }
                KhoService::hoan('chuyen_kho_nhap', (int) $p['id']);
                KhoService::hoan('chuyen_kho_xuat', (int) $p['id']);
            });
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/phieu-chuyen-kho/' . $p['id']);
        }
        NhatKy::ghi('bo_ghi_so', 'phieu_chuyen_kho', (int) $p['id']);
        Flash::thanh_cong('Đã bỏ ghi sổ, hàng đã trả về kho đi.');
        $this->chuyen_huong('/phieu-chuyen-kho/' . $p['id']);
    }

    public function xoa(array $t): void
    {
        $mo = new PhieuChuyenKhoMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) $p['da_ghi_so']) {
            $this->cu_xu_ly_loi(['Phiếu đã ghi sổ. Hãy bỏ ghi sổ trước khi xóa.'], '/phieu-chuyen-kho/' . $p['id']);
        }
        $mo->xoa((int) $p['id']);
        NhatKy::ghi('xoa', 'phieu_chuyen_kho', (int) $p['id'], ['so' => $p['so']]);
        Flash::thanh_cong('Đã xóa phiếu ' . $p['so'] . '.');
        $this->chuyen_huong('/phieu-chuyen-kho');
    }
}

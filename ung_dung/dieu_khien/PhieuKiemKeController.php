<?php
declare(strict_types=1);

/** Phiếu kiểm kê: nhập số đếm thực tế, ghi sổ thì tồn kho được điều chỉnh cho khớp. */
final class PhieuKiemKeController extends Controller
{
    public function ds(array $t): void
    {
        $mo = new PhieuKiemKeMo();
        $f = ['q' => $this->nhap('q'), 'kho' => $this->nhap_so('kho'), 'tt' => $this->nhap('tt'), 'tu' => $this->nhap('tu'), 'den' => $this->nhap('den')];
        $pt = new PhanTrang($mo->dem_tim_kiem($f));
        $this->hien('phieu_kiem_ke/ds', ['tieu_de' => 'Phiếu kiểm kê', 'dong' => $mo->tim_kiem($f, $pt->kich_thuoc, $pt->lech), 'pt' => $pt, 'f' => $f, 'kho' => PhamViDuLieu::kho_hoat_dong()]);
    }

    public function xem(array $t): void
    {
        $mo = new PhieuKiemKeMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $this->hien('phieu_kiem_ke/xem', ['tieu_de' => 'Phiếu ' . $p['so'], 'p' => $p, 'dong' => $mo->dong_cua((int) $p['id'])]);
    }

    public function tao_moi(array $t): void
    {
        $cn = PhamViDuLieu::chi_nhanh_duoc_dung();
        $v = ['ngay' => date('Y-m-d'), 'chi_nhanh_id' => $cn[0]['id'] ?? 0, 'dong' => []];
        $nap = $this->nhap_so('nap_kho');
        if ($nap > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
            $v['kho_id'] = $nap;
            $v['dong'] = CoSoDuLieu::lay_tat_ca(
                'SELECT m.id AS mat_hang_id, m.ma AS ma_mat_hang, m.ten AS ten_mat_hang, v.ten AS ten_don_vi, t.so_luong FROM ton_kho t JOIN mat_hang m ON m.id = t.mat_hang_id AND m.cong_ty_id = t.cong_ty_id
                   LEFT JOIN don_vi_tinh v ON v.id = m.don_vi_id AND v.cong_ty_id = m.cong_ty_id WHERE t.cong_ty_id = ? AND t.kho_id = ? AND t.so_luong > 0 AND m.da_xoa = 0 ORDER BY m.ma LIMIT 300',
                [CongTyHienTai::bat_buoc(), $nap]
            );
        }
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            [$du, $dong, $loi] = $this->doc(null);
            if (!$loi) {
                $mo = new PhieuKiemKeMo();
                $id = CoSoDuLieu::giao_dich(function () use ($mo, $du, $dong): int {
                    $id = $mo->tao($du + ['so' => DaySo::tiep_theo('phieu_kiem_ke'), 'da_ghi_so' => 0]);
                    $mo->dat_dong($id, $dong);
                    return $id;
                });
                NhatKy::ghi('tao', 'phieu_kiem_ke', $id);
                Flash::thanh_cong('Đã lưu phiếu kiểm kê (nháp). Bấm "Ghi sổ" để điều chỉnh tồn kho theo số đếm.');
                $this->chuyen_huong('/phieu-kiem-ke/' . $id);
            }
        }
        $this->bieu_mau('Thêm phiếu kiểm kê', $v, $loi, null);
    }

    public function sua(array $t): void
    {
        $mo = new PhieuKiemKeMo();
        $b = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) $b['da_ghi_so']) {
            $this->cu_xu_ly_loi(['Phiếu đã ghi sổ. Hãy bỏ ghi sổ trước khi sửa.'], '/phieu-kiem-ke/' . $b['id']);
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
                    if (CoSoDuLieu::thuc_thi('UPDATE phieu_kiem_ke SET phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND phien_ban = ? AND da_ghi_so = 0 AND da_xoa = 0', [(int) $b['id'], CongTyHienTai::bat_buoc(), (int) $b['phien_ban']]) !== 1) {
                        return false;
                    }
                    $mo->cap_nhat((int) $b['id'], $du);
                    $mo->dat_dong((int) $b['id'], $dong);
                    return true;
                });
                if ($ok) {
                    NhatKy::ghi('sua', 'phieu_kiem_ke', (int) $b['id']);
                    Flash::thanh_cong('Đã lưu phiếu.');
                    $this->chuyen_huong('/phieu-kiem-ke/' . $b['id']);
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
        $kho = $this->nhap_so('kho_id');
        if ((int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM kho WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0 AND dang_hoat_dong = 1', [$kho, $ct]) === 0) {
            $loi[] = 'Hãy chọn kho.';
        }
        [$dong, $l2] = DongKho::doc(true);
        return [['ngay' => $ngay, 'chi_nhanh_id' => $cn, 'kho_id' => $kho, 'ly_do' => $this->nhap('ly_do') ?: null], $dong, array_merge($loi, $l2)];
    }

    private function bieu_mau(string $tieu_de, array $v, array $loi, ?array $b): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_array($v['dong'] ?? null)) {
            $v['dong'] = DongKho::lam_giau($v['dong']);
        }
        $this->hien('phieu_kiem_ke/bieu_mau', ['tieu_de' => $tieu_de, 'v' => $v, 'loi' => $loi, 'b' => $b, 'chi_nhanh' => PhamViDuLieu::chi_nhanh_duoc_dung(), 'kho' => PhamViDuLieu::kho_hoat_dong()]);
    }

    public function ghi_so(array $t): void
    {
        $mo = new PhieuKiemKeMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $ct = CongTyHienTai::bat_buoc();
        try {
            CoSoDuLieu::giao_dich(function () use ($mo, $p, $ct): void {
                KhoaSo::bat_buoc($p['ngay']);
                if (CoSoDuLieu::thuc_thi('UPDATE phieu_kiem_ke SET da_ghi_so = 1, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_ghi_so = 0 AND da_xoa = 0', [(int) $p['id'], $ct]) !== 1) {
                    throw new KhoLoi('Phiếu này đã được ghi sổ.');
                }
                $ct2 = CongTyHienTai::bat_buoc();
                $dong = $mo->dong_cua((int) $p['id']);
                usort($dong, static fn(array $x, array $y): int => (int) $x['mat_hang_id'] <=> (int) $y['mat_hang_id']);
                foreach ($dong as $l) {
                    $mh = (int) $l['mat_hang_id'];
                    CoSoDuLieu::thuc_thi('INSERT IGNORE INTO ton_kho (cong_ty_id, kho_id, mat_hang_id, so_luong) VALUES (?, ?, ?, 0)', [$ct2, (int) $p['kho_id'], $mh]);
                    $ton = (float) CoSoDuLieu::lay_gia_tri('SELECT so_luong FROM ton_kho WHERE cong_ty_id = ? AND kho_id = ? AND mat_hang_id = ? FOR UPDATE', [$ct2, (int) $p['kho_id'], $mh]);
                    $delta = round((float) $l['so_luong_thuc_te'] - $ton, 3);
                    CoSoDuLieu::thuc_thi('UPDATE phieu_kiem_ke_dong SET so_luong_so_sach = ?, chenh_lech = ? WHERE id = ? AND cong_ty_id = ?', [$ton, $delta, (int) $l['id'], $ct2]);
                    if ($delta != 0.0) {
                        KhoService::ap_dung('kiem_ke', (int) $p['id'], $p['ngay'], (int) $p['kho_id'], [$mh => $delta]);
                    }
                }
            });
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/phieu-kiem-ke/' . $p['id']);
        }
        NhatKy::ghi('ghi_so', 'phieu_kiem_ke', (int) $p['id']);
        Flash::thanh_cong('Đã ghi sổ, tồn kho ' . $p['ten_kho'] . ' đã điều chỉnh theo số kiểm kê.');
        $this->chuyen_huong('/phieu-kiem-ke/' . $p['id']);
    }

    public function bo_ghi_so(array $t): void
    {
        $p = (new PhieuKiemKeMo())->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $ct = CongTyHienTai::bat_buoc();
        try {
            CoSoDuLieu::giao_dich(function () use ($p, $ct): void {
                KhoaSo::bat_buoc($p['ngay']);
                if (CoSoDuLieu::thuc_thi('UPDATE phieu_kiem_ke SET da_ghi_so = 0, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_ghi_so = 1 AND da_xoa = 0', [(int) $p['id'], $ct]) !== 1) {
                    throw new KhoLoi('Phiếu này chưa ghi sổ.');
                }
                KhoService::hoan('kiem_ke', (int) $p['id']);
                CoSoDuLieu::thuc_thi('UPDATE phieu_kiem_ke_dong SET so_luong_so_sach = NULL, chenh_lech = NULL WHERE phieu_id = ? AND cong_ty_id = ?', [(int) $p['id'], $ct]);
            });
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/phieu-kiem-ke/' . $p['id']);
        }
        NhatKy::ghi('bo_ghi_so', 'phieu_kiem_ke', (int) $p['id']);
        Flash::thanh_cong('Đã bỏ ghi sổ, tồn kho đã hoàn lại như trước khi kiểm kê.');
        $this->chuyen_huong('/phieu-kiem-ke/' . $p['id']);
    }

    public function xoa(array $t): void
    {
        $mo = new PhieuKiemKeMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) $p['da_ghi_so']) {
            $this->cu_xu_ly_loi(['Phiếu đã ghi sổ. Hãy bỏ ghi sổ trước khi xóa.'], '/phieu-kiem-ke/' . $p['id']);
        }
        $mo->xoa((int) $p['id']);
        NhatKy::ghi('xoa', 'phieu_kiem_ke', (int) $p['id'], ['so' => $p['so']]);
        Flash::thanh_cong('Đã xóa phiếu ' . $p['so'] . '.');
        $this->chuyen_huong('/phieu-kiem-ke');
    }
}

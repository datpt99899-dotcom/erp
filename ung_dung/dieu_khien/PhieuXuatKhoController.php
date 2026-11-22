<?php
declare(strict_types=1);

final class PhieuXuatKhoController extends Controller
{
    private function don_cho_xuat(int $id): ?array
    {
        $d = (new DonHangKhachMo())->tim_cho_man_hinh($id);
        if (!$d) {
            return null;
        }
        $duoc = $d['dang_don_hang'] === 'san_xuat_rieng' ? $d['trang_thai'] === 'da_san_xuat_xong' : $d['trang_thai'] === 'dang_xu_ly';
        return $duoc ? $d : null;
    }

    public function ds(array $t): void
    {
        $mo = new PhieuXuatKhoMo();
        $f = ['q' => $this->nhap('q'), 'kho' => $this->nhap_so('kho'), 'tt' => $this->nhap('tt'), 'don_hang' => $this->nhap_so('don_hang'), 'tu' => $this->nhap('tu'), 'den' => $this->nhap('den')];
        $pt = new PhanTrang($mo->dem_tim_kiem($f));
        $this->hien('phieu_xuat_kho/ds', ['tieu_de' => 'Phiếu xuất kho bán hàng', 'dong' => $mo->tim_kiem($f, $pt->kich_thuoc, $pt->lech), 'pt' => $pt, 'f' => $f, 'kho' => PhamViDuLieu::kho_hoat_dong()]);
    }

    public function xem(array $t): void
    {
        $mo = new PhieuXuatKhoMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $this->hien('phieu_xuat_kho/xem', ['tieu_de' => 'Phiếu ' . $p['so'], 'p' => $p, 'dong' => $mo->dong_cua((int) $p['id'])]);
    }

    public function tao_moi(array $t): void
    {
        $don = $this->don_cho_xuat($this->nhap_so('don_hang_id'));
        if (!$don) {
            $this->cu_xu_ly_loi(['Hãy mở đơn hàng đang xử lý (đơn sản xuất riêng thì phải đã sản xuất xong) rồi bấm "Tạo phiếu xuất kho".'], '/don-hang-khach');
        }
        $mo = new PhieuXuatKhoMo();
        $con = array_values(array_filter($mo->dong_con_lai((int) $don['id']), static fn(array $l): bool => (float) $l['con_lai'] > 0));
        if (!$con) {
            $this->cu_xu_ly_loi(['Đơn này đã giao đủ, không còn gì để xuất.'], '/don-hang-khach/' . $don['id']);
        }
        $kho_ds = PhamViDuLieu::kho_hoat_dong();
        $v = ['ngay' => date('Y-m-d'), 'kho_id' => $don['kho_id'] ?: (count($kho_ds) === 1 ? $kho_ds[0]['id'] : ''), 'ghi_chu' => ''];
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            [$du, $dong, $loi] = $this->doc($don, $con, null);
            if (!$loi) {
                $id = CoSoDuLieu::giao_dich(function () use ($mo, $du, $dong, $don): int {
                    $id = $mo->tao($du + ['so' => DaySo::tiep_theo('phieu_xuat_kho'), 'chi_nhanh_id' => (int) $don['chi_nhanh_id'], 'don_hang_id' => (int) $don['id'], 'khach_hang_id' => (int) $don['khach_hang_id'], 'da_ghi_so' => 0]);
                    $mo->dat_dong($id, $dong);
                    return $id;
                });
                NhatKy::ghi('tao', 'phieu_xuat_kho', $id, null, ['don_hang_id' => (int) $don['id']]);
                Flash::thanh_cong('Đã lưu phiếu xuất kho (nháp). Bấm "Ghi sổ" để trừ tồn kho.');
                $this->chuyen_huong('/phieu-xuat-kho/' . $id);
            }
        }
        $this->bieu_mau('Tạo phiếu xuất kho cho đơn ' . $don['so'], $v, $loi, null, $don, $con);
    }

    public function sua(array $t): void
    {
        $mo = new PhieuXuatKhoMo();
        $b = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) $b['da_ghi_so']) {
            $this->cu_xu_ly_loi(['Phiếu đã ghi sổ. Hãy bỏ ghi sổ trước khi sửa.'], '/phieu-xuat-kho/' . $b['id']);
        }
        $don = (new DonHangKhachMo())->tim_cho_man_hinh((int) $b['don_hang_id']) ?? $this->khong_tim_thay();
        $con = array_values(array_filter($mo->dong_con_lai((int) $don['id']), static fn(array $l): bool => (float) $l['con_lai'] > 0));
        $da = [];
        foreach ($mo->dong_cua((int) $b['id']) as $l) {
            $da[(int) $l['don_hang_dong_id']] = $l['so_luong'];
        }
        $v = $b + ['so_luong_cu' => $da];
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST + ['so_luong_cu' => []];
            [$du, $dong, $loi] = $this->doc($don, $con, $b);
            if (!$loi && $this->nhap_so('phien_ban') !== (int) $b['phien_ban']) {
                $loi[] = 'Phiếu vừa được người khác thay đổi. Hãy tải lại trang rồi sửa lại.';
            }
            if (!$loi) {
                $ok = CoSoDuLieu::giao_dich(function () use ($mo, $b, $du, $dong): bool {
                    $n = CoSoDuLieu::thuc_thi('UPDATE phieu_xuat_kho SET phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND phien_ban = ? AND da_ghi_so = 0 AND da_xoa = 0',
                        [(int) $b['id'], CongTyHienTai::bat_buoc(), (int) $b['phien_ban']]);
                    if ($n !== 1) {
                        return false;
                    }
                    $mo->cap_nhat((int) $b['id'], $du);
                    $mo->dat_dong((int) $b['id'], $dong);
                    return true;
                });
                if ($ok) {
                    NhatKy::ghi('sua', 'phieu_xuat_kho', (int) $b['id']);
                    Flash::thanh_cong('Đã lưu phiếu.');
                    $this->chuyen_huong('/phieu-xuat-kho/' . $b['id']);
                }
                $loi[] = 'Phiếu vừa được người khác thay đổi hoặc đã ghi sổ. Hãy tải lại trang.';
            }
        }
        $this->bieu_mau('Sửa phiếu ' . $b['so'], $v, $loi, $b, $don, $con);
    }

    /** @return array{0:array,1:array,2:string[]} */
    private function doc(array $don, array $con, ?array $b): array
    {
        $loi = [];
        $ngay = $this->nhap('ngay');
        if (!KiemTra::ngay($ngay)) {
            $loi[] = 'Ngày phiếu không hợp lệ.';
            $ngay = date('Y-m-d');
        } elseif ($ngay < $don['ngay']) {
            $loi[] = 'Ngày xuất không được trước ngày đơn hàng (' . ngay($don['ngay']) . ').';
        } elseif ($ngay > date('Y-m-d')) {
            $loi[] = 'Ngày xuất không được ở tương lai.';
        }
        $kho = $this->nhap_so('kho_id');
        if ((int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM kho WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0 AND dang_hoat_dong = 1', [$kho, CongTyHienTai::bat_buoc()]) === 0) {
            $loi[] = 'Hãy chọn kho xuất.';
        }
        $dong = [];
        $nhap = $_POST['sl'] ?? [];
        foreach ($con as $l) {
            $gt = is_array($nhap) ? str_replace([',', ' '], '', trim((string) ($nhap[$l['id']] ?? ''))) : '';
            if ($gt === '' || $gt === '0') {
                continue;
            }
            if (!is_numeric($gt) || (float) $gt <= 0) {
                $loi[] = "{$l['ten_mat_hang']}: số lượng xuất phải lớn hơn 0.";
                continue;
            }
            $sl = round((float) $gt, 3);
            if ($sl > round((float) $l['con_lai'], 3)) {
                $loi[] = "{$l['ten_mat_hang']}: chỉ còn phải giao " . so_luong($l['con_lai'], 3) . '.';
                continue;
            }
            $dong[] = ['don_hang_dong_id' => (int) $l['id'], 'mat_hang_id' => (int) $l['mat_hang_id'], 'so_luong' => $sl];
        }
        if (!$dong && !$loi) {
            $loi[] = 'Hãy nhập số lượng xuất cho ít nhất một dòng.';
        }
        return [['ngay' => $ngay, 'kho_id' => $kho, 'ghi_chu' => $this->nhap('ghi_chu') ?: null], $dong, $loi];
    }

    private function bieu_mau(string $tieu_de, array $v, array $loi, ?array $b, array $don, array $con): void
    {
        $this->hien('phieu_xuat_kho/bieu_mau', ['tieu_de' => $tieu_de, 'v' => $v, 'loi' => $loi, 'b' => $b, 'don' => $don, 'con' => $con, 'kho' => PhamViDuLieu::kho_hoat_dong()]);
    }

    public function ghi_so(array $t): void
    {
        $mo = new PhieuXuatKhoMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $ct = CongTyHienTai::bat_buoc();
        try {
            CoSoDuLieu::giao_dich(function () use ($mo, $p, $ct): void {
                $don = CoSoDuLieu::lay_mot('SELECT * FROM don_hang_khach WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0 FOR UPDATE', [(int) $p['don_hang_id'], $ct]);
                $duoc = $don && ($don['dang_don_hang'] === 'san_xuat_rieng' ? $don['trang_thai'] === 'da_san_xuat_xong' : $don['trang_thai'] === 'dang_xu_ly');
                if (!$duoc) {
                    throw new KhoLoi('Đơn hàng không còn ở trạng thái cho phép xuất kho.');
                }
                KhoaSo::bat_buoc($p['ngay']);
                $moi = CoSoDuLieu::thuc_thi('UPDATE phieu_xuat_kho SET da_ghi_so = 1, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_ghi_so = 0 AND da_xoa = 0', [(int) $p['id'], $ct]);
                if ($moi !== 1) {
                    throw new KhoLoi('Phiếu này đã được ghi sổ.');
                }
                $con = [];
                foreach (CoSoDuLieu::lay_tat_ca('SELECT id, so_luong, so_luong_da_giao, mat_hang_id FROM don_hang_khach_dong WHERE don_hang_id = ? AND cong_ty_id = ? FOR UPDATE', [(int) $p['don_hang_id'], $ct]) as $l) {
                    $con[(int) $l['id']] = round((float) $l['so_luong'] - (float) $l['so_luong_da_giao'], 3);
                }
                $tong = [];
                foreach ($mo->dong_cua((int) $p['id']) as $l) {
                    if ((float) $l['so_luong'] > ($con[(int) $l['don_hang_dong_id']] ?? 0) + 0.0005) {
                        throw new KhoLoi("{$l['ten_mat_hang']}: số lượng xuất vượt phần còn phải giao (" . so_luong($con[(int) $l['don_hang_dong_id']] ?? 0, 3) . ').');
                    }
                    $tong[(int) $l['mat_hang_id']] = ($tong[(int) $l['mat_hang_id']] ?? 0) - (float) $l['so_luong'];
                }
                KhoService::ap_dung('phieu_xuat_kho', (int) $p['id'], $p['ngay'], (int) $p['kho_id'], $tong);
                $mo->tinh_lai_giao_hang((int) $p['don_hang_id']);
            });
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/phieu-xuat-kho/' . $p['id']);
        }
        NhatKy::ghi('ghi_so', 'phieu_xuat_kho', (int) $p['id']);
        Flash::thanh_cong('Đã ghi sổ: trừ tồn kho và cập nhật giao hàng của đơn ' . $p['so_don'] . '.');
        $this->chuyen_huong('/phieu-xuat-kho/' . $p['id']);
    }

    public function bo_ghi_so(array $t): void
    {
        $mo = new PhieuXuatKhoMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $ct = CongTyHienTai::bat_buoc();
        try {
            CoSoDuLieu::giao_dich(function () use ($mo, $p, $ct): void {
                $don = CoSoDuLieu::lay_mot('SELECT trang_thai, da_ghi_so FROM don_hang_khach WHERE id = ? AND cong_ty_id = ? FOR UPDATE', [(int) $p['don_hang_id'], $ct]);
                if (!$don || in_array($don['trang_thai'], ['hoan_tat', 'da_huy'], true) || (int) $don['da_ghi_so'] === 1) {
                    throw new KhoLoi('Không bỏ ghi sổ được: đơn hàng đã hoàn tất, đã hủy hoặc đã ghi sổ. Hãy bỏ ghi sổ đơn hàng trước.');
                }
                KhoaSo::bat_buoc($p['ngay']);
                if (CoSoDuLieu::thuc_thi('UPDATE phieu_xuat_kho SET da_ghi_so = 0, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_ghi_so = 1 AND da_xoa = 0', [(int) $p['id'], $ct]) !== 1) {
                    throw new KhoLoi('Phiếu này chưa ghi sổ.');
                }
                KhoService::hoan('phieu_xuat_kho', (int) $p['id']);
                CoSoDuLieu::lay_tat_ca('SELECT id FROM don_hang_khach_dong WHERE don_hang_id = ? AND cong_ty_id = ? FOR UPDATE', [(int) $p['don_hang_id'], $ct]);
                $mo->tinh_lai_giao_hang((int) $p['don_hang_id']);
                if ($ten = TraLaiHangMo::dong_tra_vuot('khach', (int) $p['don_hang_id'])) {
                    throw new KhoLoi("Không bỏ ghi sổ được: $ten đã được khách trả lại nhiều hơn số còn giao. Hãy bỏ ghi sổ phiếu trả lại hàng trước.");
                }
            });
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/phieu-xuat-kho/' . $p['id']);
        }
        NhatKy::ghi('bo_ghi_so', 'phieu_xuat_kho', (int) $p['id']);
        Flash::thanh_cong('Đã bỏ ghi sổ: hoàn lại tồn kho và tình trạng giao hàng.');
        $this->chuyen_huong('/phieu-xuat-kho/' . $p['id']);
    }

    public function xoa(array $t): void
    {
        $mo = new PhieuXuatKhoMo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) $p['da_ghi_so']) {
            $this->cu_xu_ly_loi(['Phiếu đã ghi sổ. Hãy bỏ ghi sổ trước khi xóa.'], '/phieu-xuat-kho/' . $p['id']);
        }
        $mo->xoa((int) $p['id']);
        NhatKy::ghi('xoa', 'phieu_xuat_kho', (int) $p['id'], ['so' => $p['so']]);
        Flash::thanh_cong('Đã xóa phiếu ' . $p['so'] . '.');
        $this->chuyen_huong('/don-hang-khach/' . $p['don_hang_id']);
    }
}

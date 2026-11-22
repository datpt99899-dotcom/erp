<?php
declare(strict_types=1);

/** Trả lại hàng. Lớp con chọn chiều (khách trả hàng / trả hàng cho nhà cung cấp). */
abstract class TraLaiHangController extends Controller
{
    abstract protected function loai(): string;

    private function c(): array
    {
        return TraLaiHangMo::cfg($this->loai());
    }

    private function mo(): TraLaiHangMo
    {
        return $this->loai() === 'khach' ? new TraLaiHangKhachMo() : new TraLaiHangNccMo();
    }

    private function don_mo(): object
    {
        return new ($this->c()['don_mo'])();
    }

    private function don_tra_duoc(int $id): ?array
    {
        $d = $this->don_mo()->tim_cho_man_hinh($id);
        return $d && in_array($d['trang_thai'], $this->c()['trang_thai_ok'], true) ? $d : null;
    }

    private function dt_id(array $don): int
    {
        return (int) $don[$this->c()['dt_cot']];
    }

    public function ds(array $t): void
    {
        $c = $this->c();
        $mo = $this->mo();
        $f = ['q' => $this->nhap('q'), 'kho' => $this->nhap_so('kho'), 'tt' => $this->nhap('tt'), 'don' => $this->nhap_so('don'), 'tu' => $this->nhap('tu'), 'den' => $this->nhap('den')];
        if ($this->nhap('xuat') === '1') {
            $this->xuat_excel($c['quyen'] . '.xuat', $c['bang'], $c['ten'], ['Số', 'Ngày', ucfirst($c['nhan_don']), $c['nhan_dt'], 'Kho', 'Lý do', 'Giá trị', 'Trạng thái'],
                array_map(static fn(array $d): array => [$d['so'], $d['ngay'], $d['so_don'], $d['ten_doi_tac'], $d['ten_kho'], $d['ly_do'], (float) $d['tong_thanh_toan'], (int) $d['da_ghi_so'] ? 'Đã ghi sổ' : 'Nháp'], $mo->tim_kiem($f, 5000, 0)));
        }
        $pt = new PhanTrang($mo->dem_tim_kiem($f));
        $this->hien('tra_lai_hang/ds', ['tieu_de' => $c['ten'], 'c' => $c, 'dong' => $mo->tim_kiem($f, $pt->kich_thuoc, $pt->lech), 'pt' => $pt, 'f' => $f, 'kho' => PhamViDuLieu::kho_hoat_dong()]);
    }

    public function xem(array $t): void
    {
        $mo = $this->mo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $this->hien('tra_lai_hang/xem', ['tieu_de' => 'Phiếu ' . $p['so'], 'c' => $this->c(), 'p' => $p, 'dong' => $mo->dong_cua((int) $p['id'])]);
    }

    public function tao_moi(array $t): void
    {
        $c = $this->c();
        $don = $this->don_tra_duoc($this->nhap_so('don_id'));
        if (!$don) {
            $this->cu_xu_ly_loi(['Hãy mở ' . $c['nhan_don'] . ' đã ' . ($this->loai() === 'khach' ? 'giao' : 'nhận') . ' hàng rồi bấm "Trả lại hàng".'], $c['don_url']);
        }
        $mo = $this->mo();
        $con = array_values(array_filter($mo->dong_con_lai((int) $don['id']), static fn(array $l): bool => (float) $l['con_lai'] > 0 && $l['loai_mat_hang'] === 'hang_hoa'));
        if (!$con) {
            $this->cu_xu_ly_loi(['Đơn này không còn hàng hóa nào để trả lại.'], $c['don_url'] . '/' . $don['id']);
        }
        $kho_ds = PhamViDuLieu::kho_hoat_dong();
        $v = ['ngay' => date('Y-m-d'), 'kho_id' => $don['kho_id'] ?? (count($kho_ds) === 1 ? $kho_ds[0]['id'] : ''), 'ly_do' => ''];
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            [$du, $dong, $loi] = $this->doc($don, $con);
            if (!$loi) {
                $id = CoSoDuLieu::giao_dich(function () use ($mo, $du, $dong, $don, $c): int {
                    $id = $mo->tao($du + ['so' => DaySo::tiep_theo($c['bang']), 'chi_nhanh_id' => (int) $don['chi_nhanh_id'], 'don_id' => (int) $don['id'], 'doi_tac_id' => $this->dt_id($don), 'da_ghi_so' => 0]);
                    $mo->dat_dong($id, $dong);
                    return $id;
                });
                NhatKy::ghi('tao', $c['bang'], $id, null, ['don_id' => (int) $don['id']]);
                Flash::thanh_cong('Đã lưu phiếu trả lại hàng (nháp). Bấm "Ghi sổ" để ' . $c['ghi_so_hd'] . '.');
                $this->chuyen_huong($c['url'] . '/' . $id);
            }
        }
        $this->bieu_mau('Trả lại hàng cho ' . $c['nhan_don'] . ' ' . $don['so'], $v, $loi, null, $don, $con);
    }

    public function sua(array $t): void
    {
        $c = $this->c();
        $mo = $this->mo();
        $b = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) $b['da_ghi_so']) {
            $this->cu_xu_ly_loi(['Phiếu đã ghi sổ. Hãy bỏ ghi sổ trước khi sửa.'], $c['url'] . '/' . $b['id']);
        }
        $don = $this->don_mo()->tim_cho_man_hinh((int) $b['don_id']) ?? $this->khong_tim_thay();
        $con = array_values(array_filter($mo->dong_con_lai((int) $don['id']), static fn(array $l): bool => (float) $l['con_lai'] > 0 && $l['loai_mat_hang'] === 'hang_hoa'));
        $da = [];
        foreach ($mo->dong_cua((int) $b['id']) as $l) {
            $da[(int) $l['don_dong_id']] = $l['so_luong'];
        }
        $v = $b + ['so_luong_cu' => $da];
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST + ['so_luong_cu' => []];
            [$du, $dong, $loi] = $this->doc($don, $con);
            if (!$loi && $this->nhap_so('phien_ban') !== (int) $b['phien_ban']) {
                $loi[] = 'Phiếu vừa được người khác thay đổi. Hãy tải lại trang rồi sửa lại.';
            }
            if (!$loi) {
                $ok = CoSoDuLieu::giao_dich(function () use ($mo, $b, $du, $dong, $c): bool {
                    $n = CoSoDuLieu::thuc_thi("UPDATE {$c['bang']} SET phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND phien_ban = ? AND da_ghi_so = 0 AND da_xoa = 0",
                        [(int) $b['id'], CongTyHienTai::bat_buoc(), (int) $b['phien_ban']]);
                    if ($n !== 1) {
                        return false;
                    }
                    $mo->cap_nhat((int) $b['id'], $du);
                    $mo->dat_dong((int) $b['id'], $dong);
                    return true;
                });
                if ($ok) {
                    NhatKy::ghi('sua', $c['bang'], (int) $b['id']);
                    Flash::thanh_cong('Đã lưu phiếu.');
                    $this->chuyen_huong($c['url'] . '/' . $b['id']);
                }
                $loi[] = 'Phiếu vừa được người khác thay đổi hoặc đã ghi sổ. Hãy tải lại trang.';
            }
        }
        $this->bieu_mau('Sửa phiếu ' . $b['so'], $v, $loi, $b, $don, $con);
    }

    /** @return array{0:array,1:array,2:string[]} */
    private function doc(array $don, array $con): array
    {
        $c = $this->c();
        $loi = [];
        $ngay = $this->nhap('ngay');
        if (!KiemTra::ngay($ngay)) {
            $loi[] = 'Ngày phiếu không hợp lệ.';
            $ngay = date('Y-m-d');
        } elseif ($ngay < $don['ngay']) {
            $loi[] = 'Ngày trả hàng không được trước ngày ' . $c['nhan_don'] . ' (' . ngay($don['ngay']) . ').';
        } elseif ($ngay > date('Y-m-d')) {
            $loi[] = 'Ngày trả hàng không được ở tương lai.';
        }
        $kho = $this->nhap_so('kho_id');
        if ((int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM kho WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0 AND dang_hoat_dong = 1', [$kho, CongTyHienTai::bat_buoc()]) === 0) {
            $loi[] = 'Hãy chọn ' . mb_strtolower($c['nhan_kho']) . '.';
        }
        $dong = [];
        $tinh = [];
        $nhap = $_POST['sl'] ?? [];
        foreach ($con as $l) {
            $gt = is_array($nhap) ? str_replace([',', ' '], '', trim((string) ($nhap[$l['id']] ?? ''))) : '';
            if ($gt === '' || $gt === '0') {
                continue;
            }
            if (!is_numeric($gt) || (float) $gt <= 0) {
                $loi[] = "{$l['ten_mat_hang']}: số lượng trả phải lớn hơn 0.";
                continue;
            }
            $sl = round((float) $gt, 3);
            if ($sl > round((float) $l['con_lai'], 3)) {
                $loi[] = "{$l['ten_mat_hang']}: chỉ còn trả lại được " . so_luong($l['con_lai'], 3) . '.';
                continue;
            }
            $dong[] = ['don_dong_id' => (int) $l['id'], 'mat_hang_id' => (int) $l['mat_hang_id'], 'so_luong' => $sl];
            $tinh[] = ['so_luong' => $sl, 'don_gia' => (float) $l['don_gia'], 'ck' => (float) $l['chiet_khau_phan_tram'], 'thue' => (float) $l['thue_gtgt']];
        }
        $tong = DonHangKhachMo::tinh($tinh);
        foreach ($dong as $i => &$d) {
            $d['thanh_tien'] = $tong['dong'][$i]['thanh_tien'];
            $d['tien_thue'] = $tong['dong'][$i]['thue_gtgt_tien'];
        }
        unset($d);
        if (!$dong && !$loi) {
            $loi[] = 'Hãy nhập số lượng trả cho ít nhất một dòng.';
        }
        return [['ngay' => $ngay, 'kho_id' => $kho, 'ly_do' => mb_substr($this->nhap('ly_do'), 0, 500) ?: null,
                 'tong_tien_hang' => $tong['tien_hang'], 'tong_chiet_khau' => $tong['chiet_khau'], 'tong_thue' => $tong['thue'], 'tong_thanh_toan' => $tong['thanh_toan']], $dong, $loi];
    }

    private function bieu_mau(string $tieu_de, array $v, array $loi, ?array $b, array $don, array $con): void
    {
        $this->hien('tra_lai_hang/bieu_mau', ['tieu_de' => $tieu_de, 'c' => $this->c(), 'v' => $v, 'loi' => $loi, 'b' => $b, 'don' => $don, 'con' => $con, 'kho' => PhamViDuLieu::kho_hoat_dong()]);
    }

    public function ghi_so(array $t): void
    {
        $c = $this->c();
        $mo = $this->mo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $ct = CongTyHienTai::bat_buoc();
        try {
            CoSoDuLieu::giao_dich(function () use ($mo, $p, $ct, $c): void {
                $don = CoSoDuLieu::lay_mot("SELECT trang_thai FROM {$c['don_bang']} WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0 FOR UPDATE", [(int) $p['don_id'], $ct]);
                if (!$don || !in_array($don['trang_thai'], $c['trang_thai_ok'], true)) {
                    throw new KhoLoi('Đơn không còn ở trạng thái cho phép trả lại hàng.');
                }
                KhoaSo::bat_buoc($p['ngay']);
                if (CoSoDuLieu::thuc_thi("UPDATE {$c['bang']} SET da_ghi_so = 1, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_ghi_so = 0 AND da_xoa = 0", [(int) $p['id'], $ct]) !== 1) {
                    throw new KhoLoi('Phiếu này đã được ghi sổ.');
                }
                CoSoDuLieu::lay_tat_ca("SELECT id FROM {$c['don_dong']} WHERE {$c['don_fk']} = ? AND cong_ty_id = ? FOR UPDATE", [(int) $p['don_id'], $ct]);
                $con = [];
                foreach ($mo->dong_con_lai((int) $p['don_id'], (int) $p['id']) as $l) {
                    $con[(int) $l['id']] = round((float) $l['con_lai'], 3);
                }
                $tong = [];
                foreach ($mo->dong_cua((int) $p['id']) as $l) {
                    if ((float) $l['so_luong'] > ($con[(int) $l['don_dong_id']] ?? 0) + 0.0005) {
                        throw new KhoLoi("{$l['ten_mat_hang']}: số lượng trả vượt phần còn trả lại được (" . so_luong($con[(int) $l['don_dong_id']] ?? 0, 3) . ').');
                    }
                    $tong[(int) $l['mat_hang_id']] = ($tong[(int) $l['mat_hang_id']] ?? 0) + (float) $l['so_luong'] * $c['huong'];
                }
                $gia = [];
                if ($c['huong'] > 0) { // khách trả hàng: nhập lại theo giá vốn lúc bán
                    foreach (CoSoDuLieu::lay_tat_ca(
                        "SELECT s.mat_hang_id, SUM(s.so_luong * s.gia_von) / SUM(s.so_luong) AS gv FROM so_kho s JOIN phieu_xuat_kho x ON x.id = s.chung_tu_id AND x.cong_ty_id = s.cong_ty_id
                          WHERE s.loai_chung_tu = 'phieu_xuat_kho' AND s.cong_ty_id = ? AND x.don_hang_id = ? AND s.gia_von IS NOT NULL GROUP BY s.mat_hang_id HAVING SUM(s.so_luong) <> 0",
                        [$ct, (int) $p['don_id']]
                    ) as $g) {
                        $gia[(int) $g['mat_hang_id']] = (float) $g['gv'];
                    }
                }
                KhoService::ap_dung($c['bang'], (int) $p['id'], $p['ngay'], (int) $p['kho_id'], $tong, $gia);
                $mo->tinh_lai_don((int) $p['don_id']);
            });
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], $c['url'] . '/' . $p['id']);
        }
        NhatKy::ghi('ghi_so', $c['bang'], (int) $p['id']);
        Flash::thanh_cong('Đã ghi sổ phiếu trả lại hàng: ' . $c['ghi_so_hd'] . '.');
        $this->chuyen_huong($c['url'] . '/' . $p['id']);
    }

    public function bo_ghi_so(array $t): void
    {
        $c = $this->c();
        $mo = $this->mo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        $ct = CongTyHienTai::bat_buoc();
        try {
            CoSoDuLieu::giao_dich(function () use ($mo, $p, $ct, $c): void {
                $don = CoSoDuLieu::lay_mot("SELECT trang_thai FROM {$c['don_bang']} WHERE id = ? AND cong_ty_id = ? FOR UPDATE", [(int) $p['don_id'], $ct]);
                if (!$don || $don['trang_thai'] === 'da_huy') {
                    throw new KhoLoi('Không bỏ ghi sổ được: đơn đã hủy.');
                }
                KhoaSo::bat_buoc($p['ngay']);
                if (CoSoDuLieu::thuc_thi("UPDATE {$c['bang']} SET da_ghi_so = 0, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_ghi_so = 1 AND da_xoa = 0", [(int) $p['id'], $ct]) !== 1) {
                    throw new KhoLoi('Phiếu này chưa ghi sổ.');
                }
                KhoService::hoan($c['bang'], (int) $p['id']);
                $mo->tinh_lai_don((int) $p['don_id']);
            });
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], $c['url'] . '/' . $p['id']);
        }
        NhatKy::ghi('bo_ghi_so', $c['bang'], (int) $p['id']);
        Flash::thanh_cong('Đã bỏ ghi sổ: hoàn lại tồn kho và công nợ.');
        $this->chuyen_huong($c['url'] . '/' . $p['id']);
    }

    public function xoa(array $t): void
    {
        $c = $this->c();
        $mo = $this->mo();
        $p = $mo->tim_cho_man_hinh((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) $p['da_ghi_so']) {
            $this->cu_xu_ly_loi(['Phiếu đã ghi sổ. Hãy bỏ ghi sổ trước khi xóa.'], $c['url'] . '/' . $p['id']);
        }
        $mo->xoa((int) $p['id']);
        NhatKy::ghi('xoa', $c['bang'], (int) $p['id'], ['so' => $p['so']]);
        Flash::thanh_cong('Đã xóa phiếu ' . $p['so'] . '.');
        $this->chuyen_huong($c['don_url'] . '/' . $p['don_id']);
    }
}

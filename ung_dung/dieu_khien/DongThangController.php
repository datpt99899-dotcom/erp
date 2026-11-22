<?php
declare(strict_types=1);

/** Đóng tháng (khóa sổ). Xem: ky_khoa_so.dong hoặc ky_khoa_so.mo; đóng: ky_khoa_so.dong; mở lại: ky_khoa_so.mo. */
final class DongThangController extends Controller
{
    private const CHUNG_TU = [
        ['phieu_thu_chi', 'Phiếu thu, chi', '/phieu-thu-chi'], ['phieu_kho', 'Phiếu nhập, xuất kho', '/phieu-kho'], ['phieu_xuat_kho', 'Phiếu xuất kho bán hàng', '/phieu-xuat-kho'],
        ['hoa_don_nhan_hang', 'Hóa đơn nhận hàng', '/hoa-don-nhan-hang'], ['phieu_chuyen_kho', 'Phiếu chuyển kho', '/phieu-chuyen-kho'], ['phieu_kiem_ke', 'Phiếu kiểm kê', '/phieu-kiem-ke'],
        ['tra_lai_hang_khach', 'Trả lại hàng của khách', '/tra-lai-hang-khach'], ['tra_lai_hang_ncc', 'Trả hàng cho NCC', '/tra-lai-hang-ncc'], ['lenh_san_xuat', 'Lệnh sản xuất', '/lenh-san-xuat'], ['dieu_chinh_cong_no', 'Điều chỉnh công nợ', '/dieu-chinh-cong-no'], ['chi_phi_bo_sung', 'Chi phí bổ sung', '/chi-phi-bo-sung'],
    ];

    private function duoc_xem(): void
    {
        if (!XacThuc::co_quyen('ky_khoa_so.dong') && !XacThuc::co_quyen('ky_khoa_so.mo')) {
            Loi::hien(403);
        }
    }

    /** Chứng từ chưa ghi sổ có ngày trong tháng. @return array<int,array{ten:string,url:string,so:int}> */
    public static function chua_ghi_so(int $nam, int $thang): array
    {
        $ct = CongTyHienTai::bat_buoc();
        $tu = sprintf('%04d-%02d-01', $nam, $thang);
        $den = date('Y-m-t', strtotime($tu));
        $kq = [];
        foreach (self::CHUNG_TU as [$bang, $ten, $url]) {
            $n = (int) CoSoDuLieu::lay_gia_tri("SELECT COUNT(*) FROM $bang WHERE cong_ty_id = ? AND da_xoa = 0 AND da_ghi_so = 0 AND ngay BETWEEN ? AND ?", [$ct, $tu, $den]);
            if ($n > 0) {
                $kq[] = ['ten' => $ten, 'url' => $url . '?tt=nhap&tu=' . $tu . '&den=' . $den, 'so' => $n];
            }
        }
        $bl = (int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM bang_luong WHERE cong_ty_id = ? AND da_xoa = 0 AND da_ghi_so = 0 AND nam = ? AND thang = ?', [$ct, $nam, $thang]);
        if ($bl > 0) {
            $kq[] = ['ten' => 'Bảng lương', 'url' => '/bang-luong?tt=nhap&nam=' . $nam, 'so' => $bl];
        }
        return $kq;
    }

    /** Tháng kế tiếp được phép đóng: sau tháng đã đóng gần nhất, hoặc tháng trước nếu chưa đóng tháng nào. */
    public static function thang_ke_tiep(): array
    {
        $r = CoSoDuLieu::lay_mot('SELECT nam, thang FROM ky_khoa_so WHERE cong_ty_id = ? AND da_dong = 1 ORDER BY nam DESC, thang DESC LIMIT 1', [CongTyHienTai::bat_buoc()]);
        $t = $r ? strtotime(sprintf('%04d-%02d-01 +1 month', $r['nam'], $r['thang'])) : strtotime('first day of last month');
        return [(int) date('Y', $t), (int) date('n', $t)];
    }

    public function ds(array $t): void
    {
        $this->duoc_xem();
        $ct = CongTyHienTai::bat_buoc();
        $da = [];
        foreach (CoSoDuLieu::lay_tat_ca('SELECT k.*, d.ho_ten AS ten_nguoi_dong FROM ky_khoa_so k LEFT JOIN nguoi_dung d ON d.id = k.nguoi_dong_id WHERE k.cong_ty_id = ? ORDER BY k.nam DESC, k.thang DESC', [$ct]) as $k) {
            $da[$k['nam'] . '-' . $k['thang']] = $k;
        }
        $cuoi = CoSoDuLieu::lay_mot('SELECT nam, thang FROM ky_khoa_so WHERE cong_ty_id = ? AND da_dong = 1 ORDER BY nam DESC, thang DESC LIMIT 1', [$ct]);
        [$nn, $nt] = self::thang_ke_tiep();
        $dong = [];
        for ($i = 0; $i < 14; $i++) {
            $m = strtotime("first day of -$i month");
            $dong[] = ['nam' => (int) date('Y', $m), 'thang' => (int) date('n', $m)];
        }
        $this->hien('dong_thang/ds', [
            'tieu_de' => 'Đóng tháng', 'dong' => $dong, 'da' => $da, 'cuoi' => $cuoi, 'ke_tiep' => [$nn, $nt],
            'chua' => self::chua_ghi_so($nn, $nt), 'hien_tai' => [(int) date('Y'), (int) date('n')],
        ]);
    }

    private function doc_ky(array $t): array
    {
        $id = (string) $t['id'];
        if (!preg_match('/^(\d{4})(\d{2})$/', $id, $m) || (int) $m[2] < 1 || (int) $m[2] > 12 || (int) $m[1] < 2000 || (int) $m[1] > 2100) {
            $this->khong_tim_thay();
        }
        return [(int) $m[1], (int) $m[2]];
    }

    public function dong(array $t): void
    {
        $this->yeu_cau_quyen('ky_khoa_so.dong');
        [$nam, $thang] = $this->doc_ky($t);
        $ct = CongTyHienTai::bat_buoc();
        $loi = null;
        $thang_dau = sprintf('%04d-%02d-01', $nam, $thang);
        CoSoDuLieu::giao_dich(function () use ($nam, $thang, $ct, $thang_dau, &$loi): void {
            CoSoDuLieu::thuc_thi('INSERT IGNORE INTO ky_khoa_so (cong_ty_id, nam, thang, da_dong) VALUES (?, ?, ?, 0)', [$ct, $nam, $thang]);
            $k = CoSoDuLieu::lay_mot('SELECT id, da_dong FROM ky_khoa_so WHERE cong_ty_id = ? AND nam = ? AND thang = ? FOR UPDATE', [$ct, $nam, $thang]);
            [$kn, $kt] = self::thang_ke_tiep();
            if ((int) $k['da_dong'] === 1) {
                $loi = 'Tháng này đã đóng.';
            } elseif ($thang_dau >= date('Y-m-01')) {
                $loi = 'Chỉ đóng được tháng đã kết thúc.';
            } elseif ($nam !== $kn || $thang !== $kt) {
                $loi = 'Hãy đóng lần lượt từng tháng. Tháng cần đóng tiếp theo là ' . sprintf('%02d/%d', $kt, $kn) . '.';
            } elseif ($chua = self::chua_ghi_so($nam, $thang)) {
                $loi = 'Còn chứng từ chưa ghi sổ trong tháng: ' . implode('; ', array_map(static fn(array $c): string => $c['ten'] . ' (' . $c['so'] . ')', $chua)) . '. Hãy ghi sổ hoặc xóa trước khi đóng.';
            } else {
                $cuoi = date('Y-m-t', strtotime($thang_dau));
                CoSoDuLieu::thuc_thi('DELETE FROM ky_khoa_so_ton WHERE cong_ty_id = ? AND nam = ? AND thang = ?', [$ct, $nam, $thang]);
                foreach (KhoService::ton_den_ngay($cuoi) as $x) {
                    if ($x['so_luong'] != 0.0) {
                        CoSoDuLieu::thuc_thi('INSERT INTO ky_khoa_so_ton (cong_ty_id, nam, thang, kho_id, mat_hang_id, so_luong, gia_von) VALUES (?, ?, ?, ?, ?, ?, ?)', [$ct, $nam, $thang, $x['kho_id'], $x['mat_hang_id'], $x['so_luong'], $x['gia_von']]);
                    }
                }
                CoSoDuLieu::thuc_thi('UPDATE ky_khoa_so SET da_dong = 1, nguoi_dong_id = ?, ngay_dong = NOW(), nguoi_mo_id = NULL, ngay_mo = NULL WHERE id = ?', [XacThuc::nguoi_dung()['id'] ?? null, (int) $k['id']]);
            }
        });
        if ($loi !== null) {
            $this->cu_xu_ly_loi([$loi], '/dong-thang');
        }
        NhatKy::ghi('dong_thang', 'ky_khoa_so', null, null, ['nam' => $nam, 'thang' => $thang]);
        Flash::thanh_cong(sprintf('Đã đóng tháng %02d/%d. Chứng từ có ngày trong tháng này không còn ghi sổ hoặc bỏ ghi sổ được.', $thang, $nam));
        $this->chuyen_huong('/dong-thang');
    }

    public function mo(array $t): void
    {
        $this->yeu_cau_quyen('ky_khoa_so.mo');
        [$nam, $thang] = $this->doc_ky($t);
        $ct = CongTyHienTai::bat_buoc();
        $loi = null;
        CoSoDuLieu::giao_dich(function () use ($nam, $thang, $ct, &$loi): void {
            $cuoi = CoSoDuLieu::lay_mot('SELECT id, nam, thang FROM ky_khoa_so WHERE cong_ty_id = ? AND da_dong = 1 ORDER BY nam DESC, thang DESC LIMIT 1 FOR UPDATE', [$ct]);
            if (!$cuoi || (int) $cuoi['nam'] !== $nam || (int) $cuoi['thang'] !== $thang) {
                $loi = 'Chỉ mở lại được tháng đã đóng gần nhất' . ($cuoi ? ' (' . sprintf('%02d/%d', $cuoi['thang'], $cuoi['nam']) . ')' : '') . '.';
                return;
            }
            CoSoDuLieu::thuc_thi('DELETE FROM ky_khoa_so_ton WHERE cong_ty_id = ? AND nam = ? AND thang = ?', [$ct, $nam, $thang]);
            CoSoDuLieu::thuc_thi('UPDATE ky_khoa_so SET da_dong = 0, nguoi_mo_id = ?, ngay_mo = NOW() WHERE id = ?', [XacThuc::nguoi_dung()['id'] ?? null, (int) $cuoi['id']]);
        });
        if ($loi !== null) {
            $this->cu_xu_ly_loi([$loi], '/dong-thang');
        }
        NhatKy::ghi('mo_thang', 'ky_khoa_so', null, null, ['nam' => $nam, 'thang' => $thang]);
        Flash::thanh_cong(sprintf('Đã mở lại tháng %02d/%d.', $thang, $nam));
        $this->chuyen_huong('/dong-thang');
    }
}

<?php
declare(strict_types=1);

final class KeToanController extends Controller
{
    private const LOAI = ['tai_san' => 'Tài sản', 'no_phai_tra' => 'Nợ phải trả', 'von' => 'Vốn chủ sở hữu', 'doanh_thu' => 'Doanh thu, thu nhập', 'chi_phi' => 'Chi phí'];

    public function tai_khoan(array $t): void
    {
        HachToan::bao_dam_tai_khoan();
        $ct = CongTyHienTai::bat_buoc();
        $this->hien('ke_toan/tai_khoan', ['tieu_de' => 'Hệ thống tài khoản kế toán', 'loai' => self::LOAI, 'dong' => CoSoDuLieu::lay_tat_ca(
            'SELECT t.*, (SELECT COUNT(*) FROM but_toan_dong d WHERE d.tai_khoan_id = t.id) AS so_dong FROM tai_khoan_ke_toan t WHERE t.cong_ty_id = ? AND t.da_xoa = 0 ORDER BY t.ma', [$ct])]);
    }

    public function tai_khoan_tao(array $t): void
    {
        $ct = CongTyHienTai::bat_buoc();
        $ma = strtoupper(trim($this->nhap('ma')));
        $ten = trim($this->nhap('ten'));
        $loai = $this->nhap('loai');
        $loi = [];
        if (!preg_match('/^[0-9A-Z.]{1,20}$/', $ma)) {
            $loi[] = 'Số hiệu tài khoản chỉ gồm chữ số hoặc chữ in hoa, tối đa 20 ký tự.';
        } elseif (CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM tai_khoan_ke_toan WHERE cong_ty_id = ? AND ma = ?', [$ct, $ma])) {
            $loi[] = 'Số hiệu tài khoản đã tồn tại.';
        }
        if ($ten === '' || mb_strlen($ten) > 200) {
            $loi[] = 'Hãy nhập tên tài khoản (tối đa 200 ký tự).';
        }
        if (!isset(self::LOAI[$loai])) {
            $loi[] = 'Hãy chọn loại tài khoản.';
        }
        if ($loi) {
            $this->cu_xu_ly_loi($loi, '/ke-toan/tai-khoan');
        }
        CoSoDuLieu::thuc_thi('INSERT INTO tai_khoan_ke_toan (cong_ty_id, ma, ten, loai, tinh_chat) VALUES (?, ?, ?, ?, ?)', [$ct, $ma, $ten, $loai, in_array($loai, ['tai_san', 'chi_phi'], true) ? 'no' : 'co']);
        NhatKy::ghi('tao', 'tai_khoan_ke_toan', null, null, ['ma' => $ma]);
        Flash::thanh_cong('Đã thêm tài khoản ' . $ma . '.');
        $this->chuyen_huong('/ke-toan/tai-khoan');
    }

    public function tai_khoan_doi(array $t): void
    {
        $ct = CongTyHienTai::bat_buoc();
        CoSoDuLieu::thuc_thi('UPDATE tai_khoan_ke_toan SET dang_hoat_dong = 1 - dang_hoat_dong WHERE id = ? AND cong_ty_id = ?', [(int) $t['id'], $ct]);
        NhatKy::ghi('sua', 'tai_khoan_ke_toan', (int) $t['id']);
        $this->chuyen_huong('/ke-toan/tai-khoan');
    }

    public function tai_khoan_xoa(array $t): void
    {
        $ct = CongTyHienTai::bat_buoc();
        $tk = CoSoDuLieu::lay_mot('SELECT * FROM tai_khoan_ke_toan WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0', [(int) $t['id'], $ct]) ?? $this->khong_tim_thay();
        if ((int) $tk['la_he_thong'] === 1) {
            $this->cu_xu_ly_loi(['Tài khoản mặc định của hệ thống không xóa được; hãy ngừng sử dụng.'], '/ke-toan/tai-khoan');
        }
        if (CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM but_toan_dong WHERE tai_khoan_id = ?', [(int) $tk['id']])) {
            $this->cu_xu_ly_loi(['Tài khoản đã có bút toán, không xóa được.'], '/ke-toan/tai-khoan');
        }
        CoSoDuLieu::thuc_thi('UPDATE tai_khoan_ke_toan SET da_xoa = 1 WHERE id = ? AND cong_ty_id = ?', [(int) $tk['id'], $ct]);
        NhatKy::ghi('xoa', 'tai_khoan_ke_toan', (int) $tk['id']);
        Flash::thanh_cong('Đã xóa tài khoản.');
        $this->chuyen_huong('/ke-toan/tai-khoan');
    }

    public function but_toan(array $t): void
    {
        HachToan::dong_bo();
        $ct = CongTyHienTai::bat_buoc();
        $tu = KiemTra::ngay($this->nhap('tu')) ? $this->nhap('tu') : date('Y-m-01');
        $den = KiemTra::ngay($this->nhap('den')) ? $this->nhap('den') : date('Y-m-d');
        $chi_tay = $this->nhap('nguon') === 'thu_cong';
        $bt = CoSoDuLieu::lay_tat_ca(
            'SELECT * FROM but_toan WHERE cong_ty_id = ? AND ngay BETWEEN ? AND ?' . ($chi_tay ? " AND nguon = 'thu_cong'" : '') . ' ORDER BY ngay DESC, id DESC LIMIT 300', [$ct, $tu, $den]);
        $dong = [];
        if ($bt) {
            $in = implode(',', array_map(static fn(array $b): int => (int) $b['id'], $bt));
            foreach (CoSoDuLieu::lay_tat_ca("SELECT d.but_toan_id, d.no, d.co, k.ma, k.ten FROM but_toan_dong d JOIN tai_khoan_ke_toan k ON k.id = d.tai_khoan_id WHERE d.but_toan_id IN ($in) ORDER BY d.id") as $x) {
                $dong[(int) $x['but_toan_id']][] = $x;
            }
        }
        $this->hien('ke_toan/but_toan', ['tieu_de' => 'Bút toán', 'bt' => $bt, 'dong' => $dong, 'tu' => $tu, 'den' => $den, 'chi_tay' => $chi_tay]);
    }

    public function but_toan_tao(array $t): void
    {
        $ct = CongTyHienTai::bat_buoc();
        HachToan::bao_dam_tai_khoan($ct);
        $tk = CoSoDuLieu::lay_tat_ca('SELECT id, ma, ten FROM tai_khoan_ke_toan WHERE cong_ty_id = ? AND da_xoa = 0 AND dang_hoat_dong = 1 ORDER BY ma', [$ct]);
        $v = ['ngay' => date('Y-m-d'), 'dien_giai' => '', 'dong' => []];
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v['ngay'] = $this->nhap('ngay');
            $v['dien_giai'] = trim($this->nhap('dien_giai'));
            $hop_le = array_column($tk, 'id');
            $no = 0.0;
            $co = 0.0;
            $ds = [];
            foreach ((array) ($_POST['dong'] ?? []) as $d) {
                $id = (int) ($d['tai_khoan_id'] ?? 0);
                $n = (float) NhapDuLieu::chuan_so((string) ($d['no'] ?? '')) ?: 0.0;
                $c = (float) NhapDuLieu::chuan_so((string) ($d['co'] ?? '')) ?: 0.0;
                $v['dong'][] = ['tai_khoan_id' => $id, 'no' => $d['no'] ?? '', 'co' => $d['co'] ?? ''];
                if ($id === 0 && $n == 0 && $c == 0) {
                    continue;
                }
                if (!in_array((string) $id, array_map('strval', $hop_le), true)) {
                    $loi[] = 'Có dòng chưa chọn tài khoản hợp lệ.';
                } elseif ($n < 0 || $c < 0 || ($n > 0 && $c > 0) || ($n == 0 && $c == 0) || $n > 999999999999 || $c > 999999999999) {
                    $loi[] = 'Mỗi dòng chỉ nhập số tiền ở một bên Nợ hoặc Có, lớn hơn 0.';
                }
                $no += $n;
                $co += $c;
                $ds[] = [$id, round($n, 2), round($c, 2)];
            }
            if (!KiemTra::ngay($v['ngay'])) {
                $loi[] = 'Ngày không hợp lệ.';
            } elseif ($v['ngay'] > date('Y-m-d')) {
                $loi[] = 'Ngày bút toán không được ở tương lai.';
            }
            if (count($ds) < 2) {
                $loi[] = 'Bút toán cần ít nhất hai dòng.';
            }
            if (abs($no - $co) > 0.004) {
                $loi[] = 'Tổng Nợ (' . number_format($no, 0, ',', '.') . ') phải bằng tổng Có (' . number_format($co, 0, ',', '.') . ').';
            }
            if (mb_strlen($v['dien_giai']) > 500) {
                $loi[] = 'Diễn giải tối đa 500 ký tự.';
            }
            $loi = array_values(array_unique($loi));
            if (!$loi) {
                try {
                    KhoaSo::bat_buoc($v['ngay']);
                    $id = CoSoDuLieu::giao_dich(static function () use ($ct, $v, $ds): int {
                        $n = (int) CoSoDuLieu::lay_gia_tri("SELECT COALESCE(MAX(CAST(SUBSTRING(so, 4) AS UNSIGNED)), 0) + 1 FROM but_toan WHERE cong_ty_id = ? AND nguon = 'thu_cong'", [$ct]);
                        $bid = CoSoDuLieu::chen("INSERT INTO but_toan (cong_ty_id, so, ngay, dien_giai, nguon, nguoi_tao_id) VALUES (?, ?, ?, ?, 'thu_cong', ?)",
                            [$ct, 'BT-' . str_pad((string) $n, 6, '0', STR_PAD_LEFT), $v['ngay'], $v['dien_giai'] ?: null, (int) XacThuc::nguoi_dung()['id']]);
                        foreach ($ds as [$tid, $n1, $c1]) {
                            CoSoDuLieu::thuc_thi('INSERT INTO but_toan_dong (cong_ty_id, but_toan_id, tai_khoan_id, no, co) VALUES (?, ?, ?, ?, ?)', [$ct, $bid, $tid, $n1, $c1]);
                        }
                        return $bid;
                    });
                    NhatKy::ghi('tao', 'but_toan', $id);
                    Flash::thanh_cong('Đã ghi bút toán.');
                    $this->chuyen_huong('/ke-toan/but-toan?nguon=thu_cong&tu=' . date('Y-m-01', strtotime($v['ngay'])));
                } catch (KhoLoi $e) {
                    $loi[] = $e->getMessage();
                }
            }
        }
        while (count($v['dong']) < 4) {
            $v['dong'][] = ['tai_khoan_id' => 0, 'no' => '', 'co' => ''];
        }
        $this->hien('ke_toan/but_toan_bieu_mau', ['tieu_de' => 'Thêm bút toán', 'v' => $v, 'loi' => $loi, 'tk' => $tk]);
    }

    /** Số dư các tài khoản doanh thu, chi phí đến hết một ngày (sau khi dựng lại bút toán tự sinh). */
    /** Thuế TNDN tạm tính trên lãi trước thuế của kỳ kết chuyển (lỗ thì không có thuế). */
    public static function thue_tndn(float $lai_truoc_thue): float
    {
        return HachToan::thue_tndn($lai_truoc_thue, (float) CaiDatCongTy::lay('thue_suat_tndn'));
    }

    private function so_du_ket_chuyen(int $ct, string $den): array
    {
        HachToan::dong_bo();
        return CoSoDuLieu::lay_tat_ca(
            "SELECT t.id, t.ma, t.ten, SUM(d.no) - SUM(d.co) AS so_du FROM tai_khoan_ke_toan t JOIN but_toan_dong d ON d.tai_khoan_id = t.id AND d.cong_ty_id = t.cong_ty_id
               JOIN but_toan b ON b.id = d.but_toan_id AND b.ngay <= ? WHERE t.cong_ty_id = ? AND t.da_xoa = 0 AND t.loai IN ('doanh_thu', 'chi_phi')
              GROUP BY t.id, t.ma, t.ten HAVING ABS(SUM(d.no) - SUM(d.co)) >= 0.005 ORDER BY t.ma", [$den, $ct]);
    }

    public function ket_chuyen(array $t): void
    {
        $ct = CongTyHienTai::bat_buoc();
        $den = KiemTra::ngay($this->nhap('den')) ? $this->nhap('den') : date('Y-m-d', strtotime('last day of previous month'));
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($den > date('Y-m-d')) {
                $loi[] = 'Ngày kết chuyển không được ở tương lai.';
            }
            $ds = $this->so_du_ket_chuyen($ct, $den);
            if (!$ds && !$loi) {
                $loi[] = 'Không có số dư doanh thu, chi phí nào cần kết chuyển đến hết ngày này.';
            }
            if (!$loi) {
                try {
                    KhoaSo::bat_buoc($den);
                    $ghi_tndn = $this->nhap('ghi_tndn') === '1';
                    $id = CoSoDuLieu::giao_dich(function () use ($ct, $den, $ds, $ghi_tndn): int {
                        $n = (int) CoSoDuLieu::lay_gia_tri("SELECT COALESCE(MAX(CAST(SUBSTRING(so, 4) AS UNSIGNED)), 0) + 1 FROM but_toan WHERE cong_ty_id = ? AND nguon = 'thu_cong'", [$ct]);
                        $bid = CoSoDuLieu::chen("INSERT INTO but_toan (cong_ty_id, so, ngay, dien_giai, nguon, nguoi_tao_id) VALUES (?, ?, ?, ?, 'thu_cong', ?)",
                            [$ct, 'BT-' . str_pad((string) $n, 6, '0', STR_PAD_LEFT), $den, 'Kết chuyển lãi (lỗ) đến hết ' . date('d.m.Y', strtotime($den)), (int) XacThuc::nguoi_dung()['id']]);
                        $lai = 0.0;
                        foreach ($ds as $x) {
                            $v = round((float) $x['so_du'], 2);
                            CoSoDuLieu::thuc_thi('INSERT INTO but_toan_dong (cong_ty_id, but_toan_id, tai_khoan_id, no, co) VALUES (?, ?, ?, ?, ?)', [$ct, $bid, (int) $x['id'], max(-$v, 0), max($v, 0)]);
                            $lai -= $v;
                        }
                        $tk = static fn(string $ma): int => (int) CoSoDuLieu::lay_gia_tri('SELECT id FROM tai_khoan_ke_toan WHERE cong_ty_id = ? AND ma = ?', [$ct, $ma]);
                        $thue = $ghi_tndn ? self::thue_tndn($lai) : 0.0;
                        if ($thue > 0) {
                            // Ghi nhận chi phí thuế TNDN (821) phải nộp (3334) rồi kết chuyển 821 như các chi phí khác
                            $dong_but = static fn(int $tai_khoan, float $no, float $co) => CoSoDuLieu::thuc_thi('INSERT INTO but_toan_dong (cong_ty_id, but_toan_id, tai_khoan_id, no, co) VALUES (?, ?, ?, ?, ?)', [$ct, $bid, $tai_khoan, $no, $co]);
                            $dong_but($tk('821'), $thue, 0);
                            $dong_but($tk('3334'), 0, $thue);
                            $dong_but($tk('821'), 0, $thue);
                            $lai -= $thue;
                        }
                        CoSoDuLieu::thuc_thi('INSERT INTO but_toan_dong (cong_ty_id, but_toan_id, tai_khoan_id, no, co) VALUES (?, ?, ?, ?, ?)', [$ct, $bid, $tk('421'), max(-$lai, 0), max($lai, 0)]);
                        return $bid;
                    });
                    NhatKy::ghi('tao', 'ket_chuyen', $id, ['den' => $den, 'ghi_tndn' => $ghi_tndn]);
                    Flash::thanh_cong('Đã kết chuyển lãi (lỗ) vào tài khoản 421.');
                    $this->chuyen_huong('/ke-toan/but-toan?nguon=thu_cong&tu=' . date('Y-m-01', strtotime($den)));
                } catch (KhoLoi $e) {
                    $loi[] = $e->getMessage();
                }
            }
        }
        $this->hien('ke_toan/ket_chuyen', ['tieu_de' => 'Kết chuyển cuối kỳ', 'den' => $den, 'ds' => $this->so_du_ket_chuyen($ct, $den), 'loi' => $loi]);
    }

    public function but_toan_xoa(array $t): void
    {
        $ct = CongTyHienTai::bat_buoc();
        $b = CoSoDuLieu::lay_mot("SELECT * FROM but_toan WHERE id = ? AND cong_ty_id = ? AND nguon = 'thu_cong'", [(int) $t['id'], $ct]) ?? $this->khong_tim_thay();
        try {
            KhoaSo::bat_buoc($b['ngay']);
        } catch (KhoLoi $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/ke-toan/but-toan?nguon=thu_cong');
        }
        CoSoDuLieu::thuc_thi('DELETE FROM but_toan WHERE id = ? AND cong_ty_id = ?', [(int) $b['id'], $ct]);
        NhatKy::ghi('xoa', 'but_toan', (int) $b['id'], ['so' => $b['so']]);
        Flash::thanh_cong('Đã xóa bút toán ' . $b['so'] . '.');
        $this->chuyen_huong('/ke-toan/but-toan?nguon=thu_cong');
    }
}

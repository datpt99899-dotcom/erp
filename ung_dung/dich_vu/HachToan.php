<?php
declare(strict_types=1);

/**
 * Kế toán sổ cái. Bút toán tự sinh được dựng lại từ các chứng từ đã ghi sổ, nên luôn khớp chứng từ
 * (kể cả sau khi bỏ ghi sổ). Bút toán nhập tay (nguon = thu_cong) được giữ nguyên.
 *
 * Để không dựng lại mỗi lần xem, sổ được LƯU và chỉ dựng lại khi dữ liệu nguồn đổi: mỗi lần gọi dong_bo()
 * tính một dấu vân tay (checksum) các cột chứng từ mà quy tắc hạch toán dùng; trùng với dấu đã lưu ở lần dựng
 * trước (và số bút toán tự sinh còn nguyên) thì bỏ qua. Cách này không phụ thuộc chỗ nào đã sửa dữ liệu
 * (màn hình, lệnh SQL, khôi phục sao lưu) nên không bao giờ cho sổ cũ. Đổi quy tắc hạch toán thì tăng PHIEN_BAN_QUY_TAC.
 */
final class HachToan
{
    public const TAI_KHOAN = [
        ['111', 'Tiền mặt', 'tai_san', 'no'], ['112', 'Tiền gửi ngân hàng', 'tai_san', 'no'], ['131', 'Phải thu của khách hàng', 'tai_san', 'no'],
        ['133', 'Thuế GTGT được khấu trừ', 'tai_san', 'no'], ['156', 'Hàng hóa', 'tai_san', 'no'],
        ['331', 'Phải trả cho người bán', 'no_phai_tra', 'co'], ['334', 'Phải trả người lao động', 'no_phai_tra', 'co'], ['3331', 'Thuế GTGT phải nộp', 'no_phai_tra', 'co'],
        ['3334', 'Thuế thu nhập doanh nghiệp', 'no_phai_tra', 'co'], ['3335', 'Thuế thu nhập cá nhân', 'no_phai_tra', 'co'], ['3383', 'Bảo hiểm xã hội', 'no_phai_tra', 'co'],
        ['411', 'Vốn đầu tư của chủ sở hữu', 'von', 'co'], ['421', 'Lợi nhuận sau thuế chưa phân phối', 'von', 'co'],
        ['511', 'Doanh thu bán hàng', 'doanh_thu', 'co'], ['515', 'Doanh thu hoạt động tài chính (lãi tỷ giá)', 'doanh_thu', 'co'], ['711', 'Thu nhập khác', 'doanh_thu', 'co'],
        ['632', 'Giá vốn hàng bán', 'chi_phi', 'no'], ['635', 'Chi phí tài chính (lỗ tỷ giá)', 'chi_phi', 'no'], ['642', 'Chi phí quản lý doanh nghiệp', 'chi_phi', 'no'], ['811', 'Chi phí khác', 'chi_phi', 'no'], ['821', 'Chi phí thuế thu nhập doanh nghiệp', 'chi_phi', 'no'],
    ];
    /** Tăng khi sửa quy tắc hạch toán trong dong_bo() để mọi công ty được dựng lại một lần. */
    private const PHIEN_BAN_QUY_TAC = 3;
    private const KHOA_DAU_VAN_TAY = 'so_cai_dau_van_tay';
    /** Bảng nguồn và các cột mà dong_bo() đọc (đổi một trong các cột này thì sổ phải dựng lại). */
    private const NGUON_DAU_VAN_TAY = [
        'tai_khoan_quy'       => ['id', 'ten', 'loai', 'so_du_dau', 'da_xoa'],
        'tai_khoan_ke_toan'   => ['id', 'ma', 'da_xoa'],
        'don_hang_khach'      => ['id', 'so', 'ngay', 'khach_hang_id', 'tong_thue', 'tong_thanh_toan', 'trang_thai', 'da_xoa'],
        'tra_lai_hang_khach'  => ['id', 'so', 'ngay', 'doi_tac_id', 'tong_thue', 'tong_thanh_toan', 'da_ghi_so', 'da_xoa'],
        'hoa_don_nhan_hang'   => ['id', 'so', 'ngay', 'nha_cung_cap_id', 'tong_thue', 'tong_thanh_toan', 'da_ghi_so', 'da_xoa'],
        'tra_lai_hang_ncc'    => ['id', 'so', 'ngay', 'doi_tac_id', 'tong_thue', 'tong_thanh_toan', 'da_ghi_so', 'da_xoa'],
        'chi_phi_bo_sung'     => ['id', 'so', 'ngay', 'so_tien', 'da_ghi_so', 'da_xoa'],
        'so_kho'              => ['id', 'ngay', 'loai_chung_tu', 'chung_tu_id', 'so_luong', 'gia_von'],
        'phieu_thu_chi'       => ['id', 'so', 'loai', 'ngay', 'so_tien', 'so_tien_cong_no', 'nhom_cong_no', 'doi_tac_id', 'don_hang_id', 'don_dat_ncc_id', 'tai_khoan_id', 'ly_do_id', 'da_ghi_so', 'da_xoa'],
        'ly_do_thu_chi'       => ['id', 'nhom'],
        'nop_thue'            => ['id', 'phieu_chi_id', 'loai_thue', 'da_xoa'],
        'dieu_chinh_cong_no'  => ['id', 'so', 'ngay', 'doi_tac_id', 'nhom_cong_no', 'kieu', 'so_tien', 'da_ghi_so', 'da_xoa'],
        'bang_luong'          => ['id', 'so', 'nam', 'thang', 'tong_thu_nhap', 'tong_bh', 'tong_thue', 'da_ghi_so', 'da_xoa'],
    ];
    private const DON_BAN = "'dang_xu_ly','da_san_xuat_xong','da_giao_hang','hoan_tat'";

    /** Tạo hệ thống tài khoản mặc định cho công ty nếu chưa có (chạy lại không sao). */
    public static function bao_dam_tai_khoan(?int $ct = null): void
    {
        $ct ??= CongTyHienTai::bat_buoc();
        foreach (self::TAI_KHOAN as [$ma, $ten, $loai, $tc]) {
            CoSoDuLieu::thuc_thi('INSERT IGNORE INTO tai_khoan_ke_toan (cong_ty_id, ma, ten, loai, tinh_chat, la_he_thong) VALUES (?, ?, ?, ?, ?, 1)', [$ct, $ma, $ten, $loai, $tc]);
        }
    }

    /**
     * Chênh lệch tỷ giá của một phiếu thu/chi: so_tien là tiền thực vào/ra quỹ (VND), so_tien_cong_no là giá trị công nợ được giảm.
     * Phiếu thu: nhận nhiều hơn công nợ là lãi (515), ít hơn là lỗ (635). Phiếu chi ngược lại: trả nhiều hơn công nợ là lỗ, ít hơn là lãi.
     * @return array{0:float,1:float} [lãi, lỗ]; hàm thuần, không đọc CSDL
     */
    public static function chenh_lech_ty_gia(string $loai, float $so_tien, float $so_tien_cong_no): array
    {
        $cl = round($so_tien - $so_tien_cong_no, 2);
        return $loai === 'thu' ? [max($cl, 0.0), max(-$cl, 0.0)] : [max(-$cl, 0.0), max($cl, 0.0)];
    }

    /** Thuế TNDN tạm tính = lãi trước thuế × thuế suất (%); lỗ hoặc không có lãi thì không có thuế. Hàm thuần. */
    public static function thue_tndn(float $lai_truoc_thue, float $thue_suat_phan_tram): float
    {
        return $lai_truoc_thue > 0 ? round($lai_truoc_thue * $thue_suat_phan_tram / 100, 2) : 0.0;
    }

    /** Dấu vân tay của toàn bộ dữ liệu nguồn của công ty (một chuỗi md5) và số bút toán tự sinh hiện có. */
    private static function dau_van_tay(int $ct): string
    {
        $truy_van = [];
        $tham_so = [];
        foreach (self::NGUON_DAU_VAN_TAY as $bang => $cot) {
            $ham = implode(", '|', ", array_map(static fn(string $c): string => "IFNULL(`$c`, '~')", $cot));
            $truy_van[] = "SELECT '$bang' AS k, COUNT(*) AS n, COALESCE(SUM(CRC32(CONCAT($ham))), 0) AS h FROM `$bang` WHERE cong_ty_id = ?";
            $tham_so[] = $ct;
        }
        $truy_van[] = "SELECT 'but_toan_tu_sinh' AS k, COUNT(*) AS n, COALESCE(SUM(id), 0) AS h FROM but_toan WHERE cong_ty_id = ? AND nguon <> 'thu_cong'";
        $tham_so[] = $ct;
        $x = [self::PHIEN_BAN_QUY_TAC];
        foreach (CoSoDuLieu::lay_tat_ca(implode(' UNION ALL ', $truy_van), $tham_so) as $d) {
            $x[] = $d['k'] . ':' . $d['n'] . ':' . $d['h'];
        }
        return md5(implode(';', $x));
    }

    /** Dựng lại sổ cái từ chứng từ nếu dữ liệu nguồn đã đổi kể từ lần dựng trước; ngược lại dùng sổ đã lưu. */
    public static function dong_bo(): void
    {
        $ct = CongTyHienTai::bat_buoc();
        self::bao_dam_tai_khoan($ct);
        $dau = self::dau_van_tay($ct);
        $da_luu = CoSoDuLieu::lay_gia_tri('SELECT gia_tri FROM cai_dat WHERE cong_ty_id = ? AND khoa = ?', [$ct, self::KHOA_DAU_VAN_TAY]);
        if ($da_luu === $dau) {
            return;
        }
        self::dung_lai($ct);
        // Dấu được tính lại sau khi dựng (vì số bút toán tự sinh đã đổi) rồi mới lưu.
        CaiDatCongTy::dat(self::KHOA_DAU_VAN_TAY, self::dau_van_tay($ct), $ct);
    }

    /** Dựng lại toàn bộ bút toán tự sinh (không dùng dấu vân tay). */
    public static function dung_lai(?int $ct = null): void
    {
        $ct ??= CongTyHienTai::bat_buoc();
        self::bao_dam_tai_khoan($ct);
        CoSoDuLieu::giao_dich(static function () use ($ct): void {
            CoSoDuLieu::thuc_thi("DELETE FROM but_toan WHERE cong_ty_id = ? AND nguon <> 'thu_cong'", [$ct]);
            $tk = [];
            foreach (CoSoDuLieu::lay_tat_ca('SELECT id, ma FROM tai_khoan_ke_toan WHERE cong_ty_id = ?', [$ct]) as $x) {
                $tk[$x['ma']] = (int) $x['id'];
            }
            $them = static function (string $nguon, int $nid, string $ngay, string $dg, array $dong) use ($ct, $tk): void {
                $no = 0.0;
                $co = 0.0;
                $dong = array_values(array_filter($dong, static fn(array $d): bool => abs((float) $d[1]) > 0.004 || abs((float) $d[2]) > 0.004));
                foreach ($dong as $d) {
                    $no += (float) $d[1];
                    $co += (float) $d[2];
                }
                if (!$dong || abs($no - $co) > 0.01 || !isset($tk['111'])) {
                    return;
                }
                $id = CoSoDuLieu::chen('INSERT INTO but_toan (cong_ty_id, so, ngay, dien_giai, nguon, nguon_id) VALUES (?, ?, ?, ?, ?, ?)', [$ct, 'TD-' . $nguon . '-' . $nid, $ngay, $dg, $nguon, $nid]);
                foreach ($dong as $d) {
                    CoSoDuLieu::thuc_thi('INSERT INTO but_toan_dong (cong_ty_id, but_toan_id, tai_khoan_id, no, co, doi_tac_id) VALUES (?, ?, ?, ?, ?, ?)',
                        [$ct, $id, $tk[$d[0]], round((float) $d[1], 2), round((float) $d[2], 2), $d[3] ?? null]);
                }
            };
            $quy_tk = static fn(?string $loai): string => $loai === 'tien_mat' ? '111' : '112';

            // Số dư đầu của quỹ
            foreach (CoSoDuLieu::lay_tat_ca('SELECT id, ten, loai, so_du_dau FROM tai_khoan_quy WHERE cong_ty_id = ? AND da_xoa = 0 AND so_du_dau <> 0', [$ct]) as $q) {
                $v = (float) $q['so_du_dau'];
                $them('so_du_quy', (int) $q['id'], '2000-01-01', 'Số dư đầu ' . $q['ten'], [[$quy_tk($q['loai']), max($v, 0), max(-$v, 0)], ['411', max(-$v, 0), max($v, 0)]]);
            }
            // Bán hàng: ghi nhận khi đơn đã xác nhận (cùng cơ sở với công nợ)
            foreach (CoSoDuLieu::lay_tat_ca('SELECT id, so, ngay, khach_hang_id, tong_thue, tong_thanh_toan FROM don_hang_khach WHERE cong_ty_id = ? AND da_xoa = 0 AND trang_thai IN (' . self::DON_BAN . ')', [$ct]) as $d) {
                $them('don_hang_khach', (int) $d['id'], $d['ngay'], 'Bán hàng đơn ' . $d['so'], [['131', $d['tong_thanh_toan'], 0, (int) $d['khach_hang_id']], ['511', 0, (float) $d['tong_thanh_toan'] - (float) $d['tong_thue']], ['3331', 0, $d['tong_thue']]]);
            }
            foreach (CoSoDuLieu::lay_tat_ca('SELECT id, so, ngay, doi_tac_id, tong_thue, tong_thanh_toan FROM tra_lai_hang_khach WHERE cong_ty_id = ? AND da_xoa = 0 AND da_ghi_so = 1', [$ct]) as $d) {
                $them('tra_lai_hang_khach', (int) $d['id'], $d['ngay'], 'Khách trả lại hàng ' . $d['so'], [['511', (float) $d['tong_thanh_toan'] - (float) $d['tong_thue'], 0], ['3331', $d['tong_thue'], 0], ['131', 0, $d['tong_thanh_toan'], (int) $d['doi_tac_id']]]);
            }
            // Mua hàng
            foreach (CoSoDuLieu::lay_tat_ca('SELECT id, so, ngay, nha_cung_cap_id, tong_thue, tong_thanh_toan FROM hoa_don_nhan_hang WHERE cong_ty_id = ? AND da_xoa = 0 AND da_ghi_so = 1', [$ct]) as $d) {
                $them('hoa_don_nhan_hang', (int) $d['id'], $d['ngay'], 'Nhận hàng ' . $d['so'], [['156', (float) $d['tong_thanh_toan'] - (float) $d['tong_thue'], 0], ['133', $d['tong_thue'], 0], ['331', 0, $d['tong_thanh_toan'], (int) $d['nha_cung_cap_id']]]);
            }
            foreach (CoSoDuLieu::lay_tat_ca('SELECT id, so, ngay, doi_tac_id, tong_thue, tong_thanh_toan FROM tra_lai_hang_ncc WHERE cong_ty_id = ? AND da_xoa = 0 AND da_ghi_so = 1', [$ct]) as $d) {
                $them('tra_lai_hang_ncc', (int) $d['id'], $d['ngay'], 'Trả lại hàng nhà cung cấp ' . $d['so'], [['331', $d['tong_thanh_toan'], 0, (int) $d['doi_tac_id']], ['156', 0, (float) $d['tong_thanh_toan'] - (float) $d['tong_thue']], ['133', 0, $d['tong_thue']]]);
            }
            // Chi phí bổ sung (vận chuyển, bốc xếp...) được cộng vào giá vốn hàng tồn: chuyển từ chi phí (642) sang hàng hóa (156)
            foreach (CoSoDuLieu::lay_tat_ca('SELECT id, so, ngay, so_tien FROM chi_phi_bo_sung WHERE cong_ty_id = ? AND da_xoa = 0 AND da_ghi_so = 1', [$ct]) as $c) {
                $them('chi_phi_bo_sung', (int) $c['id'], $c['ngay'], 'Tính chi phí bổ sung ' . $c['so'] . ' vào giá hàng tồn', [['156', $c['so_tien'], 0], ['642', 0, $c['so_tien']]]);
            }
            // Giá vốn và biến động tồn kho theo sổ kho
            foreach (CoSoDuLieu::lay_tat_ca('SELECT loai_chung_tu AS lc, chung_tu_id AS cid, MIN(ngay) AS ngay, SUM(so_luong * gia_von) AS v FROM so_kho WHERE cong_ty_id = ? GROUP BY loai_chung_tu, chung_tu_id', [$ct]) as $k) {
                $v = round((float) $k['v'], 2);
                if (abs($v) < 0.005 || in_array($k['lc'], ['hoa_don_nhan_hang', 'tra_lai_hang_ncc', 'chuyen_kho_nhap', 'chuyen_kho_xuat'], true)) {
                    continue;
                }
                $n = 'kho_' . $k['lc'];
                if ($k['lc'] === 'phieu_xuat_kho') {
                    $them($n, (int) $k['cid'], $k['ngay'], 'Giá vốn hàng xuất bán', [['632', -$v, 0], ['156', 0, -$v]]);
                } elseif ($k['lc'] === 'tra_lai_hang_khach') {
                    $them($n, (int) $k['cid'], $k['ngay'], 'Nhập lại hàng khách trả, hoàn giá vốn', [['156', $v, 0], ['632', 0, $v]]);
                } else {
                    $ben = $k['lc'] === 'phieu_kho' ? '411' : '711';
                    $them($n, (int) $k['cid'], $k['ngay'], 'Điều chỉnh tồn kho (' . $k['lc'] . ')', $v > 0 ? [['156', $v, 0], [$ben, 0, $v]] : [['811', -$v, 0], ['156', 0, -$v]]);
                }
            }
            // Phiếu thu, phiếu chi
            foreach (CoSoDuLieu::lay_tat_ca(
                "SELECT p.id, p.so, p.loai, p.ngay, p.so_tien, p.so_tien_cong_no AS cn, p.nhom_cong_no, p.doi_tac_id, p.don_hang_id, p.don_dat_ncc_id, q.loai AS loai_quy, l.nhom AS nhom_ly_do, nt.loai_thue
                   FROM phieu_thu_chi p JOIN tai_khoan_quy q ON q.id = p.tai_khoan_id AND q.cong_ty_id = p.cong_ty_id LEFT JOIN ly_do_thu_chi l ON l.id = p.ly_do_id AND l.cong_ty_id = p.cong_ty_id
                   LEFT JOIN nop_thue nt ON nt.phieu_chi_id = p.id AND nt.cong_ty_id = p.cong_ty_id AND nt.da_xoa = 0
                  WHERE p.cong_ty_id = ? AND p.da_xoa = 0 AND p.da_ghi_so = 1", [$ct]) as $p) {
                $quy = $quy_tk($p['loai_quy']);
                $st = (float) $p['so_tien'];
                $cn = (float) $p['cn'];
                $dt = $p['doi_tac_id'] ? (int) $p['doi_tac_id'] : null;
                $thuan_khac = $p['nhom_ly_do'] === 'khac' && !$dt && !$p['don_hang_id'] && !$p['don_dat_ncc_id'];
                [$lai_tg, $lo_tg] = self::chenh_lech_ty_gia((string) $p['loai'], $st, $cn);
                if ($p['loai'] === 'thu') {
                    $dd = $thuan_khac ? '711' : ($p['nhom_cong_no'] === 'nha_cung_cap' ? '331' : '131');
                    $them('phieu_thu_chi', (int) $p['id'], $p['ngay'], 'Phiếu thu ' . $p['so'], [[$quy, $st, 0], [$dd, 0, $cn, $dd === '711' ? null : $dt], ['515', 0, $lai_tg], ['635', $lo_tg, 0]]);
                } else {
                    $dd = match (true) { $p['nhom_ly_do'] === 'nop_thue' => match ($p['loai_thue'] ?? '') { 'tncn' => '3335', 'tndn' => '3334', 'khac' => '3383', default => '3331' }, $p['nhom_ly_do'] === 'tra_luong' => '334', $thuan_khac => '642', $p['nhom_cong_no'] === 'nha_cung_cap' => '331', default => '131' };
                    $them('phieu_thu_chi', (int) $p['id'], $p['ngay'], 'Phiếu chi ' . $p['so'], [[$dd, $cn, 0, in_array($dd, ['331', '131'], true) ? $dt : null], ['635', $lo_tg, 0], [$quy, 0, $st], ['515', 0, $lai_tg]]);
                }
            }
            // Điều chỉnh công nợ
            foreach (CoSoDuLieu::lay_tat_ca('SELECT id, so, ngay, doi_tac_id, nhom_cong_no, kieu, so_tien FROM dieu_chinh_cong_no WHERE cong_ty_id = ? AND da_xoa = 0 AND da_ghi_so = 1', [$ct]) as $a) {
                $kh = $a['nhom_cong_no'] === 'khach_hang';
                $tang = $a['kieu'] === 'tang';
                $dt = (int) $a['doi_tac_id'];
                if ($kh) {
                    $them('dieu_chinh_cong_no', (int) $a['id'], $a['ngay'], 'Điều chỉnh công nợ khách ' . $a['so'], $tang ? [['131', $a['so_tien'], 0, $dt], ['711', 0, $a['so_tien']]] : [['811', $a['so_tien'], 0], ['131', 0, $a['so_tien'], $dt]]);
                } else {
                    $them('dieu_chinh_cong_no', (int) $a['id'], $a['ngay'], 'Điều chỉnh công nợ nhà cung cấp ' . $a['so'], $tang ? [['811', $a['so_tien'], 0], ['331', 0, $a['so_tien'], $dt]] : [['331', $a['so_tien'], 0, $dt], ['711', 0, $a['so_tien']]]);
                }
            }
            // Bảng lương
            foreach (CoSoDuLieu::lay_tat_ca('SELECT id, so, nam, thang, tong_thu_nhap, tong_bh, tong_thue FROM bang_luong WHERE cong_ty_id = ? AND da_xoa = 0 AND da_ghi_so = 1', [$ct]) as $b) {
                $ngay = date('Y-m-t', strtotime(sprintf('%04d-%02d-01', (int) $b['nam'], (int) $b['thang'])));
                $them('bang_luong', (int) $b['id'], $ngay, 'Chi phí lương ' . $b['so'], [['642', $b['tong_thu_nhap'], 0], ['3383', 0, $b['tong_bh']], ['3335', 0, $b['tong_thue']], ['334', 0, (float) $b['tong_thu_nhap'] - (float) $b['tong_bh'] - (float) $b['tong_thue']]]);
            }
        });
    }
}

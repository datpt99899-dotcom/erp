<?php
declare(strict_types=1);

/** Nhập dữ liệu hàng loạt từ bảng tính: kiểm tra toàn bộ trước, chỉ ghi khi không có lỗi (tất cả hoặc không gì cả). */
final class NhapDuLieu
{
    /** loại => [tên, quyền tạo, các cột khóa => [tiêu đề, bắt buộc, ví dụ]] */
    public static function loai(): array
    {
        $dt = [
            'ma' => ['Mã', false, 'KH001 (bỏ trống để tự cấp)'], 'ten' => ['Tên', true, 'Công ty ABC'], 'ten_day_du' => ['Tên đầy đủ', false, ''],
            'ma_so_thue' => ['Mã số thuế', false, '0123456789'], 'dia_chi' => ['Địa chỉ', false, ''], 'dien_thoai' => ['Điện thoại', false, '0901234567'],
            'email' => ['Email', false, 'a@abc.vn'], 'han_thanh_toan_ngay' => ['Hạn thanh toán (ngày)', false, '30'], 'han_muc_cong_no' => ['Hạn mức công nợ', false, '50000000'],
            'ghi_chu' => ['Ghi chú', false, ''],
        ];
        return [
            'khach_hang' => ['Khách hàng', 'khach_hang.tao', $dt],
            'nha_cung_cap' => ['Nhà cung cấp', 'nha_cung_cap.tao', $dt],
            'mat_hang' => ['Mặt hàng', 'mat_hang.tao', [
                'ma' => ['Mã', false, 'SP001 (bỏ trống để tự cấp)'], 'ten' => ['Tên', true, 'Bút bi'], 'loai' => ['Loại (Hàng hóa/Dịch vụ)', false, 'Hàng hóa'],
                'don_vi' => ['Đơn vị tính', true, 'Cái'], 'nhom' => ['Nhóm mặt hàng', false, ''], 'thue_suat' => ['Thuế suất (tên hoặc %)', false, '10%'],
                'gia_ban' => ['Giá bán', false, '12000'], 'gia_mua' => ['Giá mua', false, '8000'], 'ton_toi_thieu' => ['Tồn tối thiểu', false, '10'], 'ma_vach' => ['Mã vạch', false, ''],
            ]],
            'ton_dau_ky' => ['Tồn kho đầu kỳ (tạo phiếu nhập kho nháp)', 'phieu_kho.tao', [
                'ma_mat_hang' => ['Mã mặt hàng', true, 'SP001'], 'so_luong' => ['Số lượng', true, '100'],
            ]],
            'cong_no_dau_ky' => ['Công nợ đầu kỳ (tạo phiếu điều chỉnh tăng nợ nháp)', 'dieu_chinh_cong_no.tao', [
                'ma_doi_tac' => ['Mã khách hàng/nhà cung cấp', true, 'KH001'], 'so_tien' => ['Số dư nợ', true, '15000000'], 'ghi_chu' => ['Ghi chú', false, ''],
            ]],
        ];
    }

    public static function chuan(string $s): string
    {
        $s = mb_strtolower(trim($s));
        $s = str_replace(['đ', 'Đ'], 'd', $s);
        if (class_exists('Transliterator')) {
            $s = (string) transliterator_transliterate('NFD; [:Nonspacing Mark:] Remove; NFC', $s);
        }
        return preg_replace('/[^a-z0-9]+/', '', $s) ?? '';
    }

    /** Hiểu cả 5.000.000 / 5,000,000 / 5000000 / 1.234,5 / 1,234.5 / 12,5. */
    public static function chuan_so(string $g): string
    {
        $g = preg_replace('/[\s\x{00A0}]/u', '', trim($g)) ?? '';
        if (preg_match('/^\d{1,3}(\.\d{3})+(,\d+)?$/', $g)) {
            return str_replace(',', '.', str_replace('.', '', $g));
        }
        if (preg_match('/^\d{1,3}(,\d{3})+(\.\d+)?$/', $g)) {
            return str_replace(',', '', $g);
        }
        if (preg_match('/^\d+,\d{1,3}$/', $g)) {
            return str_replace(',', '.', $g);
        }
        return $g;
    }

    private static function so(string $g, string $nhan, array &$loi, float $max = 999999999999): ?float
    {
        $g = self::chuan_so($g);
        if ($g === '') {
            return 0.0;
        }
        if (!is_numeric($g) || (float) $g < 0 || (float) $g > $max) {
            $loi[] = "$nhan phải là số không âm.";
            return null;
        }
        return (float) $g;
    }

    /**
     * @param array $bang dòng đầu là tiêu đề
     * @param array $tham_so cho tồn đầu kỳ/công nợ đầu kỳ: kho_id, ngay, chi_nhanh_id, nhom
     * @return array{0:array,1:array,2:array} [bản ghi hợp lệ, lỗi theo dòng [dòng => [thông báo]], tóm tắt]
     */
    public static function kiem_tra(string $loai, array $bang, array $tham_so): array
    {
        $dn = self::loai()[$loai] ?? throw new InvalidArgumentException('Loại không hợp lệ.');
        $cot = $dn[2];
        $tieu_de = array_shift($bang) ?? [];
        $vi_tri = [];
        foreach ($tieu_de as $i => $t) {
            $k = self::chuan(str_replace('*', '', (string) $t));
            foreach ($cot as $khoa => [$ten]) {
                if (!isset($vi_tri[$khoa]) && ($k === self::chuan($ten) || $k === self::chuan(preg_replace('/\(.*$/u', '', $ten)))) {
                    $vi_tri[$khoa] = $i;
                }
            }
        }
        $thieu = [];
        foreach ($cot as $khoa => [$ten, $bb]) {
            if ($bb && !isset($vi_tri[$khoa])) {
                $thieu[] = $ten;
            }
        }
        if ($thieu) {
            return [[], [0 => ['Thiếu cột bắt buộc: ' . implode(', ', $thieu) . '. Hãy tải tệp mẫu và giữ nguyên tiêu đề cột.']], []];
        }
        if (!$bang) {
            return [[], [0 => ['Tệp không có dòng dữ liệu nào.']], []];
        }
        $ct = CongTyHienTai::bat_buoc();
        $ds = []; $loi_all = [];
        $thamchieu = self::tra_cuu($loai, $ct);
        $da_thay = [];
        foreach ($bang as $n => $d) {
            $dong_so = $n + 2;
            $g = static fn(string $k): string => isset($vi_tri[$k]) ? trim((string) ($d[$vi_tri[$k]] ?? '')) : '';
            $loi = [];
            $b = match ($loai) {
                'khach_hang', 'nha_cung_cap' => self::dong_doi_tac($loai, $g, $loi, $da_thay, $ct),
                'mat_hang' => self::dong_mat_hang($g, $loi, $da_thay, $thamchieu, $ct),
                'ton_dau_ky' => self::dong_ton($g, $loi, $da_thay, $thamchieu),
                'cong_no_dau_ky' => self::dong_cong_no($g, $loi, $da_thay, $thamchieu, (string) ($tham_so['nhom'] ?? '')),
            };
            if ($loi) {
                $loi_all[$dong_so] = $loi;
            } else {
                $b['_dong'] = $dong_so;
                $ds[] = $b;
            }
        }
        return [$ds, $loi_all, ['tong' => count($bang)]];
    }

    private static function tra_cuu(string $loai, int $ct): array
    {
        $r = [];
        if ($loai === 'mat_hang') {
            foreach (CoSoDuLieu::lay_tat_ca('SELECT id, ma, ten FROM don_vi_tinh WHERE cong_ty_id = ? AND da_xoa = 0', [$ct]) as $x) {
                $r['dv'][self::chuan($x['ten'])] = (int) $x['id'];
                $r['dv'][self::chuan($x['ma'])] ??= (int) $x['id'];
            }
            foreach (CoSoDuLieu::lay_tat_ca('SELECT id, ten FROM nhom_mat_hang WHERE cong_ty_id = ? AND da_xoa = 0', [$ct]) as $x) {
                $r['nhom'][self::chuan($x['ten'])] = (int) $x['id'];
            }
            foreach (CoSoDuLieu::lay_tat_ca('SELECT id, ten, ty_le FROM thue_suat WHERE cong_ty_id = ? AND da_xoa = 0', [$ct]) as $x) {
                $r['thue'][self::chuan($x['ten'])] = (int) $x['id'];
                $r['thue_tl'][rtrim(rtrim(number_format((float) $x['ty_le'], 2, '.', ''), '0'), '.')] ??= (int) $x['id'];
            }
        } elseif ($loai === 'ton_dau_ky') {
            foreach (CoSoDuLieu::lay_tat_ca("SELECT id, ma, loai FROM mat_hang WHERE cong_ty_id = ? AND da_xoa = 0", [$ct]) as $x) {
                $r['mh'][mb_strtolower($x['ma'])] = [(int) $x['id'], $x['loai']];
            }
        } elseif ($loai === 'cong_no_dau_ky') {
            foreach (CoSoDuLieu::lay_tat_ca('SELECT id, ma, la_khach_hang, la_nha_cung_cap FROM doi_tac WHERE cong_ty_id = ? AND da_xoa = 0', [$ct]) as $x) {
                $r['dt'][mb_strtolower($x['ma'])] = [(int) $x['id'], (int) $x['la_khach_hang'], (int) $x['la_nha_cung_cap']];
            }
        }
        return $r;
    }

    private static function dong_doi_tac(string $loai, callable $g, array &$loi, array &$da_thay, int $ct): array
    {
        $ten = $g('ten');
        if ($ten === '' || mb_strlen($ten) > 255) {
            $loi[] = 'Tên bắt buộc (tối đa 255 ký tự).';
        }
        $ma = $g('ma');
        if ($ma !== '') {
            if (!preg_match('/^[A-Za-z0-9._-]{1,30}$/', $ma)) {
                $loi[] = 'Mã chỉ gồm chữ không dấu, số, . - _ (tối đa 30 ký tự).';
            } elseif ((int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM doi_tac WHERE cong_ty_id = ? AND da_xoa = 0 AND ma = ?', [$ct, $ma]) > 0) {
                $loi[] = "Mã \"$ma\" đã tồn tại.";
            } elseif (isset($da_thay['ma'][mb_strtolower($ma)])) {
                $loi[] = "Mã \"$ma\" bị lặp trong tệp.";
            }
            $da_thay['ma'][mb_strtolower($ma)] = 1;
        }
        $mst = preg_replace('/[\s.-]/', '', $g('ma_so_thue'));
        if ($mst !== '' && !KiemTra::ma_so_thue($mst)) {
            $loi[] = 'Mã số thuế gồm 10 hoặc 13 chữ số.';
        }
        if ($g('email') !== '' && !KiemTra::email($g('email'))) {
            $loi[] = 'Email không đúng định dạng.';
        }
        if ($g('dien_thoai') !== '' && !KiemTra::dien_thoai($g('dien_thoai'))) {
            $loi[] = 'Số điện thoại không hợp lệ.';
        }
        $han = $g('han_thanh_toan_ngay');
        if ($han !== '' && (!ctype_digit($han) || (int) $han > 365)) {
            $loi[] = 'Hạn thanh toán là số ngày từ 0 đến 365.';
        }
        $mc = self::so($g('han_muc_cong_no'), 'Hạn mức công nợ', $loi);
        foreach (['dia_chi' => 500, 'ten_day_du' => 255] as $k => $max) {
            if (mb_strlen($g($k)) > $max) {
                $loi[] = "$k tối đa $max ký tự.";
            }
        }
        return ['ma' => $ma, 'ten' => $ten, 'ten_day_du' => $g('ten_day_du') ?: null, 'ma_so_thue' => $mst ?: null, 'dia_chi' => $g('dia_chi') ?: null,
            'dien_thoai' => $g('dien_thoai') ?: null, 'email' => $g('email') ?: null, 'han_thanh_toan_ngay' => (int) $han, 'han_muc_cong_no' => round((float) $mc, 2), 'ghi_chu' => $g('ghi_chu') ?: null];
    }

    private static function dong_mat_hang(callable $g, array &$loi, array &$da_thay, array $tc, int $ct): array
    {
        $ten = $g('ten');
        if ($ten === '' || mb_strlen($ten) > 255) {
            $loi[] = 'Tên bắt buộc (tối đa 255 ký tự).';
        }
        $ma = $g('ma');
        if ($ma !== '') {
            if (!preg_match('/^[A-Za-z0-9._-]{1,30}$/', $ma)) {
                $loi[] = 'Mã chỉ gồm chữ không dấu, số, . - _ (tối đa 30 ký tự).';
            } elseif ((int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM mat_hang WHERE cong_ty_id = ? AND da_xoa = 0 AND ma = ?', [$ct, $ma]) > 0) {
                $loi[] = "Mã \"$ma\" đã tồn tại.";
            } elseif (isset($da_thay['ma'][mb_strtolower($ma)])) {
                $loi[] = "Mã \"$ma\" bị lặp trong tệp.";
            }
            $da_thay['ma'][mb_strtolower($ma)] = 1;
        }
        $vach = $g('ma_vach');
        if ($vach !== '') {
            if (mb_strlen($vach) > 50) {
                $loi[] = 'Mã vạch tối đa 50 ký tự.';
            } elseif ((int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM mat_hang WHERE cong_ty_id = ? AND da_xoa = 0 AND ma_vach = ?', [$ct, $vach]) > 0 || isset($da_thay['vach'][$vach])) {
                $loi[] = 'Mã vạch đã dùng cho mặt hàng khác.';
            }
            $da_thay['vach'][$vach] = 1;
        }
        $lk = self::chuan($g('loai'));
        $loai = in_array($lk, ['dichvu', 'dv'], true) ? 'dich_vu' : 'hang_hoa';
        if ($lk !== '' && !in_array($lk, ['hanghoa', 'hh', 'dichvu', 'dv'], true)) {
            $loi[] = 'Loại chỉ nhận "Hàng hóa" hoặc "Dịch vụ".';
        }
        $dv = $tc['dv'][self::chuan($g('don_vi'))] ?? null;
        if ($g('don_vi') === '' || $dv === null) {
            $loi[] = 'Đơn vị tính "' . $g('don_vi') . '" không có trong danh mục (hãy thêm vào Danh mục chung trước).';
        }
        $nhom = null;
        if ($g('nhom') !== '') {
            $nhom = $tc['nhom'][self::chuan($g('nhom'))] ?? null;
            if ($nhom === null) {
                $loi[] = 'Nhóm mặt hàng "' . $g('nhom') . '" không có trong danh mục.';
            }
        }
        $thue = null;
        if ($g('thue_suat') !== '') {
            $t = $g('thue_suat');
            $thue = $tc['thue'][self::chuan($t)] ?? null;
            if ($thue === null && is_numeric(rtrim($t, '% '))) {
                $thue = $tc['thue_tl'][rtrim(rtrim(number_format((float) rtrim($t, '% '), 2, '.', ''), '0'), '.')] ?? null;
            }
            if ($thue === null) {
                $loi[] = 'Thuế suất "' . $t . '" không có trong danh mục.';
            }
        }
        return ['ma' => $ma, 'ten' => $ten, 'loai' => $loai, 'don_vi_id' => $dv, 'nhom_id' => $nhom, 'thue_suat_id' => $thue,
            'gia_ban' => round((float) self::so($g('gia_ban'), 'Giá bán', $loi), 2), 'gia_mua' => round((float) self::so($g('gia_mua'), 'Giá mua', $loi), 2),
            'ton_toi_thieu' => $loai === 'dich_vu' ? 0 : round((float) self::so($g('ton_toi_thieu'), 'Tồn tối thiểu', $loi), 3), 'ma_vach' => $vach ?: null, 'mo_ta' => null, 'dang_hoat_dong' => 1];
    }

    private static function dong_ton(callable $g, array &$loi, array &$da_thay, array $tc): array
    {
        $ma = mb_strtolower($g('ma_mat_hang'));
        $mh = $tc['mh'][$ma] ?? null;
        if ($mh === null) {
            $loi[] = 'Mã mặt hàng "' . $g('ma_mat_hang') . '" không tồn tại.';
        } elseif ($mh[1] !== 'hang_hoa') {
            $loi[] = 'Dịch vụ không có tồn kho.';
        } elseif (isset($da_thay['mh'][$ma])) {
            $loi[] = 'Mặt hàng bị lặp trong tệp.';
        }
        $da_thay['mh'][$ma] = 1;
        $sl = self::so($g('so_luong'), 'Số lượng', $loi, 999999999);
        if ($sl !== null && $sl <= 0) {
            $loi[] = 'Số lượng phải lớn hơn 0.';
        }
        return ['mat_hang_id' => $mh[0] ?? 0, 'so_luong' => round((float) $sl, 3)];
    }

    private static function dong_cong_no(callable $g, array &$loi, array &$da_thay, array $tc, string $nhom): array
    {
        $ma = mb_strtolower($g('ma_doi_tac'));
        $dt = $tc['dt'][$ma] ?? null;
        if ($dt === null) {
            $loi[] = 'Mã đối tác "' . $g('ma_doi_tac') . '" không tồn tại.';
        } elseif (($nhom === 'khach_hang' && !$dt[1]) || ($nhom === 'nha_cung_cap' && !$dt[2])) {
            $loi[] = 'Đối tác này không thuộc nhóm ' . ($nhom === 'khach_hang' ? 'khách hàng' : 'nhà cung cấp') . '.';
        } elseif (isset($da_thay['dt'][$ma])) {
            $loi[] = 'Đối tác bị lặp trong tệp (mỗi đối tác một dòng).';
        }
        $da_thay['dt'][$ma] = 1;
        $st = self::so($g('so_tien'), 'Số dư nợ', $loi);
        if ($st !== null && $st <= 0) {
            $loi[] = 'Số dư nợ phải lớn hơn 0.';
        }
        if (mb_strlen($g('ghi_chu')) > 300) {
            $loi[] = 'Ghi chú tối đa 300 ký tự.';
        }
        return ['doi_tac_id' => $dt[0] ?? 0, 'so_tien' => round((float) $st, 2), 'ghi_chu' => $g('ghi_chu')];
    }

    /** Ghi các bản ghi đã kiểm tra. Trả về [số bản ghi, thông báo, đường dẫn xem]. */
    public static function ghi(string $loai, array $ds, array $tham_so): array
    {
        return CoSoDuLieu::giao_dich(function () use ($loai, $ds, $tham_so): array {
            switch ($loai) {
                case 'khach_hang':
                case 'nha_cung_cap':
                    $mo = new DoiTacMo();
                    $nguoi = (int) XacThuc::nguoi_dung()['id'];
                    foreach ($ds as $b) {
                        unset($b['_dong']);
                        if ($b['ma'] === '') {
                            $b['ma'] = $mo->ma_ke_tiep($loai);
                        }
                        $id = $mo->tao($b + [$mo::cot_co($loai) => 1, 'la_khach_hang' => $loai === 'khach_hang' ? 1 : 0, 'la_nha_cung_cap' => $loai === 'nha_cung_cap' ? 1 : 0, 'la_doi_tac_khac' => 0,
                            'nhom_id' => null, 'phan_khuc_id' => null, 'nguon_id' => null, 'dieu_khoan_id' => null, 'nguoi_phu_trach_id' => $nguoi, 'dang_hoat_dong' => 1]);
                    }
                    NhatKy::ghi('nhap_excel', 'doi_tac', null, null, ['loai' => $loai, 'so_dong' => count($ds)]);
                    return [count($ds), 'khách hàng/nhà cung cấp', $loai === 'khach_hang' ? '/khach-hang' : '/nha-cung-cap'];
                case 'mat_hang':
                    $mo = new MatHangMo();
                    foreach ($ds as $b) {
                        unset($b['_dong']);
                        if ($b['ma'] === '') {
                            for ($i = 0; $i < 50; $i++) {
                                $ma = DaySo::tiep_theo('mat_hang');
                                if (!$mo->da_ton_tai('ma', $ma)) {
                                    $b['ma'] = $ma;
                                    break;
                                }
                            }
                        }
                        $mo->tao($b);
                    }
                    NhatKy::ghi('nhap_excel', 'mat_hang', null, null, ['so_dong' => count($ds)]);
                    return [count($ds), 'mặt hàng', '/mat-hang'];
                case 'ton_dau_ky':
                    $mo = new PhieuKhoMo();
                    $id = $mo->tao(['so' => DaySo::tiep_theo('phieu_nhap_kho'), 'loai' => 'nhap', 'ngay' => $tham_so['ngay'], 'chi_nhanh_id' => $tham_so['chi_nhanh_id'],
                        'kho_id' => $tham_so['kho_id'], 'ly_do' => 'Tồn đầu kỳ (nhập từ Excel)', 'da_ghi_so' => 0]);
                    $mo->dat_dong($id, array_map(static fn(array $b): array => ['mat_hang_id' => $b['mat_hang_id'], 'so_luong' => $b['so_luong']], $ds));
                    NhatKy::ghi('nhap_excel', 'phieu_kho', $id, null, ['so_dong' => count($ds)]);
                    return [count($ds), 'mặt hàng vào một phiếu nhập kho nháp', '/phieu-kho/' . $id];
                case 'cong_no_dau_ky':
                    $mo = new DieuChinhCongNoMo();
                    foreach ($ds as $b) {
                        $id = $mo->tao(['so' => DaySo::tiep_theo('dieu_chinh_cong_no'), 'ngay' => $tham_so['ngay'], 'chi_nhanh_id' => $tham_so['chi_nhanh_id'], 'doi_tac_id' => $b['doi_tac_id'],
                            'nhom_cong_no' => $tham_so['nhom'], 'kieu' => 'tang', 'so_tien' => $b['so_tien'], 'ly_do' => 'Số dư đầu kỳ' . ($b['ghi_chu'] !== '' ? ': ' . $b['ghi_chu'] : ''), 'da_ghi_so' => 0]);
                    }
                    NhatKy::ghi('nhap_excel', 'dieu_chinh_cong_no', null, null, ['so_dong' => count($ds)]);
                    return [count($ds), 'phiếu điều chỉnh công nợ nháp', '/dieu-chinh-cong-no'];
            }
            throw new InvalidArgumentException('Loại không hợp lệ.');
        });
    }
}

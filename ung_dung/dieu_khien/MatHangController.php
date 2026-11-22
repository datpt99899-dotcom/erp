<?php
declare(strict_types=1);

final class MatHangController extends Controller
{
    private function dm(string $khoa_dm, array $loc = ['dang_hoat_dong' => 1]): array
    {
        $cfg = (static fn(): array => require GOC . '/ung_dung/cau_hinh/danh_muc_chung.php')();
        return (new DanhMucMo($cfg[$khoa_dm]))->danh_sach($loc, 'ten ASC');
    }

    public function ds(array $t): void
    {
        $mo = new MatHangMo();
        $f = ['q' => $this->nhap('q'), 'nhom' => $this->nhap_so('nhom'), 'loai' => $this->nhap('loai'), 'tt' => $this->nhap('tt')];
        $pt = new PhanTrang($mo->dem_tim_kiem($f));
        $this->hien('mat_hang/ds', ['tieu_de' => 'Mặt hàng', 'dong' => $mo->tim_kiem($f, $pt->kich_thuoc, $pt->lech), 'pt' => $pt, 'f' => $f, 'nhom' => $this->dm('nhom_mat_hang', [])]);
    }

    public function tao_moi(array $t): void
    {
        $mo = new MatHangMo();
        $v = ['loai' => 'hang_hoa', 'dang_hoat_dong' => 1, 'gia_ban' => 0, 'gia_mua' => 0, 'ton_toi_thieu' => 0];
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            [$du, $loi] = $this->doc(null);
            if (!$loi) {
                $id = CoSoDuLieu::giao_dich(function () use ($mo, $du): int {
                    if ($du['ma'] === '') {
                        for ($i = 0; $i < 50; $i++) {
                            $ma = DaySo::tiep_theo('mat_hang');
                            if (!$mo->da_ton_tai('ma', $ma)) {
                                $du['ma'] = $ma;
                                break;
                            }
                        }
                    }
                    return $mo->tao($du);
                });
                NhatKy::ghi('tao', 'mat_hang', $id, null, ['ma' => $du['ma'], 'ten' => $du['ten']]);
                Flash::thanh_cong('Đã thêm mặt hàng "' . $du['ten'] . '".');
                $this->chuyen_huong('/mat-hang');
            }
        }
        $this->bieu_mau('Thêm mặt hàng', $v, $loi, null);
    }

    public function sua(array $t): void
    {
        $mo = new MatHangMo();
        $b = $mo->tim((int) $t['id']) ?? $this->khong_tim_thay();
        $v = $b;
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST + ['ma' => $b['ma']];
            [$du, $loi] = $this->doc($b);
            if (!$loi && $this->nhap_so('phien_ban') !== (int) $b['phien_ban']) {
                $loi[] = 'Mặt hàng vừa được người khác thay đổi. Hãy tải lại trang rồi sửa lại.';
            }
            if (!$loi) {
                $ok = CoSoDuLieu::giao_dich(function () use ($mo, $b, $du): bool {
                    $n = CoSoDuLieu::thuc_thi(
                        'UPDATE mat_hang SET phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND phien_ban = ? AND da_xoa = 0',
                        [(int) $b['id'], CongTyHienTai::bat_buoc(), (int) $b['phien_ban']]
                    );
                    if ($n !== 1) {
                        return false;
                    }
                    $mo->cap_nhat((int) $b['id'], $du);
                    return true;
                });
                if ($ok) {
                    NhatKy::ghi('sua', 'mat_hang', (int) $b['id'], ['ten' => $b['ten'], 'gia_ban' => $b['gia_ban']], ['ten' => $du['ten'], 'gia_ban' => $du['gia_ban']]);
                    Flash::thanh_cong('Đã lưu thay đổi.');
                    $this->chuyen_huong('/mat-hang');
                }
                $loi[] = 'Mặt hàng vừa được người khác thay đổi. Hãy tải lại trang rồi sửa lại.';
            }
        }
        $this->bieu_mau('Sửa mặt hàng: ' . $b['ten'], $v, $loi, $b);
    }

    /** @return array{0:array,1:string[]} */
    private function doc(?array $b): array
    {
        $mo = new MatHangMo();
        $loi = [];
        $ten = $this->nhap('ten');
        if ($ten === '' || mb_strlen($ten) > 255) {
            $loi[] = 'Hãy nhập tên (tối đa 255 ký tự).';
        }
        $ma = $b ? (string) $b['ma'] : $this->nhap('ma');
        if (!$b && $ma !== '') {
            if (!preg_match('/^[A-Za-z0-9._-]{1,30}$/', $ma)) {
                $loi[] = 'Mã chỉ gồm chữ không dấu, số, dấu chấm, gạch ngang, gạch dưới (tối đa 30 ký tự).';
            } elseif ($mo->da_ton_tai('ma', $ma)) {
                $loi[] = 'Mã này đã được dùng.';
            }
        }
        $vach = $this->nhap('ma_vach');
        if ($vach !== '') {
            if (mb_strlen($vach) > 50) {
                $loi[] = 'Mã vạch tối đa 50 ký tự.';
            } elseif ($mo->da_ton_tai('ma_vach', $vach, $b ? (int) $b['id'] : null)) {
                $loi[] = 'Mã vạch này đã gắn cho mặt hàng khác.';
            }
        }
        $loai = $this->nhap('loai') === 'dich_vu' ? 'dich_vu' : 'hang_hoa';
        $so = function (string $khoa, string $nhan, int $le) use (&$loi): float {
            $g = str_replace([',', ' '], '', $this->nhap($khoa, '0'));
            if ($g === '') {
                $g = '0';
            }
            if (!is_numeric($g) || (float) $g < 0 || (float) $g > 999999999999) {
                $loi[] = "$nhan phải là số không âm.";
                return 0.0;
            }
            return round((float) $g, $le);
        };
        $gia_ban = $so('gia_ban', 'Giá bán', 2);
        $gia_mua = $so('gia_mua', 'Giá mua', 2);
        $ton = $so('ton_toi_thieu', 'Tồn tối thiểu', 3);
        $fk = [];
        foreach ([['nhom_id', 'nhom_mat_hang', 'Nhóm'], ['don_vi_id', 'don_vi_tinh', 'Đơn vị tính'], ['thue_suat_id', 'thue_suat', 'Thuế suất']] as [$cot, $bang, $nhan]) {
            $id = $this->nhap_so($cot);
            if ($id > 0 && (int) CoSoDuLieu::lay_gia_tri("SELECT COUNT(*) FROM `$bang` WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0", [$id, CongTyHienTai::bat_buoc()]) === 0) {
                $loi[] = "Mục \"$nhan\" không hợp lệ.";
                $id = 0;
            }
            $fk[$cot] = $id > 0 ? $id : null;
        }
        if ($fk['don_vi_id'] === null) {
            $loi[] = 'Hãy chọn đơn vị tính.';
        }
        $du = ['ten' => $ten, 'loai' => $loai, 'gia_ban' => $gia_ban, 'gia_mua' => $gia_mua, 'ton_toi_thieu' => $loai === 'dich_vu' ? 0 : $ton,
               'ma_vach' => $vach !== '' ? $vach : null, 'mo_ta' => $this->nhap('mo_ta') ?: null, 'dang_hoat_dong' => isset($_POST['dang_hoat_dong']) ? 1 : 0] + $fk;
        if (!$b) {
            $du['ma'] = $ma;
        }
        return [$du, $loi];
    }

    private function bieu_mau(string $tieu_de, array $v, array $loi, ?array $b): void
    {
        $this->hien('mat_hang/bieu_mau', ['tieu_de' => $tieu_de, 'v' => $v, 'loi' => $loi, 'b' => $b,
            'dm' => ['nhom' => $this->dm('nhom_mat_hang'), 'don_vi' => $this->dm('don_vi_tinh'), 'thue' => $this->dm('thue_suat')]]);
    }

    public function xoa(array $t): void
    {
        $mo = new MatHangMo();
        $b = $mo->tim((int) $t['id']) ?? $this->khong_tim_thay();
        $dung = $mo->dang_dung((int) $b['id']);
        if ($dung) {
            $ds = [];
            foreach ($dung as $n => $s) {
                $ds[] = "$s $n";
            }
            $this->cu_xu_ly_loi(['Không thể xóa "' . $b['ten'] . '" vì đang được dùng ở: ' . implode(', ', $ds) . '. Hãy chuyển sang "Ngừng".'], '/mat-hang');
        }
        $mo->xoa((int) $b['id']);
        NhatKy::ghi('xoa', 'mat_hang', (int) $b['id'], ['ma' => $b['ma'], 'ten' => $b['ten']]);
        Flash::thanh_cong('Đã xóa "' . $b['ten'] . '".');
        $this->chuyen_huong('/mat-hang');
    }

    public function chuyen_ngung(array $t): void
    {
        $mo = new MatHangMo();
        $b = $mo->tim((int) $t['id']) ?? $this->khong_tim_thay();
        $dang = (int) $b['dang_hoat_dong'] === 1;
        $mo->cap_nhat((int) $b['id'], ['dang_hoat_dong' => $dang ? 0 : 1]);
        NhatKy::ghi($dang ? 'ngung' : 'kich_hoat', 'mat_hang', (int) $b['id']);
        Flash::thanh_cong($dang ? 'Đã chuyển sang ngừng.' : 'Đã kích hoạt lại.');
        $this->chuyen_huong('/mat-hang');
    }

    public function tim_goi_y(array $t): void
    {
        $this->json(['ket_qua' => array_map(static fn(array $m): array => [
            'id' => (int) $m['id'], 'ma' => $m['ma'], 'ten' => $m['ten'], 'don_vi_id' => (int) $m['don_vi_id'], 'ten_don_vi' => $m['ten_don_vi'],
            'gia_ban' => (float) $m['gia_ban'], 'gia_mua' => (float) $m['gia_mua'], 'ty_le_thue' => (float) $m['ty_le_thue'], 'thue_suat_id' => $m['thue_suat_id'] !== null ? (int) $m['thue_suat_id'] : null,
        ], (new MatHangMo())->goi_y($this->nhap('q')))]);
    }
}

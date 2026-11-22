<?php
declare(strict_types=1);

/** Phục vụ cả /khach-hang và /nha-cung-cap (tuyến truyền co_dinh['loai']). */
final class DoiTacController extends Controller
{
    private function loai(): string
    {
        $l = $this->co_dinh['loai'] ?? 'khach_hang';
        return in_array($l, ['nha_cung_cap', 'tat_ca'], true) ? $l : 'khach_hang';
    }

    private function goc(): string
    {
        return $this->loai() === 'nha_cung_cap' ? '/nha-cung-cap' : '/khach-hang';
    }

    private function ten_loai(): string
    {
        return $this->loai() === 'nha_cung_cap' ? 'nhà cung cấp' : 'khách hàng';
    }

    private function q(string $hanh_dong): string
    {
        return $this->loai() . '.' . $hanh_dong;
    }

    public function ds(array $t): void
    {
        $mo = new DoiTacMo();
        $f = [
            'loai' => $this->loai(), 'q' => $this->nhap('q'), 'nhom' => $this->nhap_so('nhom'), 'phan_khuc' => $this->nhap_so('phan_khuc'),
            'nguon' => $this->nhap_so('nguon'), 'phu_trach' => $this->nhap_so('phu_trach'), 'tt' => $this->nhap('tt'),
            'da_xoa' => $this->nhap('da_xoa') === '1' ? 1 : 0, 'tu' => $this->nhap('tu'), 'den' => $this->nhap('den'),
            'nhan' => isset($_GET['nhan']) && is_array($_GET['nhan']) ? $_GET['nhan'] : [],
        ];
        $pt = new PhanTrang($mo->dem_tim_kiem($f));
        $this->hien('doi_tac/ds', [
            'tieu_de' => ucfirst($this->ten_loai()), 'dong' => $mo->tim_kiem($f, $pt->kich_thuoc, $pt->lech), 'pt' => $pt, 'f' => $f,
            'goc' => $this->goc(), 'loai' => $this->loai(), 'ten_loai' => $this->ten_loai(), 'ds_loc' => $this->danh_muc_loc(),
        ]);
    }

    private function dm(string $khoa_dm, array $loc = ['dang_hoat_dong' => 1]): array
    {
        // Tệp cấu hình dùng biến cục bộ ($ten, $ma...), nên nạp trong hàm riêng để không ghi đè biến của ta.
        $cfg = (static fn(): array => require GOC . '/ung_dung/cau_hinh/danh_muc_chung.php')();
        return (new DanhMucMo($cfg[$khoa_dm]))->danh_sach($loc, 'ten ASC');
    }

    private function danh_muc_loc(): array
    {
        return [
            'nhom' => $this->dm('nhom_doi_tac', []), 'phan_khuc' => $this->dm('phan_khuc', []), 'nguon' => $this->dm('nguon_khach_hang', []),
            'nhan' => $this->dm('nhan_danh_dau', []), 'nguoi' => (new NguoiDungMo())->danh_sach(['dang_hoat_dong' => 1], 'ho_ten ASC'),
        ];
    }

    public function tao_moi(array $t): void
    {
        $mo = new DoiTacMo();
        $v = ['dang_hoat_dong' => 1, $mo::cot_co($this->loai()) => 1, 'lien_he' => [], 'han_thanh_toan_ngay' => 0, 'han_muc_cong_no' => 0,
              'nguoi_phu_trach_id' => (int) XacThuc::nguoi_dung()['id'], 'nhan' => []];
        $v['ma'] = '';
        $loi = [];
        $canh_bao = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            [$du, $lien_he, $loi] = $this->doc_va_kiem_tra(null);
            if (!$loi) {
                $canh_bao = $this->canh_bao_trung($mo, $du, null);
                if ($canh_bao && $this->nhap('xac_nhan_trung') !== '1') {
                    $this->bieu_mau('Thêm ' . $this->ten_loai(), $v, [], null, $canh_bao);
                    return;
                }
                $id = CoSoDuLieu::giao_dich(function () use ($mo, $du, $lien_he): int {
                    if ($du['ma'] === '') {
                        $du['ma'] = $mo->ma_ke_tiep($this->loai());
                    }
                    $id = $mo->tao($du);
                    $mo->dat_lien_he($id, $lien_he);
                    $mo->dat_nhan($id, array_map('intval', $this->nhap_mang('nhan')));
                    return $id;
                });
                NhatKy::ghi('tao', 'doi_tac', $id, null, ['ten' => $du['ten'], 'loai' => $this->loai()]);
                Flash::thanh_cong('Đã thêm ' . $this->ten_loai() . ' "' . $du['ten'] . '".');
                $this->chuyen_huong($this->goc());
            }
        }
        $this->bieu_mau('Thêm ' . $this->ten_loai(), $v, $loi, null, $canh_bao);
    }

    public function sua(array $t): void
    {
        $mo = new DoiTacMo();
        $b = $mo->tim_cho_man_hinh((int) $t['id'], $this->loai()) ?? $this->khong_tim_thay();
        $v = $b + ['lien_he' => $mo->lien_he_cua((int) $b['id']), 'nhan' => $mo->nhan_cua((int) $b['id'])];
        $loi = [];
        $canh_bao = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST + ['ma' => $b['ma']];
            [$du, $lien_he, $loi] = $this->doc_va_kiem_tra($b);
            if (!$loi && $this->nhap_so('phien_ban') !== (int) $b['phien_ban']) {
                $loi[] = 'Bản ghi vừa được người khác thay đổi. Hãy tải lại trang để xem dữ liệu mới nhất rồi sửa lại.';
            }
            if (!$loi) {
                $canh_bao = $this->canh_bao_trung($mo, $du, (int) $b['id']);
                if ($canh_bao && $this->nhap('xac_nhan_trung') !== '1') {
                    $this->bieu_mau('Sửa ' . $this->ten_loai() . ': ' . $b['ten'], $v, [], $b, $canh_bao);
                    return;
                }
                $ok = CoSoDuLieu::giao_dich(function () use ($mo, $b, $du, $lien_he): bool {
                    $n = CoSoDuLieu::thuc_thi(
                        'UPDATE doi_tac SET phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND phien_ban = ? AND da_xoa = 0',
                        [(int) $b['id'], CongTyHienTai::bat_buoc(), (int) $b['phien_ban']]
                    );
                    if ($n !== 1) {
                        return false;
                    }
                    $mo->cap_nhat((int) $b['id'], $du);
                    $mo->dat_lien_he((int) $b['id'], $lien_he);
                    $mo->dat_nhan((int) $b['id'], array_map('intval', $this->nhap_mang('nhan')));
                    return true;
                });
                if (!$ok) {
                    $loi[] = 'Bản ghi vừa được người khác thay đổi. Hãy tải lại trang rồi sửa lại.';
                } else {
                    NhatKy::ghi('sua', 'doi_tac', (int) $b['id'], ['ten' => $b['ten'], 'ma_so_thue' => $b['ma_so_thue']], ['ten' => $du['ten'], 'ma_so_thue' => $du['ma_so_thue']]);
                    Flash::thanh_cong('Đã lưu thay đổi.');
                    $this->chuyen_huong($this->goc());
                }
            }
        }
        $this->bieu_mau('Sửa ' . $this->ten_loai() . ': ' . $b['ten'], $v, $loi, $b, $canh_bao);
    }

    /** @return array{0:array,1:array,2:string[]} */
    private function doc_va_kiem_tra(?array $b): array
    {
        $loi = [];
        $mo = new DoiTacMo();
        $ten = $this->nhap('ten');
        if ($ten === '') {
            $loi[] = 'Hãy nhập tên.';
        } elseif (mb_strlen($ten) > 255) {
            $loi[] = 'Tên tối đa 255 ký tự.';
        }
        $ma = $b ? (string) $b['ma'] : $this->nhap('ma');
        if (!$b && $ma !== '') {
            if (!preg_match('/^[A-Za-z0-9._-]{1,30}$/', $ma)) {
                $loi[] = 'Mã chỉ gồm chữ không dấu, số, dấu chấm, gạch ngang, gạch dưới (tối đa 30 ký tự).';
            } elseif ($mo->ma_da_ton_tai($ma)) {
                $loi[] = 'Mã này đã được dùng.';
            }
        }
        $kh = isset($_POST['la_khach_hang']) ? 1 : 0;
        $ncc = isset($_POST['la_nha_cung_cap']) ? 1 : 0;
        $khac = isset($_POST['la_doi_tac_khac']) ? 1 : 0;
        if ($this->loai() === 'khach_hang') {
            $kh = 1;
        } else {
            $ncc = 1;
        }
        $mst = preg_replace('/[\s.-]/', '', $this->nhap('ma_so_thue'));
        if ($mst !== '' && !KiemTra::ma_so_thue($mst)) {
            $loi[] = 'Mã số thuế gồm 10 hoặc 13 chữ số.';
        }
        if ($this->nhap('email') !== '' && !KiemTra::email($this->nhap('email'))) {
            $loi[] = 'Email không đúng định dạng.';
        }
        if ($this->nhap('dien_thoai') !== '' && !KiemTra::dien_thoai($this->nhap('dien_thoai'))) {
            $loi[] = 'Số điện thoại không hợp lệ.';
        }
        $han = $this->nhap('han_thanh_toan_ngay');
        if ($han === '' || !ctype_digit($han) || (int) $han > 365) {
            $loi[] = 'Hạn thanh toán là số ngày từ 0 đến 365.';
        }
        $mc = str_replace([',', ' '], '', $this->nhap('han_muc_cong_no', '0'));
        if (!is_numeric($mc) || (float) $mc < 0 || (float) $mc > 999999999999) {
            $loi[] = 'Hạn mức công nợ phải là số không âm.';
            $mc = 0;
        }
        $web = $this->nhap('website');
        if (mb_strlen($web) > 255) {
            $loi[] = 'Website tối đa 255 ký tự.';
        }
        $fk = [];
        foreach ([['nhom_id', 'nhom_doi_tac', 'Nhóm'], ['phan_khuc_id', 'phan_khuc', 'Phân khúc'], ['nguon_id', 'nguon_khach_hang', 'Nguồn'], ['dieu_khoan_id', 'dieu_khoan_thanh_toan', 'Điều khoản thanh toán']] as [$cot, $bang, $nhan]) {
            $id = $this->nhap_so($cot);
            if ($id > 0 && !$this->thuoc_cong_ty($bang, $id)) {
                $loi[] = "Mục \"$nhan\" không hợp lệ.";
                $id = 0;
            }
            $fk[$cot] = $id > 0 ? $id : null;
        }
        $pt = $this->nhap_so('nguoi_phu_trach_id');
        if ($pt > 0 && !$this->thuoc_cong_ty('nguoi_dung', $pt, false)) {
            $loi[] = 'Người phụ trách không hợp lệ.';
            $pt = 0;
        }
        // Liên hệ
        $lien_he = [];
        $chinh = 0;
        $ds = $_POST['lh'] ?? [];
        foreach (is_array($ds) ? $ds : [] as $k => $d) {
            if (!is_array($d)) {
                continue;
            }
            $ht = trim((string) ($d['ho_ten'] ?? ''));
            $dt = trim((string) ($d['dien_thoai'] ?? ''));
            $em = trim((string) ($d['email'] ?? ''));
            $cv = trim((string) ($d['chuc_vu'] ?? ''));
            if ($ht === '' && $dt === '' && $em === '' && $cv === '') {
                continue;
            }
            if ($ht === '') {
                $loi[] = 'Mỗi người liên hệ cần có họ tên.';
                continue;
            }
            if ($em !== '' && !KiemTra::email($em)) {
                $loi[] = "Email của liên hệ \"$ht\" không đúng định dạng.";
            }
            if ($dt !== '' && !KiemTra::dien_thoai($dt)) {
                $loi[] = "Số điện thoại của liên hệ \"$ht\" không hợp lệ.";
            }
            $la_chinh = (string) $k === (string) ($_POST['lh_chinh'] ?? '') && $chinh === 0 ? 1 : 0;
            $chinh += $la_chinh;
            $lien_he[] = ['ho_ten' => mb_substr($ht, 0, 150), 'chuc_vu' => mb_substr($cv, 0, 100), 'dien_thoai' => mb_substr($dt, 0, 30), 'email' => mb_substr($em, 0, 150), 'la_chinh' => $la_chinh];
        }
        if ($lien_he && $chinh === 0) {
            $lien_he[0]['la_chinh'] = 1;
        }
        if (count($lien_he) > 50) {
            $loi[] = 'Tối đa 50 người liên hệ.';
        }
        $du = [
            'ten' => $ten, 'ten_day_du' => $this->nhap('ten_day_du') ?: null, 'la_khach_hang' => $kh, 'la_nha_cung_cap' => $ncc, 'la_doi_tac_khac' => $khac,
            'ma_so_thue' => $mst ?: null, 'nguoi_phu_trach_id' => $pt > 0 ? $pt : null, 'dia_chi' => $this->nhap('dia_chi') ?: null,
            'dien_thoai' => $this->nhap('dien_thoai') ?: null, 'email' => $this->nhap('email') ?: null, 'website' => $web ?: null,
            'han_thanh_toan_ngay' => (int) $han, 'han_muc_cong_no' => round((float) $mc, 2), 'ghi_chu' => $this->nhap('ghi_chu') ?: null,
            'dang_hoat_dong' => isset($_POST['dang_hoat_dong']) ? 1 : 0,
        ] + $fk;
        if (!$b) {
            $du['ma'] = $ma;
        }
        return [$du, $lien_he, $loi];
    }

    private function thuoc_cong_ty(string $bang, int $id, bool $co_xoa_mem = true): bool
    {
        return CoSoDuLieu::ten_hop_le($bang) && (int) CoSoDuLieu::lay_gia_tri(
            "SELECT COUNT(*) FROM `$bang` WHERE id = ? AND cong_ty_id = ?" . ($co_xoa_mem ? ' AND da_xoa = 0' : ' AND da_xoa = 0'),
            [$id, CongTyHienTai::bat_buoc()]
        ) > 0;
    }

    private function canh_bao_trung(DoiTacMo $mo, array $du, ?int $tru_id): array
    {
        $ds = $mo->tim_trung((string) $du['ten'], (string) ($du['ma_so_thue'] ?? ''), $tru_id);
        return array_map(static fn(array $d): string => $d['ten'] . ' (' . $d['ma'] . ($d['ma_so_thue'] ? ', MST ' . $d['ma_so_thue'] : '') . ')', $ds);
    }

    private function bieu_mau(string $tieu_de, array $v, array $loi, ?array $b, array $canh_bao): void
    {
        $this->hien('doi_tac/bieu_mau', [
            'tieu_de' => $tieu_de, 'v' => $v, 'loi' => $loi, 'b' => $b, 'canh_bao' => $canh_bao, 'goc' => $this->goc(), 'loai' => $this->loai(),
            'ten_loai' => $this->ten_loai(), 'dm' => [
                'nhom' => $this->dm('nhom_doi_tac'), 'phan_khuc' => $this->dm('phan_khuc'), 'nguon' => $this->dm('nguon_khach_hang'),
                'dieu_khoan' => $this->dm('dieu_khoan_thanh_toan'), 'nhan' => $this->dm('nhan_danh_dau'),
                'nguoi' => (new NguoiDungMo())->danh_sach(['dang_hoat_dong' => 1], 'ho_ten ASC'),
            ],
        ]);
    }

    public function xoa(array $t): void
    {
        $mo = new DoiTacMo();
        $b = $mo->tim_cho_man_hinh((int) $t['id'], $this->loai()) ?? $this->khong_tim_thay();
        $dung = $mo->dang_dung((int) $b['id']);
        if ($dung) {
            $ds = [];
            foreach ($dung as $n => $s) {
                $ds[] = "$s $n";
            }
            $this->cu_xu_ly_loi(['Không thể xóa "' . $b['ten'] . '" vì đang được dùng ở: ' . implode(', ', $ds) . '. Bạn có thể chuyển sang "Ngừng hoạt động".'], $this->goc());
        }
        $mo->xoa((int) $b['id']);
        NhatKy::ghi('xoa', 'doi_tac', (int) $b['id'], ['ten' => $b['ten'], 'ma' => $b['ma']]);
        Flash::thanh_cong('Đã xóa "' . $b['ten'] . '".');
        $this->chuyen_huong($this->goc());
    }

    public function chuyen_ngung(array $t): void
    {
        $mo = new DoiTacMo();
        $b = $mo->tim_cho_man_hinh((int) $t['id'], $this->loai()) ?? $this->khong_tim_thay();
        $dang = (int) $b['dang_hoat_dong'] === 1;
        $mo->cap_nhat((int) $b['id'], ['dang_hoat_dong' => $dang ? 0 : 1]);
        NhatKy::ghi($dang ? 'ngung' : 'kich_hoat', 'doi_tac', (int) $b['id']);
        Flash::thanh_cong($dang ? 'Đã chuyển sang ngừng hoạt động.' : 'Đã kích hoạt lại.');
        $this->chuyen_huong($this->goc());
    }

    /** Gợi ý theo gõ chữ cho ô chọn khách hàng / nhà cung cấp (JSON). */
    public function tim_goi_y(array $t): void
    {
        $mo = new DoiTacMo();
        $f = ['loai' => $this->loai(), 'q' => $this->nhap('q'), 'tt' => 'hoat_dong'];
        $kq = [];
        foreach ($mo->tim_kiem($f, 15, 0) as $d) {
            $kq[] = ['id' => (int) $d['id'], 'ma' => $d['ma'], 'ten' => $d['ten'], 'dieu_khoan_id' => $d['dieu_khoan_id'] !== null ? (int) $d['dieu_khoan_id'] : null,
                     'han_thanh_toan_ngay' => (int) $d['han_thanh_toan_ngay'], 'nguoi_phu_trach_id' => $d['nguoi_phu_trach_id'] !== null ? (int) $d['nguoi_phu_trach_id'] : null];
        }
        $this->json(['ket_qua' => $kq]);
    }
}

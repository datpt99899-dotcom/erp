<?php
declare(strict_types=1);

/**
 * Màn hình Danh mục chung: thêm, sửa, ngừng dùng, xóa, gộp, sắp xếp cho mọi danh mục khai báo trong cau_hinh/danh_muc_chung.php.
 * Dùng cho cả khu vực công ty (/danh-muc) và khu vực quản trị hệ thống (/he-thong/danh-muc).
 */
final class DanhMucChungController extends Controller
{
    private function la_he_thong(): bool
    {
        return ($this->co_dinh['pham_vi'] ?? 'cong_ty') === 'he_thong';
    }

    private function goc(): string
    {
        return $this->la_he_thong() ? '/he-thong/danh-muc' : '/danh-muc';
    }

    /** @return array<string,array> các danh mục thuộc khu vực hiện tại */
    private function tat_ca(): array
    {
        $kq = [];
        foreach ((require GOC . '/ung_dung/cau_hinh/danh_muc_chung.php') as $khoa => $dm) {
            if (($dm['pham_vi'] ?? 'cong_ty') === ($this->la_he_thong() ? 'he_thong' : 'cong_ty')) {
                // Danh mục có tính năng "mặc định" thì tự thêm ô chọn trên biểu mẫu.
                if (in_array('mac_dinh', $dm['tinh_nang'] ?? [], true) && !in_array('la_mac_dinh', array_column($dm['cot'], 'khoa'), true)) {
                    $dm['cot'][] = ['khoa' => 'la_mac_dinh', 'ten' => 'Đặt làm mặc định', 'kieu' => 'co', 'hien_danh_sach' => false,
                        'tro_giup' => 'Mục mặc định được chọn sẵn khi tạo chứng từ. Chỉ một mục được làm mặc định.'];
                }
                $kq[$khoa] = $dm;
            }
        }
        return $kq;
    }

    private function ma_quyen(string $khoa, array $dm, string $hd): string
    {
        return ($dm['quyen_phan_he'] ?? "danh_muc_chung.$khoa") . ".$hd";
    }

    private function nap(string $khoa, string $hd): array
    {
        $dm = $this->tat_ca()[$khoa] ?? null;
        if (!$dm) {
            $this->khong_tim_thay();
        }
        if (!$this->la_he_thong() && !XacThuc::co_quyen($this->ma_quyen($khoa, $dm, $hd))) {
            Loi::hien(403);
        }
        return $dm;
    }

    private function ten_cot(array $dm): string
    {
        return $dm['cot_ten'] ?? 'ten';
    }

    // ------------------------------------------------------------------ Trang chủ danh mục
    public function index(array $t): void
    {
        $nhom = [];
        foreach ($this->tat_ca() as $khoa => $dm) {
            if (!$this->la_he_thong() && !XacThuc::co_quyen($this->ma_quyen($khoa, $dm, 'xem'))) {
                continue;
            }
            $mo = new DanhMucMo($dm);
            $nhom[$dm['nhom']][] = ['khoa' => $khoa, 'ten' => $dm['ten'], 'so' => $mo->dem()];
        }
        $this->hien('danh_muc/index', ['tieu_de' => 'Danh mục chung', 'nhom' => $nhom, 'goc' => $this->goc(), 'he_thong' => $this->la_he_thong()]);
    }

    // ------------------------------------------------------------------ Danh sách
    public function ds(array $t): void
    {
        $dm = $this->nap($t['khoa'], 'xem');
        $mo = new DanhMucMo($dm);
        $q = mb_strtolower($this->nhap('q'));
        $tt = $this->nhap('tt', 'dang_dung');
        $sap = $mo->co_tinh_nang('thu_tu') ? 'thu_tu ASC, id ASC' : ($this->ten_cot($dm) === 'tieu_de' ? 'id DESC' : $this->ten_cot($dm) . ' ASC');
        $dong = $mo->danh_sach([], $sap);
        $tong_tat_ca = count($dong);
        if (in_array('cay', $dm['tinh_nang'] ?? [], true)) {
            $dong = $this->xep_cay($dong, $dm['cot_cha']);
        }
        $loc = [];
        foreach ($dong as $d) {
            if ($mo->co_tinh_nang('ngung')) {
                $hd = (int) $d['dang_hoat_dong'] === 1;
                if (($tt === 'dang_dung' && !$hd) || ($tt === 'ngung' && $hd)) {
                    continue;
                }
            }
            if ($q !== '' && !str_contains(mb_strtolower((string) ($d['ma'] ?? '') . ' ' . (string) ($d[$this->ten_cot($dm)] ?? '')), $q)) {
                continue;
            }
            $loc[] = $d;
        }
        $pt = new PhanTrang(count($loc));
        $trang = array_slice($loc, $pt->lech, $pt->kich_thuoc);
        $this->hien('danh_muc/ds', [
            'tieu_de' => $dm['ten'], 'khoa' => $t['khoa'], 'dm' => $dm, 'dong' => $trang, 'pt' => $pt, 'q' => $this->nhap('q'), 'tt' => $tt,
            'tong' => $tong_tat_ca, 'goc' => $this->goc(), 'nhan_ref' => $this->nhan_tham_chieu($dm, $trang),
            'dung' => $this->quyen_hd($t['khoa'], $dm), 'he_thong' => $this->la_he_thong(),
        ]);
    }

    private function quyen_hd(string $khoa, array $dm): array
    {
        $kq = [];
        foreach (['xem', 'tao', 'sua', 'xoa'] as $hd) {
            $kq[$hd] = $this->la_he_thong() || XacThuc::co_quyen($this->ma_quyen($khoa, $dm, $hd));
        }
        return $kq;
    }

    private function xep_cay(array $dong, string $cot_cha): array
    {
        $theo_cha = [];
        foreach ($dong as $d) {
            $theo_cha[(int) ($d[$cot_cha] ?? 0)][] = $d;
        }
        $kq = [];
        $di = static function (int $cha, int $sau) use (&$di, &$kq, $theo_cha): void {
            foreach ($theo_cha[$cha] ?? [] as $d) {
                $d['_sau'] = $sau;
                $kq[] = $d;
                $di((int) $d['id'], $sau + 1);
            }
        };
        $di(0, 0);
        // Bản ghi mồ côi (cha đã bị xóa) vẫn hiển thị ở gốc.
        $co = array_column($kq, 'id');
        foreach ($dong as $d) {
            if (!in_array($d['id'], $co, true)) {
                $d['_sau'] = 0;
                $kq[] = $d;
            }
        }
        return $kq;
    }

    /** @return array<string,array<int,string>> cột => [id => nhãn] cho các cột tham chiếu có trong danh sách */
    private function nhan_tham_chieu(array $dm, array $dong): array
    {
        $kq = [];
        foreach ($dm['cot'] as $c) {
            if (($c['kieu'] ?? '') !== 'tham_chieu') {
                continue;
            }
            $kq[$c['khoa']] = $this->lua_chon_tham_chieu($c, null);
        }
        return $kq;
    }

    /** @return array<int,string> */
    private function lua_chon_tham_chieu(array $c, ?int $loai_tru): array
    {
        $bang = $c['bang_tham_chieu'];
        $cot = $c['cot_hien_thi'] ?? 'ten';
        if (!CoSoDuLieu::ten_hop_le($bang) || !CoSoDuLieu::ten_hop_le($cot)) {
            return [];
        }
        $sql = "SELECT id, `$cot` AS nhan FROM `$bang` WHERE 1 = 1";
        $ts = [];
        if (CoSoDuLieu::co_cot($bang, 'da_xoa')) {
            $sql .= ' AND da_xoa = 0';
        }
        if (!$this->la_he_thong() && CoSoDuLieu::co_cot($bang, 'cong_ty_id')) {
            $sql .= ' AND cong_ty_id = ?';
            $ts[] = CongTyHienTai::bat_buoc();
        }
        if ($loai_tru) {
            $sql .= ' AND id <> ?';
            $ts[] = $loai_tru;
        }
        $kq = [];
        foreach (CoSoDuLieu::lay_tat_ca($sql . " ORDER BY `$cot`", $ts) as $d) {
            $kq[(int) $d['id']] = (string) $d['nhan'];
        }
        return $kq;
    }

    // ------------------------------------------------------------------ Thêm, sửa
    public function tao_moi(array $t): void
    {
        $dm = $this->nap($t['khoa'], 'tao');
        $mo = new DanhMucMo($dm);
        $v = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            [$du_lieu, $loi] = $this->doc_bieu_mau($dm, $mo, null);
            if (!$loi) {
                $loi = $this->kiem_tra_gioi_han_goi($dm, $mo);
            }
            if (!$loi) {
                $du_lieu = $this->bo_sung_mac_dinh($dm, $mo, $du_lieu);
                $id = $mo->tao($du_lieu);
                $this->dong_bo_co_duy_nhat($dm, $mo, $id, $du_lieu);
                NhatKy::ghi('tao', $dm['bang'], $id, null, $du_lieu);
                Flash::thanh_cong('Đã thêm "' . ($du_lieu[$this->ten_cot($dm)] ?? '') . '" vào ' . mb_strtolower($dm['ten']) . '.');
                $this->chuyen_huong($this->goc() . '/' . $t['khoa']);
            }
            $v = $_POST;
        } else {
            $v = $this->gia_tri_mac_dinh($dm);
        }
        $this->hien_bieu_mau($t['khoa'], $dm, $v, $loi ?? [], null);
    }

    public function sua(array $t): void
    {
        $dm = $this->nap($t['khoa'], 'sua');
        $mo = new DanhMucMo($dm);
        $hien_tai = $mo->tim((int) $t['id']) ?? $this->khong_tim_thay();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            [$du_lieu, $loi] = $this->doc_bieu_mau($dm, $mo, $hien_tai);
            if (!$loi) {
                $mo->cap_nhat((int) $t['id'], $du_lieu);
                $this->dong_bo_co_duy_nhat($dm, $mo, (int) $t['id'], $du_lieu);
                NhatKy::ghi('sua', $dm['bang'], (int) $t['id'], $this->an_mat_khau($hien_tai), $du_lieu);
                Flash::thanh_cong('Đã lưu thay đổi.');
                $this->chuyen_huong($this->goc() . '/' . $t['khoa']);
            }
            $v = $_POST;
        } else {
            $v = $hien_tai;
        }
        $this->hien_bieu_mau($t['khoa'], $dm, $v, $loi ?? [], $hien_tai);
    }

    private function an_mat_khau(array $d): array
    {
        foreach ($d as $k => $_) {
            if (str_contains((string) $k, 'mat_khau')) {
                $d[$k] = '***';
            }
        }
        return $d;
    }

    private function gia_tri_mac_dinh(array $dm): array
    {
        $v = [];
        foreach ($dm['cot'] as $c) {
            if (($c['kieu'] ?? '') === 'co') {
                $v[$c['khoa']] = ($c['khoa'] === 'chiu_thue') ? 1 : 0;
            }
        }
        return $v;
    }

    private function hien_bieu_mau(string $khoa, array $dm, array $v, array $loi, ?array $hien_tai): void
    {
        $lua_chon = [];
        foreach ($dm['cot'] as $c) {
            if (($c['kieu'] ?? '') === 'tham_chieu') {
                $lua_chon[$c['khoa']] = $this->lua_chon_tham_chieu($c, $hien_tai ? (int) $hien_tai['id'] : null);
            }
        }
        $this->hien('danh_muc/bieu_mau', [
            'tieu_de' => ($hien_tai ? 'Sửa: ' : 'Thêm: ') . $dm['ten'], 'khoa' => $khoa, 'dm' => $dm, 'v' => $v, 'loi' => $loi,
            'hien_tai' => $hien_tai, 'lua_chon' => $lua_chon, 'goc' => $this->goc(),
        ]);
    }

    /** @return array{0:array<string,mixed>,1:array<int,string>} */
    private function doc_bieu_mau(array $dm, DanhMucMo $mo, ?array $hien_tai): array
    {
        $du_lieu = [];
        $loi = [];
        foreach ($dm['cot'] as $c) {
            if (!empty($c['chi_khi_tao']) && $hien_tai) {
                continue;
            }
            $khoa = $c['khoa'];
            $cot_that = $c['cot_that'] ?? $khoa;
            $thuc = $_POST[$khoa] ?? '';
            $thuc = is_string($thuc) ? trim($thuc) : '';
            $nhan = $c['ten'];
            $kieu = $c['kieu'];

            if ($kieu === 'co') {
                $du_lieu[$cot_that] = isset($_POST[$khoa]) && $_POST[$khoa] !== '0' ? 1 : 0;
                continue;
            }
            if ($kieu === 'mat_khau') {
                if ($thuc === '') {
                    if (!$hien_tai) {
                        $loi[] = "Hãy nhập $nhan.";
                    }
                    continue;
                }
                if ($e = KiemTra::mat_khau($thuc)) {
                    $loi[] = $e;
                    continue;
                }
                $du_lieu[$cot_that] = password_hash($thuc, PASSWORD_DEFAULT);
                continue;
            }
            if ($thuc === '') {
                if (!empty($c['bat_buoc']) && !($khoa === 'ma' && !$hien_tai && !$this->la_he_thong())) {
                    $loi[] = "Hãy nhập $nhan.";
                    continue;
                }
                $du_lieu[$cot_that] = null;
                continue;
            }
            switch ($kieu) {
                case 'van_ban':
                case 'van_ban_dai':
                    if (mb_strlen($thuc) > ($c['do_dai'] ?? 255)) {
                        $loi[] = "$nhan tối đa " . ($c['do_dai'] ?? 255) . ' ký tự.';
                        continue 2;
                    }
                    $du_lieu[$cot_that] = $thuc;
                    break;
                case 'email':
                    if (!KiemTra::email($thuc)) {
                        $loi[] = "$nhan không đúng định dạng.";
                        continue 2;
                    }
                    $du_lieu[$cot_that] = $thuc;
                    break;
                case 'so_nguyen':
                case 'so_thuc':
                    $so = str_replace(',', '.', $thuc);
                    if (!is_numeric($so) || ($kieu === 'so_nguyen' && (string) (int) $so !== ltrim($so, '+'))) {
                        $loi[] = "$nhan phải là số" . ($kieu === 'so_nguyen' ? ' nguyên.' : '.');
                        continue 2;
                    }
                    $so = $kieu === 'so_nguyen' ? (int) $so : (float) $so;
                    if ((isset($c['nho_nhat']) && $so < $c['nho_nhat']) || (isset($c['lon_nhat']) && $so > $c['lon_nhat'])) {
                        $loi[] = "$nhan phải nằm trong khoảng " . ($c['nho_nhat'] ?? '...') . ' đến ' . ($c['lon_nhat'] ?? '...') . '.';
                        continue 2;
                    }
                    $du_lieu[$cot_that] = $so;
                    break;
                case 'ngay':
                    if (!KiemTra::ngay($thuc)) {
                        $loi[] = "$nhan không phải ngày hợp lệ.";
                        continue 2;
                    }
                    $du_lieu[$cot_that] = $thuc;
                    break;
                case 'mau':
                    if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $thuc)) {
                        $loi[] = "$nhan phải có dạng #RRGGBB.";
                        continue 2;
                    }
                    $du_lieu[$cot_that] = strtoupper($thuc);
                    break;
                case 'chon':
                    if (!isset($c['lua_chon'][$thuc])) {
                        $loi[] = "$nhan không hợp lệ.";
                        continue 2;
                    }
                    $du_lieu[$cot_that] = $thuc;
                    break;
                case 'tham_chieu':
                    $id = (int) $thuc;
                    if (!isset($this->lua_chon_tham_chieu($c, null)[$id])) {
                        $loi[] = "$nhan không hợp lệ.";
                        continue 2;
                    }
                    if ($hien_tai && !empty($dm['cot_cha']) && $dm['cot_cha'] === $khoa && $id === (int) $hien_tai['id']) {
                        $loi[] = "$nhan không được là chính nó.";
                        continue 2;
                    }
                    if (!empty($dm['cot_cha']) && $dm['cot_cha'] === $khoa && $hien_tai && $this->la_con_chau($mo, $id, (int) $hien_tai['id'], $khoa)) {
                        $loi[] = 'Không thể chọn nhóm con của chính nó làm nhóm cha.';
                        continue 2;
                    }
                    $du_lieu[$cot_that] = $id;
                    break;
            }
        }

        // Mã tự sinh khi để trống (danh mục công ty)
        if (array_key_exists('ma', $du_lieu) && ($du_lieu['ma'] === null || $du_lieu['ma'] === '') && !$hien_tai && !$this->la_he_thong()) {
            $goc = substr(bo_dau((string) ($du_lieu[$this->ten_cot($dm)] ?? '')), 0, 30) ?: 'ma';
            $ma = $goc;
            for ($i = 2; $mo->ma_da_ton_tai($ma) && $i < 500; $i++) {
                $ma = $goc . '_' . $i;
            }
            $du_lieu['ma'] = $ma;
        } elseif (!empty($du_lieu['ma'])) {
            if (!preg_match('/^[\p{L}\p{N}_.\-\/ ]{1,40}$/u', (string) $du_lieu['ma'])) {
                $loi[] = 'Mã chỉ gồm chữ, số và các ký tự _ . - /';
            } elseif ($mo->ma_da_ton_tai((string) $du_lieu['ma'], $hien_tai ? (int) $hien_tai['id'] : null)) {
                $loi[] = 'Mã "' . $du_lieu['ma'] . '" đã tồn tại.';
            }
        }
        // Cột giải phóng khác (ví dụ tên đăng nhập quản trị hệ thống) cũng phải không trùng.
        foreach ($dm['cot_giai_phong'] ?? [] as $cot) {
            if ($cot !== 'ma' && !empty($du_lieu[$cot])) {
                [$dk, $ts] = $this->dk_goc($mo);
                $sql = "SELECT COUNT(*) FROM `{$dm['bang']}` WHERE $dk AND `$cot` = ?";
                $ts[] = $du_lieu[$cot];
                if ($hien_tai) {
                    $sql .= ' AND id <> ?';
                    $ts[] = $hien_tai['id'];
                }
                if ((int) CoSoDuLieu::lay_gia_tri($sql, $ts) > 0) {
                    $loi[] = 'Giá trị "' . $du_lieu[$cot] . '" đã được dùng.';
                }
            }
        }
        // Khoảng ngày
        if (isset($du_lieu['tu_ngay'], $du_lieu['den_ngay']) && $du_lieu['tu_ngay'] > $du_lieu['den_ngay']) {
            $loi[] = '"Đến ngày" phải sau hoặc bằng "Từ ngày".';
        }
        return [$du_lieu, $loi];
    }

    private function dk_goc(DanhMucMo $mo): array
    {
        return $mo->dk_goc();
    }

    private function la_con_chau(DanhMucMo $mo, int $ung_vien, int $goc_id, string $cot_cha): bool
    {
        $da = [];
        $id = $ung_vien;
        while ($id && !isset($da[$id])) {
            if ($id === $goc_id) {
                return true;
            }
            $da[$id] = true;
            $b = $mo->tim($id);
            $id = (int) ($b[$cot_cha] ?? 0);
        }
        return false;
    }

    private function bo_sung_mac_dinh(array $dm, DanhMucMo $mo, array $du_lieu): array
    {
        if ($mo->co_tinh_nang('thu_tu')) {
            $du_lieu['thu_tu'] = $mo->so_thu_tu_ke_tiep();
        }
        return $du_lieu;
    }

    /** Chi nhánh chính và bản ghi mặc định: chỉ một bản ghi được đặt. */
    private function dong_bo_co_duy_nhat(array $dm, DanhMucMo $mo, int $id, array $du_lieu): void
    {
        foreach (['la_chinh', 'la_mac_dinh'] as $cot) {
            if (!empty($du_lieu[$cot]) && CoSoDuLieu::co_cot($dm['bang'], $cot)) {
                [$dk, $ts] = $this->dk_goc($mo);
                CoSoDuLieu::thuc_thi("UPDATE `{$dm['bang']}` SET `$cot` = 0 WHERE $dk AND id <> ?", array_merge($ts, [$id]));
            }
        }
    }

    private function kiem_tra_gioi_han_goi(array $dm, DanhMucMo $mo): array
    {
        if (empty($dm['gioi_han_goi']) || $this->la_he_thong()) {
            return [];
        }
        [$cot_goi, $nhan] = $dm['gioi_han_goi'];
        $toi_da = CoSoDuLieu::lay_gia_tri(
            "SELECT g.`$cot_goi` FROM cong_ty c LEFT JOIN goi_dich_vu g ON g.id = c.goi_id WHERE c.id = ?",
            [CongTyHienTai::bat_buoc()]
        );
        if ($toi_da !== null && $mo->dem() >= (int) $toi_da) {
            return ["Gói dịch vụ hiện tại chỉ cho tối đa $toi_da $nhan. Hãy liên hệ nhà cung cấp để nâng cấp gói."];
        }
        return [];
    }

    // ------------------------------------------------------------------ Xóa, ngừng, gộp, thứ tự
    public function xoa(array $t): void
    {
        $dm = $this->nap($t['khoa'], 'xoa');
        $mo = new DanhMucMo($dm);
        $b = $mo->tim((int) $t['id']) ?? $this->khong_tim_thay();
        $quay_lai = $this->goc() . '/' . $t['khoa'];
        $ten = (string) ($b[$this->ten_cot($dm)] ?? '');
        if (!empty($b['la_he_thong'])) {
            $this->cu_xu_ly_loi(["\"$ten\" là mục của hệ thống, không thể xóa."], $quay_lai);
        }
        if (!empty($b['la_chinh'])) {
            $this->cu_xu_ly_loi(['Không thể xóa chi nhánh chính. Hãy đặt chi nhánh khác làm chính trước.'], $quay_lai);
        }
        if ($this->la_he_thong() && $dm['bang'] === 'quan_tri_vien_he_thong') {
            $con_lai = (int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM quan_tri_vien_he_thong WHERE da_xoa = 0 AND dang_hoat_dong = 1 AND id <> ?', [$b['id']]);
            if ((int) ($_SESSION['qt_id'] ?? 0) === (int) $b['id'] || $con_lai === 0) {
                $this->cu_xu_ly_loi(['Không thể xóa tài khoản đang đăng nhập hoặc quản trị viên cuối cùng.'], $quay_lai);
            }
        }
        if (!empty($dm['cot_cha']) && $mo->dem([$dm['cot_cha'] => (int) $b['id']]) > 0) {
            $this->cu_xu_ly_loi(["\"$ten\" còn nhóm con. Hãy chuyển hoặc xóa các nhóm con trước."], $quay_lai);
        }
        $dung = $mo->dang_dung((int) $b['id']);
        if ($dung) {
            $chi_tiet = implode(', ', array_map(static fn(string $k, int $n): string => "$n $k", array_keys($dung), $dung));
            $cach = $mo->co_tinh_nang('ngung') ? ' Bạn có thể chọn "Ngừng dùng" hoặc "Gộp vào mục khác".' : '';
            $this->cu_xu_ly_loi(["\"$ten\" đang được dùng ($chi_tiet), không thể xóa.$cach"], $quay_lai);
        }
        foreach ($dm['xoa_lien_ket'] ?? [] as [$bang, $cot]) {
            if (CoSoDuLieu::ten_hop_le($bang) && CoSoDuLieu::ten_hop_le($cot) && CoSoDuLieu::co_bang($bang)) {
                CoSoDuLieu::thuc_thi("DELETE FROM `$bang` WHERE `$cot` = ?", [$b['id']]);
            }
        }
        $mo->xoa((int) $b['id']);
        NhatKy::ghi('xoa', $dm['bang'], (int) $b['id'], $this->an_mat_khau($b));
        Flash::thanh_cong("Đã xóa \"$ten\".");
        $this->chuyen_huong($quay_lai);
    }

    public function chuyen_ngung(array $t): void
    {
        $dm = $this->nap($t['khoa'], 'sua');
        $mo = new DanhMucMo($dm);
        $b = $mo->tim((int) $t['id']) ?? $this->khong_tim_thay();
        $quay_lai = $this->goc() . '/' . $t['khoa'];
        if (!$mo->co_tinh_nang('ngung')) {
            $this->khong_tim_thay();
        }
        $dang = (int) $b['dang_hoat_dong'] === 1;
        if ($dang && (!empty($b['la_chinh']) || !empty($b['la_mac_dinh']))) {
            $this->cu_xu_ly_loi(['Không thể ngừng dùng mục chính hoặc mục mặc định. Hãy chọn mục khác làm mặc định trước.'], $quay_lai);
        }
        if ($dang && $dm['bang'] === 'quan_tri_vien_he_thong' && (int) ($_SESSION['qt_id'] ?? 0) === (int) $b['id']) {
            $this->cu_xu_ly_loi(['Bạn không thể khóa tài khoản đang đăng nhập.'], $quay_lai);
        }
        $mo->cap_nhat((int) $b['id'], ['dang_hoat_dong' => $dang ? 0 : 1]);
        NhatKy::ghi($dang ? 'ngung_dung' : 'dung_lai', $dm['bang'], (int) $b['id']);
        Flash::thanh_cong($dang ? 'Đã ngừng dùng.' : 'Đã dùng lại.');
        $this->chuyen_huong($quay_lai);
    }

    public function gop(array $t): void
    {
        $dm = $this->nap($t['khoa'], 'xoa');
        $mo = new DanhMucMo($dm);
        $b = $mo->tim((int) $t['id']) ?? $this->khong_tim_thay();
        $quay_lai = $this->goc() . '/' . $t['khoa'];
        $dich = $mo->tim($this->nhap_so('dich_id')) ?? null;
        if (!$dich || (int) $dich['id'] === (int) $b['id']) {
            $this->cu_xu_ly_loi(['Hãy chọn mục đích khác với mục cần gộp.'], $quay_lai);
        }
        if (!empty($b['la_he_thong']) || !empty($b['la_chinh']) || empty($dm['dang_dung'])) {
            $this->cu_xu_ly_loi(['Mục này không thể gộp.'], $quay_lai);
        }
        $mo->gop((int) $b['id'], (int) $dich['id']);
        NhatKy::ghi('gop', $dm['bang'], (int) $b['id'], null, ['vao' => $dich['id']]);
        Flash::thanh_cong('Đã gộp "' . ($b[$this->ten_cot($dm)] ?? '') . '" vào "' . ($dich[$this->ten_cot($dm)] ?? '') . '".');
        $this->chuyen_huong($quay_lai);
    }

    public function thu_tu(array $t): void
    {
        $dm = $this->nap($t['khoa'], 'sua');
        $mo = new DanhMucMo($dm);
        $mo->tim((int) $t['id']) ?? $this->khong_tim_thay();
        if ($mo->co_tinh_nang('thu_tu')) {
            $mo->doi_thu_tu((int) $t['id'], $this->nhap('huong') === 'len' ? -1 : 1);
        }
        $this->chuyen_huong($this->goc() . '/' . $t['khoa']);
    }
}

<?php
declare(strict_types=1);

/** Khu vực quản trị hệ thống: quản lý các công ty thuê, gói dịch vụ, cài đặt chung. */
final class HeThongController extends Controller
{
    private const TRANG_THAI = [
        'cho_duyet' => ['Chờ duyệt', 'vang'], 'hoat_dong' => ['Đang hoạt động', 'xanh'], 'tam_khoa' => ['Tạm khóa', 'do'], 'ngung' => ['Ngừng', 'xam'],
    ];

    public function tong_quan(array $t): void
    {
        $dem = [];
        foreach (CoSoDuLieu::lay_tat_ca('SELECT trang_thai, COUNT(*) n FROM cong_ty WHERE da_xoa = 0 GROUP BY trang_thai') as $d) {
            $dem[$d['trang_thai']] = (int) $d['n'];
        }
        $this->hien('he_thong/tong_quan', [
            'tieu_de' => 'Tổng quan hệ thống', 'dem' => $dem, 'trang_thai' => self::TRANG_THAI,
            'cho_duyet' => CoSoDuLieu::lay_tat_ca("SELECT * FROM cong_ty WHERE trang_thai = 'cho_duyet' AND da_xoa = 0 ORDER BY id DESC LIMIT 10"),
            'sap_het_han' => CoSoDuLieu::lay_tat_ca(
                "SELECT * FROM cong_ty WHERE trang_thai = 'hoat_dong' AND da_xoa = 0 AND ngay_het_han IS NOT NULL AND ngay_het_han <= DATE_ADD(CURDATE(), INTERVAL 30 DAY) ORDER BY ngay_het_han LIMIT 10"
            ),
            'so_nguoi_dung' => (int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM nguoi_dung WHERE da_xoa = 0'),
        ]);
    }

    public function cong_ty_ds(array $t): void
    {
        $q = $this->nhap('q');
        $tt = $this->nhap('tt');
        $dk = 'c.da_xoa = 0';
        $ts = [];
        if ($q !== '') {
            $dk .= ' AND (c.ten LIKE ? OR c.ma_cong_ty LIKE ? OR c.ma_so_thue LIKE ?)';
            $m = '%' . addcslashes($q, '%_\\') . '%';
            array_push($ts, $m, $m, $m);
        }
        if (isset(self::TRANG_THAI[$tt])) {
            $dk .= ' AND c.trang_thai = ?';
            $ts[] = $tt;
        }
        $pt = new PhanTrang((int) CoSoDuLieu::lay_gia_tri("SELECT COUNT(*) FROM cong_ty c WHERE $dk", $ts));
        $dong = CoSoDuLieu::lay_tat_ca(
            "SELECT c.*, g.ten AS ten_goi, (SELECT COUNT(*) FROM nguoi_dung n WHERE n.cong_ty_id = c.id AND n.da_xoa = 0) AS so_nguoi
               FROM cong_ty c LEFT JOIN goi_dich_vu g ON g.id = c.goi_id WHERE $dk ORDER BY c.id DESC LIMIT {$pt->kich_thuoc} OFFSET {$pt->lech}",
            $ts
        );
        $this->hien('he_thong/cong_ty_ds', ['tieu_de' => 'Công ty', 'dong' => $dong, 'pt' => $pt, 'q' => $q, 'tt' => $tt, 'trang_thai' => self::TRANG_THAI]);
    }

    private function goi(): array
    {
        return CoSoDuLieu::lay_tat_ca('SELECT * FROM goi_dich_vu WHERE da_xoa = 0 AND dang_hoat_dong = 1 ORDER BY thu_tu, id');
    }

    public function cong_ty_tao(array $t): void
    {
        $v = ['trang_thai' => 'hoat_dong'];
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            $ma = strtolower($this->nhap('ma_cong_ty'));
            $mk = (string) ($_POST['mat_khau'] ?? '');
            $loi = $this->kiem_tra_cong_ty(null);
            if (!KiemTra::ma_cong_ty($ma)) {
                $loi[] = 'Mã công ty gồm 3 đến 20 ký tự: chữ thường không dấu, số và dấu gạch dưới.';
            } elseif (CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM cong_ty WHERE ma_cong_ty = ?', [$ma])) {
                $loi[] = 'Mã công ty này đã được dùng.';
            }
            if (!KiemTra::ten_dang_nhap($this->nhap('ten_dang_nhap'))) {
                $loi[] = 'Tên đăng nhập quản trị không hợp lệ.';
            }
            if ($this->nhap('ho_ten') === '') {
                $loi[] = 'Hãy nhập họ tên quản trị công ty.';
            }
            $tu_sinh = false;
            if ($mk === '') {
                $mk = mat_khau_ngau_nhien();
                $tu_sinh = true;
            } elseif ($e = KiemTra::mat_khau($mk)) {
                $loi[] = $e;
            }
            if (!$loi) {
                $id = CongTyService::tao([
                    'ma_cong_ty' => $ma, 'ten' => $this->nhap('ten'), 'ma_so_thue' => $this->nhap('ma_so_thue') ?: null,
                    'dia_chi' => $this->nhap('dia_chi') ?: null, 'dien_thoai' => $this->nhap('dien_thoai') ?: null, 'email' => $this->nhap('email') ?: null,
                    'goi_id' => $this->nhap_so('goi_id') ?: null, 'ngay_het_han' => $this->nhap('ngay_het_han') ?: null,
                    'trang_thai' => $this->nhap('trang_thai'),
                ], ['ten_dang_nhap' => $this->nhap('ten_dang_nhap'), 'mat_khau' => $mk, 'ho_ten' => $this->nhap('ho_ten'), 'email' => $this->nhap('email') ?: null]);
                NhatKy::ghi('tao_cong_ty', 'cong_ty', $id, null, ['ma_cong_ty' => $ma], null, null, (int) $_SESSION['qt_id']);
                Flash::thanh_cong("Đã tạo công ty \"{$this->nhap('ten')}\". Đăng nhập với mã công ty \"$ma\", tài khoản \"{$this->nhap('ten_dang_nhap')}\""
                    . ($tu_sinh ? ", mật khẩu tạm: $mk (chỉ hiện một lần)." : '.'));
                $this->chuyen_huong('/he-thong/cong-ty');
            }
        }
        $this->hien('he_thong/cong_ty_bieu_mau', ['tieu_de' => 'Thêm công ty', 'v' => $v, 'loi' => $loi, 'b' => null, 'goi' => $this->goi(), 'trang_thai' => self::TRANG_THAI]);
    }

    public function cong_ty_sua(array $t): void
    {
        $b = $this->cong_ty((int) $t['id']);
        $loi = [];
        $v = $b;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST + $b;
            $loi = $this->kiem_tra_cong_ty($b);
            if (!$loi) {
                CoSoDuLieu::thuc_thi(
                    'UPDATE cong_ty SET ten = ?, ma_so_thue = ?, dia_chi = ?, dien_thoai = ?, email = ?, goi_id = ?, ngay_het_han = ?, ghi_chu = ? WHERE id = ?',
                    [$this->nhap('ten'), $this->nhap('ma_so_thue') ?: null, $this->nhap('dia_chi') ?: null, $this->nhap('dien_thoai') ?: null,
                        $this->nhap('email') ?: null, $this->nhap_so('goi_id') ?: null, $this->nhap('ngay_het_han') ?: null, $this->nhap('ghi_chu') ?: null, $b['id']]
                );
                NhatKy::ghi('sua_cong_ty', 'cong_ty', (int) $b['id'], null, ['ten' => $this->nhap('ten')], null, null, (int) $_SESSION['qt_id']);
                Flash::thanh_cong('Đã lưu thông tin công ty.');
                $this->chuyen_huong('/he-thong/cong-ty');
            }
        }
        $this->hien('he_thong/cong_ty_bieu_mau', [
            'tieu_de' => 'Sửa công ty: ' . $b['ma_cong_ty'], 'v' => $v, 'loi' => $loi, 'b' => $b, 'goi' => $this->goi(), 'trang_thai' => self::TRANG_THAI,
            'nguoi_dung' => CoSoDuLieu::lay_tat_ca(
                'SELECT nd.id, nd.ten_dang_nhap, nd.ho_ten, nd.dang_hoat_dong, nd.la_nguoi_tao_cong_ty, vt.ten AS ten_vai_tro FROM nguoi_dung nd JOIN vai_tro vt ON vt.id = nd.vai_tro_id
                  WHERE nd.cong_ty_id = ? AND nd.da_xoa = 0 ORDER BY nd.la_nguoi_tao_cong_ty DESC, nd.ho_ten LIMIT 50',
                [$b['id']]
            ),
        ]);
    }

    private function cong_ty(int $id): array
    {
        return CoSoDuLieu::lay_mot('SELECT * FROM cong_ty WHERE id = ? AND da_xoa = 0', [$id]) ?? $this->khong_tim_thay();
    }

    private function kiem_tra_cong_ty(?array $b): array
    {
        $loi = [];
        if ($this->nhap('ten') === '') {
            $loi[] = 'Hãy nhập tên công ty.';
        }
        if ($this->nhap('ma_so_thue') !== '' && !KiemTra::ma_so_thue($this->nhap('ma_so_thue'))) {
            $loi[] = 'Mã số thuế gồm 10 chữ số (hoặc 13 chữ số có dấu gạch).';
        }
        if ($this->nhap('email') !== '' && !KiemTra::email($this->nhap('email'))) {
            $loi[] = 'Email không đúng định dạng.';
        }
        if ($this->nhap('ngay_het_han') !== '' && !KiemTra::ngay($this->nhap('ngay_het_han'))) {
            $loi[] = 'Ngày hết hạn không hợp lệ.';
        }
        if ($b === null && !isset(self::TRANG_THAI[$this->nhap('trang_thai')])) {
            $loi[] = 'Hãy chọn trạng thái.';
        }
        return $loi;
    }

    public function doi_trang_thai(array $t): void
    {
        $b = $this->cong_ty((int) $t['id']);
        $moi = (string) ($this->co_dinh['den'] ?? '');
        if (!isset(self::TRANG_THAI[$moi])) {
            $this->khong_tim_thay();
        }
        CoSoDuLieu::thuc_thi('UPDATE cong_ty SET trang_thai = ? WHERE id = ?', [$moi, $b['id']]);
        NhatKy::ghi('doi_trang_thai_cong_ty', 'cong_ty', (int) $b['id'], ['trang_thai' => $b['trang_thai']], ['trang_thai' => $moi], null, null, (int) $_SESSION['qt_id']);
        Flash::thanh_cong('Đã chuyển "' . $b['ten'] . '" sang trạng thái: ' . self::TRANG_THAI[$moi][0] . '.');
        $this->chuyen_huong($this->nhap('ve') === 'chi_tiet' ? "/he-thong/cong-ty/{$b['id']}/sua" : '/he-thong/cong-ty');
    }

    public function gia_han(array $t): void
    {
        $b = $this->cong_ty((int) $t['id']);
        $ngay = $this->nhap_so('so_ngay');
        if ($ngay <= 0 || $ngay > 3660) {
            $this->cu_xu_ly_loi(['Số ngày gia hạn phải từ 1 đến 3660.'], "/he-thong/cong-ty/{$b['id']}/sua");
        }
        $tu = (!empty($b['ngay_het_han']) && $b['ngay_het_han'] >= date('Y-m-d')) ? $b['ngay_het_han'] : date('Y-m-d');
        $moi = date('Y-m-d', strtotime("$tu +$ngay days"));
        CoSoDuLieu::thuc_thi('UPDATE cong_ty SET ngay_het_han = ? WHERE id = ?', [$moi, $b['id']]);
        NhatKy::ghi('gia_han_cong_ty', 'cong_ty', (int) $b['id'], ['ngay_het_han' => $b['ngay_het_han']], ['ngay_het_han' => $moi], null, null, (int) $_SESSION['qt_id']);
        Flash::thanh_cong('Đã gia hạn đến ngày ' . ngay($moi) . '.');
        $this->chuyen_huong("/he-thong/cong-ty/{$b['id']}/sua");
    }

    public function dat_lai_mat_khau_quan_tri(array $t): void
    {
        $b = $this->cong_ty((int) $t['id']);
        $nd = CoSoDuLieu::lay_mot('SELECT * FROM nguoi_dung WHERE cong_ty_id = ? AND id = ? AND da_xoa = 0', [$b['id'], $this->nhap_so('nguoi_dung_id')]);
        if (!$nd) {
            $this->khong_tim_thay();
        }
        $mk = mat_khau_ngau_nhien();
        CoSoDuLieu::thuc_thi(
            'UPDATE nguoi_dung SET mat_khau_bam = ?, phai_doi_mat_khau = 1, so_lan_sai = 0, khoa_den = NULL, dang_hoat_dong = 1 WHERE id = ?',
            [password_hash($mk, PASSWORD_DEFAULT), $nd['id']]
        );
        NhatKy::ghi('he_thong_dat_lai_mat_khau', 'nguoi_dung', (int) $nd['id'], null, null, (int) $b['id'], null, (int) $_SESSION['qt_id']);
        Flash::thanh_cong("Mật khẩu tạm của \"{$nd['ten_dang_nhap']}\": $mk (chỉ hiện một lần).");
        $this->chuyen_huong("/he-thong/cong-ty/{$b['id']}/sua");
    }

    public function cai_dat(array $t): void
    {
        $khoa = [
            'ten_he_thong' => ['Tên hệ thống', 'chuoi'], 'cho_phep_tu_dang_ky' => ['Cho phép công ty tự đăng ký', 'co'],
            'so_ngay_dung_thu' => ['Số ngày dùng thử khi tự đăng ký', 'so'], 'dang_ky_toi_da_moi_gio' => ['Số lần đăng ký tối đa mỗi giờ từ một địa chỉ IP', 'so'],
            'thoi_gian_het_phien_phut' => ['Tự đăng xuất sau (phút không hoạt động)', 'so'], 'so_lan_sai_toi_da' => ['Số lần nhập sai mật khẩu trước khi khóa', 'so'],
            'thoi_gian_khoa_phut' => ['Thời gian khóa tài khoản (phút)', 'so'],
            'so_lan_sai_toi_da_theo_ip' => ['Số lần đăng nhập sai tối đa từ một địa chỉ IP trong thời gian khóa (0 = tắt)', 'so'],
            'sao_luu_tu_dong' => ['Tự động sao lưu toàn hệ thống', 'co'], 'sao_luu_moi_gio' => ['Sao lưu tự động cách nhau (giờ, 1–720)', 'so'], 'sao_luu_giu_ban' => ['Số bản sao lưu tự động giữ lại (1–365)', 'so'],
        ];
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ghi = [];
            foreach ($khoa as $k => [$nhan, $kieu]) {
                if ($kieu === 'co') {
                    $ghi[$k] = isset($_POST[$k]) ? '1' : '0';
                } else {
                    if (in_array($k, ['sao_luu_moi_gio', 'sao_luu_giu_ban', 'so_lan_sai_toi_da_theo_ip'], true) && !isset($_POST[$k])) {
                        continue; // biểu mẫu cũ không gửi trường này: giữ nguyên giá trị hiện có
                    }
                    $gt = $this->nhap($k);
                    if (in_array($k, ['sao_luu_moi_gio', 'sao_luu_giu_ban'], true) && (!ctype_digit($gt) || (int) $gt < 1 || (int) $gt > ($k === 'sao_luu_moi_gio' ? 720 : 365))) {
                        $loi[] = $nhan . ' không hợp lệ.';
                    } elseif ($kieu === 'so' && (!ctype_digit($gt) || (int) $gt > 100000)) {
                        $loi[] = "$nhan phải là số không âm.";
                    } elseif ($kieu === 'chuoi' && ($gt === '' || mb_strlen($gt) > 80)) {
                        $loi[] = "$nhan không được để trống (tối đa 80 ký tự).";
                    }
                    $ghi[$k] = $gt;
                }
            }
            if (!$loi) {
                foreach ($ghi as $k => $gt) {
                    CaiDatHeThong::dat($k, $gt);
                }
                NhatKy::ghi('sua_cai_dat_he_thong', 'cai_dat_he_thong', null, null, $ghi, null, null, (int) $_SESSION['qt_id']);
                Flash::thanh_cong('Đã lưu cài đặt hệ thống.');
                $this->chuyen_huong('/he-thong/cai-dat');
            }
        }
        $gia_tri = [];
        foreach ($khoa as $k => [$_, $kieu]) {
            $gia_tri[$k] = $_SERVER['REQUEST_METHOD'] === 'POST' && $loi ? $this->nhap($k) : (CaiDatHeThong::lay($k, (string) cau_hinh($k, '')) ?? '');
        }
        $this->hien('he_thong/cai_dat', ['tieu_de' => 'Cài đặt hệ thống', 'khoa' => $khoa, 'gia_tri' => $gia_tri, 'loi' => $loi]);
    }

    public function dong_bo_quyen(array $t): void
    {
        DongBoQuyen::dong_bo();
        Flash::thanh_cong('Đã đồng bộ danh sách quyền. Vai trò quản trị công ty tự có quyền mới; các vai trò khác cần được cấp thêm.');
        $this->chuyen_huong('/he-thong/cai-dat');
    }
}

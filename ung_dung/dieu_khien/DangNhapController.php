<?php
declare(strict_types=1);

final class DangNhapController extends Controller
{
    public function dang_nhap(array $t): void
    {
        if (XacThuc::nguoi_dung()) {
            $this->chuyen_huong('/');
        }
        $ma = bo_dau($this->nhap('ma_cong_ty', (string) ($_SESSION['_ma_ct'] ?? '')));
        $tai_khoan = $this->nhap('ten_dang_nhap');
        $loi = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $kq = XacThuc::dang_nhap($this->nhap('ma_cong_ty'), $tai_khoan, (string) ($_POST['mat_khau'] ?? ''));
            if ($kq['ok']) {
                $_SESSION['_ma_ct'] = strtolower($this->nhap('ma_cong_ty'));
                $this->chuyen_huong($kq['phai_doi_mat_khau'] ? '/tai-khoan/doi-mat-khau' : '/');
            }
            $loi = $kq['loi'];
            $this->bao_chan_ip($kq);
            $ma = strtolower($this->nhap('ma_cong_ty'));
        }
        $this->hien('dang_nhap/dang_nhap', [
            'tieu_de' => 'Đăng nhập', 'ma_cong_ty' => $ma, 'ten_dang_nhap' => $tai_khoan, 'loi' => $loi,
            'cho_phep_dang_ky' => CaiDatHeThong::lay('cho_phep_tu_dang_ky', (string) cau_hinh('cho_phep_tu_dang_ky', 1)) === '1',
        ]);
    }

    /** Bị chặn theo IP: trả mã 429 kèm Retry-After. */
    private function bao_chan_ip(array $kq): void
    {
        if (!empty($kq['bi_chan'])) {
            http_response_code(429);
            header('Retry-After: ' . (max(1, (int) CaiDatHeThong::lay('thoi_gian_khoa_phut', (string) cau_hinh('thoi_gian_khoa_phut', 15))) * 60));
        }
    }

    public function dang_xuat(array $t): void
    {
        XacThuc::dang_xuat();
        Flash::thanh_cong('Bạn đã đăng xuất.');
        $this->chuyen_huong('/dang-nhap');
    }

    public function dang_ky(array $t): void
    {
        if (CaiDatHeThong::lay('cho_phep_tu_dang_ky', (string) cau_hinh('cho_phep_tu_dang_ky', 1)) !== '1') {
            $this->khong_tim_thay();
        }
        $v = [
            'ma_cong_ty' => strtolower($this->nhap('ma_cong_ty')), 'ten' => $this->nhap('ten'), 'ma_so_thue' => $this->nhap('ma_so_thue'),
            'dien_thoai' => $this->nhap('dien_thoai'), 'email' => $this->nhap('email'), 'ho_ten' => $this->nhap('ho_ten'),
            'ten_dang_nhap' => $this->nhap('ten_dang_nhap'),
        ];
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $mat_khau = (string) ($_POST['mat_khau'] ?? '');
            if (!KiemTra::ma_cong_ty($v['ma_cong_ty'])) {
                $loi[] = 'Mã công ty gồm 3 đến 20 ký tự: chữ thường không dấu, số và dấu gạch dưới.';
            } elseif (CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM cong_ty WHERE ma_cong_ty = ?', [$v['ma_cong_ty']])) {
                $loi[] = 'Mã công ty này đã được dùng. Hãy chọn mã khác.';
            }
            if ($v['ten'] === '') {
                $loi[] = 'Hãy nhập tên công ty.';
            }
            if ($v['ma_so_thue'] !== '' && !KiemTra::ma_so_thue($v['ma_so_thue'])) {
                $loi[] = 'Mã số thuế gồm 10 chữ số (hoặc 13 chữ số có dấu gạch).';
            }
            if (!KiemTra::email($v['email'])) {
                $loi[] = 'Email không hợp lệ.';
            }
            if ($v['ho_ten'] === '') {
                $loi[] = 'Hãy nhập họ tên người quản trị.';
            }
            if (!KiemTra::ten_dang_nhap($v['ten_dang_nhap'])) {
                $loi[] = 'Tên đăng nhập gồm 3 đến 50 ký tự (chữ, số, dấu chấm, gạch dưới, gạch ngang).';
            }
            if ($e = KiemTra::mat_khau($mat_khau)) {
                $loi[] = $e;
            }
            if ($mat_khau !== (string) ($_POST['mat_khau_2'] ?? '')) {
                $loi[] = 'Hai lần nhập mật khẩu không khớp.';
            }
            $toi_da = (int) CaiDatHeThong::lay('dang_ky_toi_da_moi_gio', (string) cau_hinh('dang_ky_toi_da_moi_gio', 3));
            if (!$loi && (int) CoSoDuLieu::lay_gia_tri(
                'SELECT COUNT(*) FROM lan_dang_ky WHERE dia_chi_ip = ? AND ngay_tao > DATE_SUB(NOW(), INTERVAL 1 HOUR)', [ip_khach()]
            ) >= $toi_da) {
                $loi[] = 'Bạn đăng ký quá nhiều lần trong một giờ. Hãy thử lại sau.';
            }
            if (!$loi) {
                CoSoDuLieu::thuc_thi('INSERT INTO lan_dang_ky (dia_chi_ip) VALUES (?)', [ip_khach()]);
                $ngay = (int) CaiDatHeThong::lay('so_ngay_dung_thu', (string) cau_hinh('so_ngay_dung_thu', 30));
                $goi = CoSoDuLieu::lay_gia_tri("SELECT id FROM goi_dich_vu WHERE ma = 'dung_thu' AND da_xoa = 0 AND dang_hoat_dong = 1");
                $id = CongTyService::tao([
                    'ma_cong_ty' => $v['ma_cong_ty'], 'ten' => $v['ten'], 'ma_so_thue' => $v['ma_so_thue'] ?: null,
                    'dien_thoai' => $v['dien_thoai'] ?: null, 'email' => $v['email'], 'goi_id' => $goi ? (int) $goi : null,
                    'ngay_het_han' => date('Y-m-d', strtotime("+$ngay days")), 'trang_thai' => 'cho_duyet',
                ], ['ten_dang_nhap' => $v['ten_dang_nhap'], 'mat_khau' => $mat_khau, 'ho_ten' => $v['ho_ten'], 'email' => $v['email']], false);
                NhatKy::ghi('tu_dang_ky_cong_ty', 'cong_ty', $id, null, ['ma_cong_ty' => $v['ma_cong_ty']], $id);
                $this->hien('dang_nhap/dang_ky_xong', ['tieu_de' => 'Đã gửi đăng ký', 'ma_cong_ty' => $v['ma_cong_ty']]);
                return;
            }
        }
        $this->hien('dang_nhap/dang_ky', ['tieu_de' => 'Đăng ký công ty', 'v' => $v, 'loi' => $loi]);
    }

    public function doi_mat_khau(array $t): void
    {
        $nd = XacThuc::nguoi_dung();
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cu = (string) ($_POST['mat_khau_cu'] ?? '');
            $moi = (string) ($_POST['mat_khau_moi'] ?? '');
            if (!password_verify($cu, (string) $nd['mat_khau_bam'])) {
                $loi[] = 'Mật khẩu hiện tại không đúng.';
            }
            if ($e = KiemTra::mat_khau($moi)) {
                $loi[] = $e;
            }
            if ($moi !== (string) ($_POST['mat_khau_moi_2'] ?? '')) {
                $loi[] = 'Hai lần nhập mật khẩu mới không khớp.';
            }
            if (!$loi && $moi === $cu) {
                $loi[] = 'Mật khẩu mới phải khác mật khẩu hiện tại.';
            }
            if (!$loi) {
                CoSoDuLieu::thuc_thi(
                    'UPDATE nguoi_dung SET mat_khau_bam = ?, phai_doi_mat_khau = 0 WHERE id = ? AND cong_ty_id = ?',
                    [password_hash($moi, PASSWORD_DEFAULT), $nd['id'], $nd['cong_ty_id']]
                );
                NhatKy::ghi('doi_mat_khau', 'nguoi_dung', (int) $nd['id']);
                Flash::thanh_cong('Đã đổi mật khẩu.');
                $this->chuyen_huong('/');
            }
        }
        $this->hien('dang_nhap/doi_mat_khau', ['tieu_de' => 'Đổi mật khẩu', 'loi' => $loi, 'bat_buoc' => (bool) $nd['phai_doi_mat_khau']]);
    }

    // ----------------------------------------------------------------- Quản trị hệ thống
    public function he_thong_dang_nhap(array $t): void
    {
        if (XacThuc::quan_tri()) {
            $this->chuyen_huong('/he-thong');
        }
        $loi = null;
        $tai_khoan = $this->nhap('ten_dang_nhap');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $kq = XacThuc::dang_nhap_he_thong($tai_khoan, (string) ($_POST['mat_khau'] ?? ''));
            if ($kq['ok']) {
                $this->chuyen_huong('/he-thong');
            }
            $loi = $kq['loi'];
            $this->bao_chan_ip($kq);
        }
        $this->hien('dang_nhap/he_thong', ['tieu_de' => 'Đăng nhập quản trị hệ thống', 'loi' => $loi, 'ten_dang_nhap' => $tai_khoan]);
    }

    public function he_thong_dang_xuat(array $t): void
    {
        XacThuc::dang_xuat_he_thong();
        $this->chuyen_huong('/he-thong/dang-nhap');
    }
}

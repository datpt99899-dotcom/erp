<?php
declare(strict_types=1);

/** Trình cài đặt lần đầu: tạo CSDL, nạp cấu trúc bảng, tạo quản trị hệ thống, gói dịch vụ mẫu và (tùy chọn) công ty mẫu. */
final class CaiDatController extends Controller
{
    public function form(array $t): void
    {
        $this->chan_neu_da_cai();
        $mac_dinh = CoSoDuLieu::cau_hinh_ket_noi();
        $v = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : [
            'may_chu' => $mac_dinh['may_chu'], 'cong' => $mac_dinh['cong'], 'ten_csdl' => $mac_dinh['ten_csdl'],
            'nguoi_dung' => $mac_dinh['nguoi_dung'], 'ten_dang_nhap' => 'quantri', 'ho_ten' => 'Quản trị hệ thống', 'cong_ty_mau' => 1,
        ];
        $loi = [];
        $yeu_cau = [
            'PHP từ 8.1 trở lên' => version_compare(PHP_VERSION, '8.1.0', '>='),
            'Phần mở rộng pdo_mysql' => extension_loaded('pdo_mysql'),
            'Phần mở rộng mbstring' => extension_loaded('mbstring'),
            'Thư mục luu_tru ghi được' => is_writable(GOC . '/luu_tru'),
            'Thư mục cấu hình ghi được' => is_writable(GOC . '/ung_dung/cau_hinh'),
        ];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $loi = $this->cai_dat();
            if (!$loi) {
                Flash::thanh_cong('Cài đặt xong. Hãy đăng nhập.');
                $this->chuyen_huong('/dang-nhap');
            }
        }
        $this->hien('cai_dat/cai_dat_ban_dau', ['tieu_de' => 'Cài đặt hệ thống', 'v' => $v, 'loi' => $loi, 'yeu_cau' => $yeu_cau]);
    }

    private function chan_neu_da_cai(): void
    {
        if (is_file(GOC . '/luu_tru/da_cai_dat.lock')) {
            Loi::hien(404, 'Hệ thống đã được cài đặt. Muốn cài lại, hãy xóa tệp luu_tru/da_cai_dat.lock (dữ liệu hiện có sẽ không bị xóa).');
        }
    }

    /** @return array<int,string> lỗi, rỗng là thành công */
    private function cai_dat(): array
    {
        $ch = [
            'may_chu' => $this->nhap('may_chu'), 'cong' => $this->nhap_so('cong', 3306), 'ten_csdl' => $this->nhap('ten_csdl'),
            'nguoi_dung' => $this->nhap('nguoi_dung'), 'mat_khau' => (string) ($_POST['mat_khau_csdl'] ?? ''),
        ];
        $loi = [];
        if ($ch['may_chu'] === '' || !CoSoDuLieu::ten_hop_le($ch['ten_csdl'])) {
            $loi[] = 'Hãy nhập máy chủ và tên CSDL (chỉ gồm chữ, số, gạch dưới).';
        }
        $tk = $this->nhap('ten_dang_nhap');
        $mk = (string) ($_POST['mat_khau'] ?? '');
        if (!KiemTra::ten_dang_nhap($tk)) {
            $loi[] = 'Tên đăng nhập quản trị hệ thống không hợp lệ.';
        }
        if ($e = KiemTra::mat_khau($mk)) {
            $loi[] = $e;
        }
        if ($mk !== (string) ($_POST['mat_khau_2'] ?? '')) {
            $loi[] = 'Hai lần nhập mật khẩu không khớp.';
        }
        if ($this->nhap('ho_ten') === '') {
            $loi[] = 'Hãy nhập họ tên quản trị hệ thống.';
        }
        if ($loi) {
            return $loi;
        }
        try {
            $goc = CoSoDuLieu::ket_noi_moi($ch, true);
            $goc->exec('CREATE DATABASE IF NOT EXISTS `' . $ch['ten_csdl'] . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
            $pdo = CoSoDuLieu::ket_noi_moi($ch);
            $dem = (int) $pdo->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'cong_ty'")->fetchColumn();
            if ($dem === 0) {
                $nhap = CoSoDuLieu::ket_noi_moi($ch);
                $nhap->setAttribute(PDO::ATTR_EMULATE_PREPARES, true);
                $nhap->exec((string) file_get_contents(GOC . '/co_so_du_lieu/cau_truc.sql'));
            }
            $rieng = "<?php\n// Tạo tự động bởi trình cài đặt. Có thể sửa tay.\nreturn " . var_export($ch, true) . ";\n";
            if (@file_put_contents(GOC . '/ung_dung/cau_hinh/co_so_du_lieu.local.php', $rieng) === false) {
                return ['Không ghi được tệp cấu hình. Hãy cấp quyền ghi cho thư mục ung_dung/cau_hinh.'];
            }
            CoSoDuLieu::dat_ket_noi($pdo);

            DongBoQuyen::dong_bo();
            if ((int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM goi_dich_vu') === 0) {
                foreach ([
                    ['dung_thu', 'Dùng thử', 5, 1, 500, 30, 0], ['co_ban', 'Cơ bản', 20, 3, 5000, 365, 0], ['nang_cao', 'Nâng cao', null, null, null, 365, 0],
                ] as $i => $g) {
                    CoSoDuLieu::thuc_thi(
                        'INSERT INTO goi_dich_vu (ma, ten, so_nguoi_dung_toi_da, so_chi_nhanh_toi_da, dung_luong_tep_mb, so_ngay_dung, gia, thu_tu) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                        array_merge($g, [$i + 1])
                    );
                }
            }
            CoSoDuLieu::thuc_thi(
                'INSERT INTO quan_tri_vien_he_thong (ten_dang_nhap, mat_khau_bam, ho_ten) VALUES (?, ?, ?)',
                [$tk, password_hash($mk, PASSWORD_DEFAULT), $this->nhap('ho_ten')]
            );
            if (isset($_POST['cong_ty_mau']) && !CoSoDuLieu::lay_gia_tri("SELECT id FROM cong_ty WHERE ma_cong_ty = 'demo'")) {
                $goi = (int) CoSoDuLieu::lay_gia_tri("SELECT id FROM goi_dich_vu WHERE ma = 'nang_cao'");
                $ct = CongTyService::tao(
                    ['ma_cong_ty' => 'demo', 'ten' => 'Công ty mẫu Lộc Việt', 'goi_id' => $goi ?: null, 'ngay_het_han' => date('Y-m-d', strtotime('+365 days'))],
                    ['ten_dang_nhap' => 'admin', 'mat_khau' => 'Demo@12345', 'ho_ten' => 'Quản trị công ty mẫu'],
                    false
                );
                $vt = (int) CoSoDuLieu::lay_gia_tri("SELECT id FROM vai_tro WHERE cong_ty_id = ? AND ma = 'kinh_doanh'", [$ct]);
                $cn = (int) CoSoDuLieu::lay_gia_tri('SELECT id FROM chi_nhanh WHERE cong_ty_id = ? LIMIT 1', [$ct]);
                $nd = CoSoDuLieu::chen(
                    'INSERT INTO nguoi_dung (cong_ty_id, ten_dang_nhap, mat_khau_bam, ho_ten, vai_tro_id) VALUES (?, ?, ?, ?, ?)',
                    [$ct, 'kinhdoanh', password_hash('Demo@12345', PASSWORD_DEFAULT), 'Nhân viên kinh doanh', $vt]
                );
                CoSoDuLieu::thuc_thi('INSERT INTO nguoi_dung_chi_nhanh (nguoi_dung_id, chi_nhanh_id, la_mac_dinh) VALUES (?, ?, 1)', [$nd, $cn]);
            }
            foreach (['ten_he_thong' => (string) cau_hinh('ten_he_thong'), 'cho_phep_tu_dang_ky' => '1'] as $k => $gt) {
                CaiDatHeThong::dat($k, $gt);
            }
            file_put_contents(GOC . '/luu_tru/da_cai_dat.lock', date('c'));
        } catch (\Throwable $loi_ngoai) {
            Loi::ghi_nhat_ky($loi_ngoai);
            return ['Không cài đặt được: ' . $loi_ngoai->getMessage()];
        }
        return [];
    }
}

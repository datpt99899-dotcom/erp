<?php
declare(strict_types=1);

final class NguoiDungController extends Controller
{
    private function mo(): NguoiDungMo
    {
        return new NguoiDungMo();
    }

    public function ds(array $t): void
    {
        $mo = $this->mo();
        $q = $this->nhap('q');
        $tt = $this->nhap('tt');
        $vt = $this->nhap_so('vai_tro');
        $pt = new PhanTrang($mo->dem_tim_kiem($q, $tt, $vt));
        $this->hien('nguoi_dung/ds', [
            'tieu_de' => 'Người dùng', 'dong' => $mo->tim_kiem($q, $tt, $vt, $pt->kich_thuoc, $pt->lech), 'pt' => $pt,
            'q' => $q, 'tt' => $tt, 'vt_loc' => $vt, 'vai_tro' => (new VaiTroMo())->danh_sach([], 'ten ASC'),
            'gioi_han' => $this->gioi_han_nguoi_dung(), 'so_hien_tai' => $mo->dem(),
        ]);
    }

    private function gioi_han_nguoi_dung(): ?int
    {
        $g = CoSoDuLieu::lay_gia_tri(
            'SELECT g.so_nguoi_dung_toi_da FROM cong_ty c LEFT JOIN goi_dich_vu g ON g.id = c.goi_id WHERE c.id = ?', [CongTyHienTai::bat_buoc()]
        );
        return $g === null ? null : (int) $g;
    }

    /** Vai trò mà người đang thao tác được phép gán: chỉ quản trị mới gán được vai trò quản trị. */
    private function vai_tro_duoc_gan(): array
    {
        $la_qt = (int) XacThuc::nguoi_dung()['la_quan_tri'] === 1;
        return array_values(array_filter(
            (new VaiTroMo())->danh_sach([], 'ten ASC'),
            static fn(array $v): bool => $la_qt || !(int) $v['la_quan_tri']
        ));
    }

    public function tao_moi(array $t): void
    {
        $mo = $this->mo();
        $v = ['phai_doi_mat_khau' => 1, 'dang_hoat_dong' => 1];
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            $gh = $this->gioi_han_nguoi_dung();
            if ($gh !== null && $mo->dem(['dang_hoat_dong' => 1]) >= $gh) {
                $loi[] = "Gói dịch vụ hiện tại chỉ cho tối đa $gh người dùng đang hoạt động. Hãy khóa bớt tài khoản hoặc liên hệ nhà cung cấp để nâng cấp gói.";
            }
            $ten = $this->nhap('ten_dang_nhap');
            if (!KiemTra::ten_dang_nhap($ten)) {
                $loi[] = 'Tên đăng nhập gồm 3 đến 50 ký tự (chữ, số, dấu chấm, gạch dưới, gạch ngang).';
            } elseif ($mo->dem(['ten_dang_nhap' => $ten]) > 0) {
                $loi[] = 'Tên đăng nhập này đã được dùng trong công ty.';
            }
            $loi = array_merge($loi, $this->kiem_tra_chung(null));
            $mat_khau = (string) ($_POST['mat_khau'] ?? '');
            $tu_sinh = false;
            if ($mat_khau === '') {
                $mat_khau = mat_khau_ngau_nhien();
                $tu_sinh = true;
            } elseif ($e = KiemTra::mat_khau($mat_khau)) {
                $loi[] = $e;
            }
            if (!$loi) {
                $id = $mo->tao([
                    'ten_dang_nhap' => $ten, 'mat_khau_bam' => password_hash($mat_khau, PASSWORD_DEFAULT), 'ho_ten' => $this->nhap('ho_ten'),
                    'email' => $this->nhap('email') ?: null, 'dien_thoai' => $this->nhap('dien_thoai') ?: null,
                    'vai_tro_id' => $this->nhap_so('vai_tro_id'), 'dang_hoat_dong' => 1,
                    'phai_doi_mat_khau' => isset($_POST['phai_doi_mat_khau']) ? 1 : 0,
                ]);
                $mo->dat_chi_nhanh($id, array_map('intval', $this->nhap_mang('chi_nhanh')));
                NhatKy::ghi('tao', 'nguoi_dung', $id, null, ['ten_dang_nhap' => $ten, 'vai_tro_id' => $this->nhap_so('vai_tro_id')]);
                Flash::thanh_cong("Đã tạo tài khoản \"$ten\"." . ($tu_sinh ? " Mật khẩu tạm: $mat_khau (chỉ hiện một lần, hãy chuyển cho người dùng)." : ''));
                $this->chuyen_huong('/nguoi-dung');
            }
        }
        $this->bieu_mau('Thêm người dùng', $v, $loi, null);
    }

    public function sua(array $t): void
    {
        $mo = $this->mo();
        $b = $mo->tim((int) $t['id']) ?? $this->khong_tim_thay();
        $loi = [];
        $v = $b + ['chi_nhanh' => $mo->chi_nhanh_cua((int) $b['id'])];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST + ['ten_dang_nhap' => $b['ten_dang_nhap']];
            $loi = $this->kiem_tra_chung($b);
            if (!$loi) {
                $du = [
                    'ho_ten' => $this->nhap('ho_ten'), 'email' => $this->nhap('email') ?: null,
                    'dien_thoai' => $this->nhap('dien_thoai') ?: null,
                ];
                if (!(int) $b['la_nguoi_tao_cong_ty'] && (int) $b['id'] !== (int) XacThuc::nguoi_dung()['id']) {
                    $du['vai_tro_id'] = $this->nhap_so('vai_tro_id');
                }
                $mo->cap_nhat((int) $b['id'], $du);
                $mo->dat_chi_nhanh((int) $b['id'], array_map('intval', $this->nhap_mang('chi_nhanh')));
                NhatKy::ghi('sua', 'nguoi_dung', (int) $b['id'], ['vai_tro_id' => $b['vai_tro_id'], 'ho_ten' => $b['ho_ten']], $du);
                Flash::thanh_cong('Đã lưu thay đổi.');
                $this->chuyen_huong('/nguoi-dung');
            }
        }
        $this->bieu_mau('Sửa người dùng: ' . $b['ten_dang_nhap'], $v, $loi, $b);
    }

    private function kiem_tra_chung(?array $b): array
    {
        $loi = [];
        if ($this->nhap('ho_ten') === '') {
            $loi[] = 'Hãy nhập họ tên.';
        }
        if ($this->nhap('email') !== '' && !KiemTra::email($this->nhap('email'))) {
            $loi[] = 'Email không đúng định dạng.';
        }
        if ($this->nhap('dien_thoai') !== '' && !KiemTra::dien_thoai($this->nhap('dien_thoai'))) {
            $loi[] = 'Số điện thoại không hợp lệ.';
        }
        $cho_doi_vai_tro = $b === null || (!(int) $b['la_nguoi_tao_cong_ty'] && (int) $b['id'] !== (int) XacThuc::nguoi_dung()['id']);
        if ($cho_doi_vai_tro && !in_array($this->nhap_so('vai_tro_id'), array_map(static fn(array $v): int => (int) $v['id'], $this->vai_tro_duoc_gan()), true)) {
            $loi[] = 'Hãy chọn vai trò hợp lệ.';
        }
        $hop_le = array_map('intval', array_column(CoSoDuLieu::lay_tat_ca(
            'SELECT id FROM chi_nhanh WHERE cong_ty_id = ? AND da_xoa = 0', [CongTyHienTai::id()]
        ), 'id'));
        if (!array_intersect(array_map('intval', $this->nhap_mang('chi_nhanh')), $hop_le)) {
            $loi[] = 'Hãy chọn ít nhất một chi nhánh hợp lệ.';
        }
        return $loi;
    }

    private function bieu_mau(string $tieu_de, array $v, array $loi, ?array $b): void
    {
        $this->hien('nguoi_dung/bieu_mau', [
            'tieu_de' => $tieu_de, 'v' => $v, 'loi' => $loi, 'b' => $b, 'vai_tro' => $this->vai_tro_duoc_gan(),
            'chi_nhanh' => (new DanhMucMo((require GOC . '/ung_dung/cau_hinh/danh_muc_chung.php')['chi_nhanh']))->danh_sach(['dang_hoat_dong' => 1], 'thu_tu ASC'),
            'khoa_vai_tro' => $b && ((int) $b['la_nguoi_tao_cong_ty'] || (int) $b['id'] === (int) XacThuc::nguoi_dung()['id']),
        ]);
    }

    public function chuyen_khoa(array $t): void
    {
        $mo = $this->mo();
        $b = $mo->tim((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) $b['la_nguoi_tao_cong_ty'] || (int) $b['id'] === (int) XacThuc::nguoi_dung()['id']) {
            $this->cu_xu_ly_loi(['Không thể khóa quản trị đầu tiên hoặc chính tài khoản của bạn.'], '/nguoi-dung');
        }
        $dang = (int) $b['dang_hoat_dong'] === 1;
        if (!$dang) {
            $gh = $this->gioi_han_nguoi_dung();
            if ($gh !== null && $mo->dem(['dang_hoat_dong' => 1]) >= $gh) {
                $this->cu_xu_ly_loi(["Đã đủ $gh người dùng đang hoạt động theo gói dịch vụ."], '/nguoi-dung');
            }
        }
        $mo->cap_nhat((int) $b['id'], ['dang_hoat_dong' => $dang ? 0 : 1, 'so_lan_sai' => 0, 'khoa_den' => null]);
        NhatKy::ghi($dang ? 'khoa_tai_khoan' : 'mo_khoa_tai_khoan', 'nguoi_dung', (int) $b['id']);
        Flash::thanh_cong($dang ? 'Đã khóa tài khoản.' : 'Đã mở khóa tài khoản.');
        $this->chuyen_huong('/nguoi-dung');
    }

    public function dat_lai_mat_khau(array $t): void
    {
        $mo = $this->mo();
        $b = $mo->tim((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) $b['la_nguoi_tao_cong_ty'] && (int) $b['id'] !== (int) XacThuc::nguoi_dung()['id'] && !(int) XacThuc::nguoi_dung()['la_quan_tri']) {
            Loi::hien(403);
        }
        $mk = mat_khau_ngau_nhien();
        $mo->cap_nhat((int) $b['id'], ['mat_khau_bam' => password_hash($mk, PASSWORD_DEFAULT), 'phai_doi_mat_khau' => 1, 'so_lan_sai' => 0, 'khoa_den' => null]);
        NhatKy::ghi('dat_lai_mat_khau', 'nguoi_dung', (int) $b['id']);
        Flash::thanh_cong("Mật khẩu tạm của \"{$b['ten_dang_nhap']}\": $mk (chỉ hiện một lần). Người dùng sẽ phải đổi mật khẩu khi đăng nhập.");
        $this->chuyen_huong('/nguoi-dung');
    }

    public function xoa(array $t): void
    {
        $mo = $this->mo();
        $b = $mo->tim((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) $b['la_nguoi_tao_cong_ty'] || (int) $b['id'] === (int) XacThuc::nguoi_dung()['id']) {
            $this->cu_xu_ly_loi(['Không thể xóa quản trị đầu tiên hoặc chính tài khoản của bạn.'], '/nguoi-dung');
        }
        $mo->xoa((int) $b['id']);
        NhatKy::ghi('xoa', 'nguoi_dung', (int) $b['id'], ['ten_dang_nhap' => $b['ten_dang_nhap']]);
        Flash::thanh_cong('Đã xóa tài khoản "' . $b['ten_dang_nhap'] . '".');
        $this->chuyen_huong('/nguoi-dung');
    }
}

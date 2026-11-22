<?php
declare(strict_types=1);

final class VaiTroController extends Controller
{
    public function ds(array $t): void
    {
        $this->hien('vai_tro/ds', ['tieu_de' => 'Vai trò và quyền', 'dong' => (new VaiTroMo())->danh_sach_kem_so_nguoi()]);
    }

    public function tao_moi(array $t): void
    {
        $mo = new VaiTroMo();
        $v = ['pham_vi_du_lieu' => 'cua_minh'];
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            $loi = $this->kiem_tra();
            if (!$loi) {
                $id = $mo->tao([
                    'ma' => $this->ma_moi($mo, $this->nhap('ten')), 'ten' => $this->nhap('ten'), 'mo_ta' => $this->nhap('mo_ta') ?: null,
                    'pham_vi_du_lieu' => $this->nhap('pham_vi_du_lieu'),
                ]);
                $nguon = $mo->tim($this->nhap_so('sao_chep_tu'));
                if ($nguon && !(int) $nguon['la_quan_tri']) {
                    $mo->dat_quyen($id, array_keys($mo->ma_quyen((int) $nguon['id'])));
                }
                NhatKy::ghi('tao', 'vai_tro', $id, null, ['ten' => $this->nhap('ten')]);
                Flash::thanh_cong('Đã tạo vai trò. Hãy chọn các quyền cho vai trò này.');
                $this->chuyen_huong("/vai-tro/$id/sua");
            }
        }
        $this->hien('vai_tro/bieu_mau', [
            'tieu_de' => 'Thêm vai trò', 'b' => null, 'v' => $v, 'loi' => $loi, 'mau_quyen' => null,
            'co_the_sua_quyen' => false, 'ds_mau' => array_filter($mo->danh_sach([], 'ten ASC'), static fn(array $x): bool => !(int) $x['la_quan_tri']),
        ]);
    }

    public function sua(array $t): void
    {
        $mo = new VaiTroMo();
        $b = $mo->tim((int) $t['id']) ?? $this->khong_tim_thay();
        $la_qt = (int) $b['la_quan_tri'] === 1;
        $loi = [];
        $v = $b;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($la_qt) {
                $this->cu_xu_ly_loi(['Vai trò quản trị công ty luôn đủ quyền, không thể sửa.'], '/vai-tro');
            }
            $v = $_POST + $b;
            $loi = $this->kiem_tra((int) $b['id']);
            if (!$loi) {
                $mo->cap_nhat((int) $b['id'], ['ten' => $this->nhap('ten'), 'mo_ta' => $this->nhap('mo_ta') ?: null, 'pham_vi_du_lieu' => $this->nhap('pham_vi_du_lieu')]);
                $mo->dat_quyen((int) $b['id'], $this->quyen_duoc_luu($mo, (int) $b['id']));
                NhatKy::ghi('sua', 'vai_tro', (int) $b['id'], ['ten' => $b['ten']], ['ten' => $this->nhap('ten')]);
                Flash::thanh_cong('Đã lưu vai trò và quyền.');
                $this->chuyen_huong('/vai-tro');
            }
        }
        $this->hien('vai_tro/bieu_mau', [
            'tieu_de' => 'Sửa vai trò: ' . $b['ten'], 'b' => $b, 'v' => $v, 'loi' => $loi,
            'mau_quyen' => $this->ma_tran_quyen(), 'quyen_co' => $_SERVER['REQUEST_METHOD'] === 'POST' ? array_fill_keys($this->nhap_mang('quyen'), true) : $mo->ma_quyen((int) $b['id']),
            'co_the_sua_quyen' => !$la_qt && XacThuc::co_quyen('vai_tro.sua'), 'ds_mau' => [],
            'quyen_cua_toi' => (int) XacThuc::nguoi_dung()['la_quan_tri'] ? null : array_flip($this->ma_quyen_cua_toi()),
        ]);
    }

    /** Người không phải quản trị chỉ được trao quyền mà chính họ có; quyền họ không có giữ nguyên như cũ. */
    private function quyen_duoc_luu(VaiTroMo $mo, int $id): array
    {
        $gui = array_values(array_filter($this->nhap_mang('quyen'), 'is_string'));
        if ((int) XacThuc::nguoi_dung()['la_quan_tri']) {
            return $gui;
        }
        $cua_toi = array_flip($this->ma_quyen_cua_toi());
        $cu_khong_dung = array_diff(array_keys($mo->ma_quyen($id)), array_keys($cua_toi));
        return array_merge(array_filter($gui, static fn(string $m): bool => isset($cua_toi[$m])), $cu_khong_dung);
    }

    private function ma_quyen_cua_toi(): array
    {
        return array_column(CoSoDuLieu::lay_tat_ca(
            'SELECT q.ma FROM vai_tro_quyen vq JOIN quyen q ON q.id = vq.quyen_id WHERE vq.vai_tro_id = ?', [XacThuc::nguoi_dung()['vai_tro_id']]
        ), 'ma');
    }

    /** @return array<string,array<string,array{ten:string,hanh_dong:array<string,string>}>> nhóm => phân hệ => các quyền */
    private function ma_tran_quyen(): array
    {
        $nhan = (require GOC . '/ung_dung/cau_hinh/quyen.php')['hanh_dong'];
        $kq = [];
        foreach (DongBoQuyen::danh_sach_khai_bao() as $q) {
            $ten_ph = preg_replace('/: [^:]+$/u', '', $q['ten']);
            $kq[$q['nhom']][$q['phan_he']]['ten'] = $ten_ph;
            $kq[$q['nhom']][$q['phan_he']]['hanh_dong'][$q['ma']] = $nhan[$q['hanh_dong']] ?? ucfirst($q['hanh_dong']);
        }
        return $kq;
    }

    private function kiem_tra(?int $loai_tru = null): array
    {
        $loi = [];
        if ($this->nhap('ten') === '') {
            $loi[] = 'Hãy nhập tên vai trò.';
        } elseif ((int) CoSoDuLieu::lay_gia_tri(
            'SELECT COUNT(*) FROM vai_tro WHERE cong_ty_id = ? AND da_xoa = 0 AND LOWER(ten) = LOWER(?) AND id <> ?',
            [CongTyHienTai::id(), $this->nhap('ten'), $loai_tru ?? 0]
        ) > 0) {
            $loi[] = 'Đã có vai trò trùng tên này.';
        }
        if (!in_array($this->nhap('pham_vi_du_lieu'), ['cua_minh', 'chi_nhanh', 'tat_ca'], true)) {
            $loi[] = 'Hãy chọn phạm vi dữ liệu.';
        }
        return $loi;
    }

    private function ma_moi(VaiTroMo $mo, string $ten): string
    {
        $goc = substr(bo_dau($ten), 0, 30) ?: 'vai_tro';
        $ma = $goc;
        for ($i = 2; $mo->dem(['ma' => $ma]) > 0; $i++) {
            $ma = $goc . '_' . $i;
        }
        return $ma;
    }

    public function xoa(array $t): void
    {
        $mo = new VaiTroMo();
        $b = $mo->tim((int) $t['id']) ?? $this->khong_tim_thay();
        if ((int) $b['la_quan_tri']) {
            $this->cu_xu_ly_loi(['Không thể xóa vai trò quản trị công ty.'], '/vai-tro');
        }
        $n = (int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM nguoi_dung WHERE vai_tro_id = ? AND da_xoa = 0 AND cong_ty_id = ?', [$b['id'], CongTyHienTai::bat_buoc()]);
        if ($n > 0) {
            $this->cu_xu_ly_loi(["Vai trò \"{$b['ten']}\" đang có $n người dùng. Hãy chuyển họ sang vai trò khác trước khi xóa."], '/vai-tro');
        }
        $mo->xoa((int) $b['id']);
        NhatKy::ghi('xoa', 'vai_tro', (int) $b['id'], ['ten' => $b['ten']]);
        Flash::thanh_cong('Đã xóa vai trò.');
        $this->chuyen_huong('/vai-tro');
    }
}

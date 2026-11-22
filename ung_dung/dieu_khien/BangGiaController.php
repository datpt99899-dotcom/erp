<?php
declare(strict_types=1);

final class BangGiaController extends Controller
{
    private function loai(): string
    {
        return $this->co_dinh['loai'] === 'mua' ? 'mua' : 'ban';
    }

    private function goc(): string
    {
        return $this->loai() === 'ban' ? '/bang-gia-ban' : '/bang-gia-mua';
    }

    private function quyen(string $hanh): string
    {
        return ($this->loai() === 'ban' ? 'bang_gia_ban.' : 'bang_gia_mua.') . $hanh;
    }

    public function ds(array $t): void
    {
        $mo = new BangGiaMo();
        $f = ['q' => $this->nhap('q'), 'tt' => $this->nhap('tt')];
        $pt = new PhanTrang($mo->dem_tim_kiem($this->loai(), $f));
        $this->hien('bang_gia/ds', ['tieu_de' => $this->loai() === 'ban' ? 'Bảng giá bán' : 'Bảng giá mua', 'loai' => $this->loai(), 'goc' => $this->goc(), 'dong' => $mo->tim_kiem($this->loai(), $f, $pt->kich_thuoc, $pt->lech), 'pt' => $pt, 'f' => $f,
            'co_them' => XacThuc::co_quyen($this->quyen('tao'))]);
    }

    public function tao_moi(array $t): void
    {
        $v = ['dang_ap_dung' => 1, 'dong' => []];
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            [$du, $dong, $loi] = $this->doc();
            if (!$loi) {
                $mo = new BangGiaMo();
                $id = CoSoDuLieu::giao_dich(function () use ($mo, $du, $dong): int {
                    $id = $mo->tao($du);
                    $mo->dat_dong($id, $dong);
                    return $id;
                });
                NhatKy::ghi('tao', 'bang_gia', $id, null, ['ten' => $du['ten'], 'loai' => $this->loai()]);
                Flash::thanh_cong('Đã lưu bảng giá.');
                $this->chuyen_huong($this->goc());
            }
        }
        $this->bieu_mau('Thêm ' . ($this->loai() === 'ban' ? 'bảng giá bán' : 'bảng giá mua'), $v, $loi, null);
    }

    public function sua(array $t): void
    {
        $mo = new BangGiaMo();
        $b = $mo->tim_cho_man_hinh((int) $t['id'], $this->loai()) ?? $this->khong_tim_thay();
        $v = $b + ['dong' => $mo->dong_cua((int) $b['id'])];
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = $_POST;
            [$du, $dong, $loi] = $this->doc();
            if (!$loi && $this->nhap_so('phien_ban') !== (int) $b['phien_ban']) {
                $loi[] = 'Bảng giá vừa được người khác thay đổi. Hãy tải lại trang rồi sửa lại.';
            }
            if (!$loi) {
                $ok = CoSoDuLieu::giao_dich(function () use ($mo, $b, $du, $dong): bool {
                    if (CoSoDuLieu::thuc_thi('UPDATE bang_gia SET phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND phien_ban = ? AND da_xoa = 0', [(int) $b['id'], CongTyHienTai::bat_buoc(), (int) $b['phien_ban']]) !== 1) {
                        return false;
                    }
                    $mo->cap_nhat((int) $b['id'], $du);
                    $mo->dat_dong((int) $b['id'], $dong);
                    return true;
                });
                if ($ok) {
                    NhatKy::ghi('sua', 'bang_gia', (int) $b['id']);
                    Flash::thanh_cong('Đã lưu bảng giá. Đơn đã lập giữ nguyên giá cũ.');
                    $this->chuyen_huong($this->goc());
                }
                $loi[] = 'Bảng giá vừa được người khác thay đổi. Hãy tải lại trang.';
            }
        }
        $this->bieu_mau('Sửa bảng giá', $v, $loi, $b);
    }

    public function xoa(array $t): void
    {
        $mo = new BangGiaMo();
        $b = $mo->tim_cho_man_hinh((int) $t['id'], $this->loai()) ?? $this->khong_tim_thay();
        $mo->xoa((int) $b['id']);
        NhatKy::ghi('xoa', 'bang_gia', (int) $b['id'], ['ten' => $b['ten']]);
        Flash::thanh_cong('Đã xóa bảng giá.');
        $this->chuyen_huong($this->goc());
    }

    /** Gợi ý đơn giá khi chọn mặt hàng trên đơn; rỗng nếu không bảng giá nào áp dụng. */
    public function tra_gia(array $t): void
    {
        $ngay = $this->nhap('ngay');
        $sl = (float) str_replace(',', '', $this->nhap('so_luong', '1'));
        $g = BangGia::tra($this->nhap('loai'), $this->nhap_so('mat_hang_id'), $this->nhap_so('doi_tac_id'), KiemTra::ngay($ngay) ? $ngay : date('Y-m-d'), $sl > 0 ? $sl : 1.0);
        $this->json(['gia' => $g]);
    }

    /** @return array{0:array,1:array,2:string[]} */
    private function doc(): array
    {
        $loi = [];
        $ct = CongTyHienTai::bat_buoc();
        $ten = trim($this->nhap('ten'));
        if ($ten === '' || mb_strlen($ten) > 200) {
            $loi[] = 'Hãy nhập tên bảng giá (tối đa 200 ký tự).';
        }
        $dt = $this->nhap_so('doi_tac_id') ?: null;
        if ($dt !== null && !CoSoDuLieu::lay_mot('SELECT id FROM doi_tac WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0', [$dt, $ct])) {
            $loi[] = 'Đối tác không hợp lệ.';
        }
        $nh = $this->nhap_so('nhom_doi_tac_id') ?: null;
        if ($nh !== null && !CoSoDuLieu::lay_mot('SELECT id FROM nhom_doi_tac WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0', [$nh, $ct])) {
            $loi[] = 'Nhóm đối tác không hợp lệ.';
        }
        $tu = $this->nhap('tu_ngay');
        $den = $this->nhap('den_ngay');
        if ($tu !== '' && !KiemTra::ngay($tu)) {
            $loi[] = 'Ngày bắt đầu không hợp lệ.';
        }
        if ($den !== '' && !KiemTra::ngay($den)) {
            $loi[] = 'Ngày kết thúc không hợp lệ.';
        }
        if ($tu !== '' && $den !== '' && $den < $tu) {
            $loi[] = 'Ngày kết thúc phải sau ngày bắt đầu.';
        }
        $gc = trim($this->nhap('ghi_chu'));
        if (mb_strlen($gc) > 500) {
            $loi[] = 'Ghi chú tối đa 500 ký tự.';
        }
        $dong = [];
        $thay = [];
        foreach ((array) ($_POST['dong'] ?? []) as $d) {
            if (!is_array($d) || trim((string) ($d['mat_hang_id'] ?? '')) === '') {
                continue;
            }
            $mh = (int) $d['mat_hang_id'];
            $sl = str_replace([',', ' '], '', (string) ($d['so_luong_tu'] ?? '1'));
            $gia = str_replace([',', ' '], '', (string) ($d['don_gia'] ?? ''));
            if (!CoSoDuLieu::lay_mot('SELECT id FROM mat_hang WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0', [$mh, $ct])) {
                $loi[] = 'Có dòng chọn mặt hàng không hợp lệ.';
                continue;
            }
            if (!is_numeric($sl) || (float) $sl <= 0 || (float) $sl > 999999999) {
                $loi[] = 'Số lượng bắt đầu phải lớn hơn 0.';
                continue;
            }
            if (!is_numeric($gia) || (float) $gia < 0 || (float) $gia > 999999999999) {
                $loi[] = 'Đơn giá không hợp lệ.';
                continue;
            }
            $khoa = $mh . '|' . round((float) $sl, 3);
            if (isset($thay[$khoa])) {
                $loi[] = 'Một mặt hàng không được có hai dòng cùng số lượng bắt đầu.';
                continue;
            }
            $thay[$khoa] = true;
            $dong[] = ['mat_hang_id' => $mh, 'so_luong_tu' => round((float) $sl, 3), 'don_gia' => round((float) $gia, 2)];
        }
        if (!$dong && !$loi) {
            $loi[] = 'Bảng giá cần ít nhất một dòng.';
        }
        return [['ten' => $ten, 'loai' => $this->loai(), 'doi_tac_id' => $dt, 'nhom_doi_tac_id' => $nh, 'tu_ngay' => $tu ?: null, 'den_ngay' => $den ?: null,
            'dang_ap_dung' => $this->nhap('dang_ap_dung') === '1' ? 1 : 0, 'ghi_chu' => $gc ?: null], $dong, array_values(array_unique($loi))];
    }

    private function bieu_mau(string $tieu_de, array $v, array $loi, ?array $b): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_array($v['dong'] ?? null)) {
            $v['dong'] = array_map(static fn(array $d): array => $d, array_filter(array_map(static function ($d) {
                $r = DongKho::lam_giau([$d]);
                return $r ? $r[0] : null;
            }, $v['dong'])));
        }
        $this->hien('bang_gia/bieu_mau', ['tieu_de' => $tieu_de, 'loai' => $this->loai(), 'goc' => $this->goc(), 'v' => $v, 'loi' => $loi, 'b' => $b, 'nhom' => BangGiaMo::nhom(), 'doi_tac' => BangGiaMo::doi_tac($this->loai())]);
    }
}

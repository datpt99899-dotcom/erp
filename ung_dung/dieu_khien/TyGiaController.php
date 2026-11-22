<?php
declare(strict_types=1);

final class TyGiaController extends Controller
{
    public function ds(array $t): void
    {
        $ct = CongTyHienTai::bat_buoc();
        $tt = $this->nhap_so('tien_te_id');
        $dk = 'g.cong_ty_id = ?';
        $ts = [$ct];
        if ($tt > 0) {
            $dk .= ' AND g.tien_te_id = ?';
            $ts[] = $tt;
        }
        $this->hien('ty_gia/ds', [
            'tieu_de' => 'Tỷ giá', 'tien_te' => TyGia::ds_tien_te(), 'tt' => $tt,
            'dong' => CoSoDuLieu::lay_tat_ca("SELECT g.id, g.ngay, g.ty_gia, t.ma, t.ten FROM ty_gia g JOIN tien_te t ON t.id = g.tien_te_id WHERE $dk ORDER BY g.ngay DESC, t.ma LIMIT 300", $ts),
            'moi_nhat' => CoSoDuLieu::lay_tat_ca(
                'SELECT t.ma, t.ten, (SELECT g.ty_gia FROM ty_gia g WHERE g.tien_te_id = t.id ORDER BY g.ngay DESC LIMIT 1) AS ty_gia,
                        (SELECT g.ngay FROM ty_gia g WHERE g.tien_te_id = t.id ORDER BY g.ngay DESC LIMIT 1) AS ngay
                   FROM tien_te t WHERE t.cong_ty_id = ? AND t.da_xoa = 0 AND t.dang_hoat_dong = 1 ORDER BY t.thu_tu, t.ma', [$ct]
            ),
        ]);
    }

    public function tao(array $t): void
    {
        $tt = $this->nhap_so('tien_te_id');
        $ngay = $this->nhap('ngay');
        $g = NhapDuLieu::chuan_so($this->nhap('ty_gia'));
        $loi = [];
        if (!CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM tien_te WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0', [$tt, CongTyHienTai::bat_buoc()])) {
            $loi[] = 'Hãy chọn tiền tệ.';
        }
        if (!KiemTra::ngay($ngay)) {
            $loi[] = 'Ngày không hợp lệ.';
        }
        if (!is_numeric($g) || (float) $g <= 0 || (float) $g > 1000000000) {
            $loi[] = 'Tỷ giá phải lớn hơn 0.';
        }
        if ($loi) {
            $this->cu_xu_ly_loi($loi, '/ty-gia');
        }
        CoSoDuLieu::thuc_thi(
            'INSERT INTO ty_gia (cong_ty_id, tien_te_id, ngay, ty_gia, nguoi_tao_id) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE ty_gia = VALUES(ty_gia)',
            [CongTyHienTai::bat_buoc(), $tt, $ngay, round((float) $g, 4), (int) XacThuc::nguoi_dung()['id']]
        );
        NhatKy::ghi('dat_ty_gia', 'ty_gia', null, null, ['tien_te_id' => $tt, 'ngay' => $ngay, 'ty_gia' => (float) $g]);
        Flash::thanh_cong('Đã lưu tỷ giá.');
        $this->chuyen_huong('/ty-gia');
    }

    public function xoa(array $t): void
    {
        $n = CoSoDuLieu::thuc_thi('DELETE FROM ty_gia WHERE id = ? AND cong_ty_id = ?', [(int) $t['id'], CongTyHienTai::bat_buoc()]);
        if ($n === 0) {
            $this->khong_tim_thay();
        }
        NhatKy::ghi('xoa_ty_gia', 'ty_gia', (int) $t['id']);
        Flash::thanh_cong('Đã xóa tỷ giá.');
        $this->chuyen_huong('/ty-gia');
    }

    public function tra(array $t): void
    {
        $ngay = $this->nhap('ngay');
        $r = KiemTra::ngay($ngay) ? TyGia::tra($this->nhap_so('tien_te_id'), $ngay) : null;
        $this->json($r ?? ['ty_gia' => null]);
    }
}

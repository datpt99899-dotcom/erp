<?php
declare(strict_types=1);

final class ChamCongController extends Controller
{
    public function ds(array $t): void
    {
        $ngay = KiemTra::ngay($this->nhap('ngay')) ? $this->nhap('ngay') : date('Y-m-d');
        $cn_ds = PhamViDuLieu::chi_nhanh_duoc_dung();
        $cn = $this->nhap_so('chi_nhanh_id') ?: (int) ($cn_ds[0]['id'] ?? 0);
        if (!in_array($cn, array_map('intval', array_column($cn_ds, 'id')), true)) {
            $cn = (int) ($cn_ds[0]['id'] ?? 0);
        }
        $ct = CongTyHienTai::bat_buoc();
        $nv = CoSoDuLieu::lay_tat_ca(
            'SELECT n.id, n.ma, n.ho_ten, c.trang_thai, c.gio_tang_ca, c.ghi_chu FROM nhan_vien n LEFT JOIN cham_cong c ON c.nhan_vien_id = n.id AND c.cong_ty_id = n.cong_ty_id AND c.ngay = ?
              WHERE n.cong_ty_id = ? AND n.da_xoa = 0 AND n.dang_lam = 1 AND n.chi_nhanh_id = ? ORDER BY n.ma', [$ngay, $ct, $cn]
        );
        $this->hien('cham_cong/ds', ['tieu_de' => 'Chấm công', 'ngay' => $ngay, 'cn' => $cn, 'chi_nhanh' => $cn_ds, 'nv' => $nv, 'tt' => ChamCong::TRANG_THAI]);
    }

    public function luu(array $t): void
    {
        $ngay = $this->nhap('ngay');
        $cn = $this->nhap_so('chi_nhanh_id');
        $loi = [];
        if (!KiemTra::ngay($ngay)) {
            $loi[] = 'Ngày không hợp lệ.';
        } elseif ($ngay > date('Y-m-d')) {
            $loi[] = 'Không chấm công cho ngày trong tương lai.';
        }
        if (!in_array($cn, array_map('intval', array_column(PhamViDuLieu::chi_nhanh_duoc_dung(), 'id')), true)) {
            $loi[] = 'Chi nhánh không hợp lệ.';
        }
        $ct = CongTyHienTai::bat_buoc();
        $hop_le = $loi ? [] : array_map('intval', CoSoDuLieu::lay_tat_ca('SELECT id FROM nhan_vien WHERE cong_ty_id = ? AND da_xoa = 0 AND dang_lam = 1 AND chi_nhanh_id = ?', [$ct, $cn]) ? array_column(CoSoDuLieu::lay_tat_ca('SELECT id FROM nhan_vien WHERE cong_ty_id = ? AND da_xoa = 0 AND dang_lam = 1 AND chi_nhanh_id = ?', [$ct, $cn]), 'id') : []);
        $ghi = [];
        foreach ((array) ($_POST['nv'] ?? []) as $id => $d) {
            $id = (int) $id;
            if (!in_array($id, $hop_le, true)) {
                $loi[] = 'Có nhân viên không thuộc chi nhánh này.';
                continue;
            }
            $tt = (string) ($d['trang_thai'] ?? '');
            if ($tt === '') {
                $ghi[$id] = null;
                continue;
            }
            if (!isset(ChamCong::TRANG_THAI[$tt])) {
                $loi[] = 'Trạng thái chấm công không hợp lệ.';
                continue;
            }
            $gio = NhapDuLieu::chuan_so((string) ($d['gio_tang_ca'] ?? '0'));
            if ($gio === '' || !is_numeric($gio) || (float) $gio < 0 || (float) $gio > 16) {
                $loi[] = 'Giờ tăng ca phải từ 0 đến 16.';
                continue;
            }
            $ghi[$id] = [$tt, round((float) $gio, 2), mb_substr(trim((string) ($d['ghi_chu'] ?? '')), 0, 200) ?: null];
        }
        if ($loi) {
            $this->cu_xu_ly_loi(array_values(array_unique($loi)), '/cham-cong?ngay=' . urlencode($ngay) . '&chi_nhanh_id=' . $cn);
        }
        CoSoDuLieu::giao_dich(static function () use ($ghi, $ct, $ngay): void {
            foreach ($ghi as $id => $d) {
                if ($d === null) {
                    CoSoDuLieu::thuc_thi('DELETE FROM cham_cong WHERE cong_ty_id = ? AND nhan_vien_id = ? AND ngay = ?', [$ct, $id, $ngay]);
                } else {
                    CoSoDuLieu::thuc_thi('INSERT INTO cham_cong (cong_ty_id, nhan_vien_id, ngay, trang_thai, gio_tang_ca, ghi_chu, nguoi_tao_id) VALUES (?, ?, ?, ?, ?, ?, ?)
                        ON DUPLICATE KEY UPDATE trang_thai = VALUES(trang_thai), gio_tang_ca = VALUES(gio_tang_ca), ghi_chu = VALUES(ghi_chu), nguoi_tao_id = VALUES(nguoi_tao_id)', [$ct, $id, $ngay, $d[0], $d[1], $d[2], (int) XacThuc::nguoi_dung()['id']]);
                }
            }
        });
        NhatKy::ghi('cham_cong', 'cham_cong', null, null, ['ngay' => $ngay, 'so_nv' => count($ghi)]);
        Flash::thanh_cong('Đã lưu chấm công ngày ' . ngay($ngay) . '.');
        $this->chuyen_huong('/cham-cong?ngay=' . urlencode($ngay) . '&chi_nhanh_id=' . $cn);
    }
}

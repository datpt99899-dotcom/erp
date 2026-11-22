<?php
declare(strict_types=1);

/** Công nợ phải trả nhà cung cấp. Phát sinh = hóa đơn nhận hàng đã ghi sổ; đã trả = phiếu chi (trừ phiếu thu hoàn) thuộc nhóm nhà cung cấp. Quyền xem: phieu_thu_chi.xem. */
final class CongNoNccController extends Controller
{
    private const PHAT_SINH = '(SELECT COALESCE(SUM(h.tong_thanh_toan), 0) FROM hoa_don_nhan_hang h WHERE h.nha_cung_cap_id = dt.id AND h.cong_ty_id = dt.cong_ty_id AND h.da_ghi_so = 1 AND h.da_xoa = 0) - (SELECT COALESCE(SUM(t.tong_thanh_toan), 0) FROM tra_lai_hang_ncc t WHERE t.doi_tac_id = dt.id AND t.cong_ty_id = dt.cong_ty_id AND t.da_ghi_so = 1 AND t.da_xoa = 0) + COALESCE((SELECT SUM(IF(a.kieu = \'tang\', a.so_tien, -a.so_tien)) FROM dieu_chinh_cong_no a WHERE a.doi_tac_id = dt.id AND a.nhom_cong_no = \'nha_cung_cap\' AND a.cong_ty_id = dt.cong_ty_id AND a.da_ghi_so = 1 AND a.da_xoa = 0), 0)';
    private const DA_TRA = "(SELECT COALESCE(SUM(IF(p.loai = 'chi', p.so_tien_cong_no, -p.so_tien_cong_no)), 0) FROM phieu_thu_chi p WHERE p.doi_tac_id = dt.id AND p.nhom_cong_no = 'nha_cung_cap' AND p.cong_ty_id = dt.cong_ty_id AND p.da_ghi_so = 1 AND p.da_xoa = 0)";

    public function ds(array $t): void
    {
        $q = $this->nhap('q');
        $chi_no = $this->nhap('con_no') !== '0';
        [$pv, $pts] = PhamViDuLieu::dieu_kien('dt', null, ['nguoi_phu_trach_id', 'nguoi_tao_id']);
        $dk = ['dt.cong_ty_id = ?', 'dt.da_xoa = 0', 'dt.la_nha_cung_cap = 1', $pv];
        $ts = array_merge([CongTyHienTai::bat_buoc()], $pts);
        if ($q !== '') {
            $k = '%' . addcslashes($q, '%_\\') . '%';
            $dk[] = '(dt.ten LIKE ? OR dt.ma LIKE ?)';
            array_push($ts, $k, $k);
        }
        $dong = CoSoDuLieu::lay_tat_ca(
            'SELECT * FROM (SELECT dt.id, dt.ma, dt.ten, ' . self::PHAT_SINH . ' AS phat_sinh, ' . self::DA_TRA . ' AS da_tra, (' . self::PHAT_SINH . ' - ' . self::DA_TRA . ') AS con_no
               FROM doi_tac dt WHERE ' . implode(' AND ', $dk) . ') x WHERE ' . ($chi_no ? 'ABS(x.con_no) > 0.004' : 'x.phat_sinh <> 0 OR x.da_tra <> 0') . ' ORDER BY x.con_no DESC, x.ten LIMIT 500',
            $ts
        );
        $tong = ['phat_sinh' => 0.0, 'da_tra' => 0.0, 'con_no' => 0.0];
        foreach ($dong as $d) {
            foreach ($tong as $k => $_) {
                $tong[$k] += (float) $d[$k];
            }
        }
        if ($this->nhap('xuat') === '1') {
            $this->xuat_excel('phieu_thu_chi.xuat', 'cong_no_nha_cung_cap', 'Công nợ NCC', ['Mã', 'Nhà cung cấp', 'Phát sinh (nhận hàng)', 'Đã trả', 'Còn phải trả'],
                array_map(static fn(array $d): array => [$d['ma'], $d['ten'], (float) $d['phat_sinh'], (float) $d['da_tra'], (float) $d['con_no']], $dong));
        }
        $this->hien('cong_no_ncc/ds', ['tieu_de' => 'Công nợ nhà cung cấp', 'dong' => $dong, 'tong' => $tong, 'q' => $q, 'chi_no' => $chi_no]);
    }

    public function chi_tiet(array $t): void
    {
        $ncc = (new DoiTacMo())->tim_cho_man_hinh((int) $t['id'], 'nha_cung_cap') ?? $this->khong_tim_thay();
        $ct = CongTyHienTai::bat_buoc();
        [$pv, $pts] = PhamViDuLieu::dieu_kien('h', 'chi_nhanh_id', ['nguoi_tao_id']);
        $nhan = CoSoDuLieu::lay_tat_ca(
            "SELECT h.id, h.so, h.ngay, h.so_hoa_don_ncc, h.tong_thanh_toan, d.so AS so_don, d.id AS don_id
               FROM hoa_don_nhan_hang h JOIN don_dat_ncc d ON d.id = h.don_id AND d.cong_ty_id = h.cong_ty_id
              WHERE h.nha_cung_cap_id = ? AND h.cong_ty_id = ? AND h.da_xoa = 0 AND h.da_ghi_so = 1 AND $pv ORDER BY h.ngay DESC, h.id DESC LIMIT 300",
            array_merge([(int) $ncc['id'], $ct], $pts)
        );
        [$pv3, $pts3] = PhamViDuLieu::dieu_kien('t', 'chi_nhanh_id', ['nguoi_tao_id']);
        $tra_hang = CoSoDuLieu::lay_tat_ca(
            "SELECT t.id, t.so, t.ngay, t.tong_thanh_toan, d.so AS so_don, d.id AS don_id FROM tra_lai_hang_ncc t JOIN don_dat_ncc d ON d.id = t.don_id AND d.cong_ty_id = t.cong_ty_id
              WHERE t.doi_tac_id = ? AND t.cong_ty_id = ? AND t.da_xoa = 0 AND t.da_ghi_so = 1 AND $pv3 ORDER BY t.ngay DESC, t.id DESC LIMIT 300",
            array_merge([(int) $ncc['id'], $ct], $pts3)
        );
        $phieu = (new PhieuThuChiMo())->tim_kiem(['doi_tac' => (int) $ncc['id'], 'tt' => 'da_ghi', 'nhom' => 'nha_cung_cap'], 300, 0);
        [$pv2, $pts2] = PhamViDuLieu::dieu_kien('d', 'chi_nhanh_id', ['nguoi_phu_trach_id', 'nguoi_tao_id']);
        $don = CoSoDuLieu::lay_tat_ca(
            "SELECT d.id, d.so, d.ngay, d.trang_thai, d.ngay_den_han, d.tong_thanh_toan - d.tong_tra_lai AS tong_thanh_toan, d.tinh_trang_thanh_toan,
                    COALESCE((SELECT SUM(IF(p.loai = 'chi', p.so_tien_cong_no, -p.so_tien_cong_no)) FROM phieu_thu_chi p WHERE p.don_dat_ncc_id = d.id AND p.cong_ty_id = d.cong_ty_id AND p.da_ghi_so = 1 AND p.da_xoa = 0), 0) AS da_tra
               FROM don_dat_ncc d WHERE d.nha_cung_cap_id = ? AND d.cong_ty_id = ? AND d.da_xoa = 0 AND d.trang_thai IN ('dang_xu_ly','da_nhan_hang','hoan_tat') AND $pv2
              ORDER BY d.ngay DESC, d.id DESC LIMIT 300",
            array_merge([(int) $ncc['id'], $ct], $pts2)
        );
        $dc = (new DieuChinhCongNoMo())->tim_kiem(['doi_tac' => (int) $ncc['id'], 'nhom' => 'nha_cung_cap', 'tt' => 'da_ghi'], 300, 0);
        $this->hien('cong_no_ncc/chi_tiet', ['tieu_de' => 'Công nợ: ' . $ncc['ten'], 'dieu_chinh' => $dc, 'ncc' => $ncc, 'nhan' => $nhan, 'tra_hang' => $tra_hang, 'phieu' => $phieu, 'don' => $don]);
    }
}

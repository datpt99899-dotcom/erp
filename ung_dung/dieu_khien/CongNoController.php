<?php
declare(strict_types=1);

/** Công nợ phải thu của khách hàng. Quyền xem: phieu_thu_chi.xem. */
final class CongNoController extends Controller
{
    private const TRANG_THAI_PS = "'dang_xu_ly','da_san_xuat_xong','da_giao_hang','hoan_tat'";
    private const DIEU_CHINH = "COALESCE((SELECT SUM(IF(a.kieu = 'tang', a.so_tien, -a.so_tien)) FROM dieu_chinh_cong_no a WHERE a.doi_tac_id = dt.id AND a.nhom_cong_no = 'khach_hang' AND a.cong_ty_id = dt.cong_ty_id AND a.da_ghi_so = 1 AND a.da_xoa = 0), 0)";
    private const DA_THU_DON = "COALESCE((SELECT SUM(IF(p.loai = 'thu', p.so_tien_cong_no, -p.so_tien_cong_no)) FROM phieu_thu_chi p WHERE p.don_hang_id = d.id AND p.cong_ty_id = d.cong_ty_id AND p.da_ghi_so = 1 AND p.da_xoa = 0), 0)";

    /** Công nợ nhanh của một khách (hiện ngay khi chọn khách ở form đơn hàng). */
    public function nhanh(array $t): void
    {
        $id = $this->nhap_so('id');
        [$pv, $pts] = PhamViDuLieu::dieu_kien('dt', null, ['nguoi_phu_trach_id', 'nguoi_tao_id']);
        $ps = 'COALESCE((SELECT SUM(d.tong_thanh_toan - d.tong_tra_lai) FROM don_hang_khach d WHERE d.khach_hang_id = dt.id AND d.cong_ty_id = dt.cong_ty_id AND d.da_xoa = 0 AND d.trang_thai IN (' . self::TRANG_THAI_PS . ')), 0) + ' . self::DIEU_CHINH;
        $thu = "COALESCE((SELECT SUM(IF(p.loai = 'thu', p.so_tien_cong_no, -p.so_tien_cong_no)) FROM phieu_thu_chi p WHERE p.doi_tac_id = dt.id AND p.nhom_cong_no = 'khach_hang' AND p.cong_ty_id = dt.cong_ty_id AND p.da_ghi_so = 1 AND p.da_xoa = 0), 0)";
        $qh = 'COALESCE((SELECT SUM(d.tong_thanh_toan - d.tong_tra_lai - ' . self::DA_THU_DON . ') FROM don_hang_khach d WHERE d.khach_hang_id = dt.id AND d.cong_ty_id = dt.cong_ty_id AND d.da_xoa = 0 AND d.trang_thai IN (' . self::TRANG_THAI_PS . ') AND d.ngay_den_han < CURDATE() AND d.tinh_trang_thanh_toan <> \'du\'), 0)';
        $d = CoSoDuLieu::lay_mot("SELECT dt.han_muc_cong_no, ($ps - $thu) AS con_no, $qh AS qua_han FROM doi_tac dt WHERE dt.id = ? AND dt.cong_ty_id = ? AND dt.da_xoa = 0 AND dt.la_khach_hang = 1 AND $pv",
            array_merge([$id, CongTyHienTai::bat_buoc()], $pts));
        $this->json($d ? ['ok' => true, 'con_no' => round((float) $d['con_no'], 2), 'han_muc' => round((float) $d['han_muc_cong_no'], 2), 'qua_han' => round((float) $d['qua_han'], 2)] : ['ok' => false]);
    }

    public function ds(array $t): void
    {
        $q = $this->nhap('q');
        $chi_no = $this->nhap('con_no') !== '0';
        [$pv, $pts] = PhamViDuLieu::dieu_kien('dt', null, ['nguoi_phu_trach_id', 'nguoi_tao_id']);
        $dk = ['dt.cong_ty_id = ?', 'dt.da_xoa = 0', 'dt.la_khach_hang = 1', $pv];
        $ts = array_merge([CongTyHienTai::bat_buoc()], $pts);
        if ($q !== '') {
            $k = '%' . addcslashes($q, '%_\\') . '%';
            $dk[] = '(dt.ten LIKE ? OR dt.ma LIKE ?)';
            array_push($ts, $k, $k);
        }
        $ps = 'COALESCE((SELECT SUM(d.tong_thanh_toan - d.tong_tra_lai) FROM don_hang_khach d WHERE d.khach_hang_id = dt.id AND d.cong_ty_id = dt.cong_ty_id AND d.da_xoa = 0 AND d.trang_thai IN (' . self::TRANG_THAI_PS . ')), 0) + ' . self::DIEU_CHINH;
        $thu = "COALESCE((SELECT SUM(IF(p.loai = 'thu', p.so_tien_cong_no, -p.so_tien_cong_no)) FROM phieu_thu_chi p WHERE p.doi_tac_id = dt.id AND p.nhom_cong_no = 'khach_hang' AND p.cong_ty_id = dt.cong_ty_id AND p.da_ghi_so = 1 AND p.da_xoa = 0), 0)";
        $qh = 'COALESCE((SELECT SUM(d.tong_thanh_toan - d.tong_tra_lai - ' . self::DA_THU_DON . ') FROM don_hang_khach d WHERE d.khach_hang_id = dt.id AND d.cong_ty_id = dt.cong_ty_id AND d.da_xoa = 0 AND d.trang_thai IN (' . self::TRANG_THAI_PS . ') AND d.ngay_den_han < CURDATE() AND d.tinh_trang_thanh_toan <> \'du\'), 0)';
        $dong = CoSoDuLieu::lay_tat_ca(
            "SELECT * FROM (SELECT dt.id, dt.ma, dt.ten, dt.han_muc_cong_no, $ps AS phat_sinh, $thu AS da_thu, ($ps - $thu) AS con_no, $qh AS qua_han
               FROM doi_tac dt WHERE " . implode(' AND ', $dk) . ') x WHERE ' . ($chi_no ? 'x.con_no > 0.004 OR x.qua_han > 0.004' : 'x.phat_sinh <> 0 OR x.da_thu <> 0') . ' ORDER BY x.con_no DESC, x.ten LIMIT 500',
            $ts
        );
        $tong = ['phat_sinh' => 0.0, 'da_thu' => 0.0, 'con_no' => 0.0, 'qua_han' => 0.0];
        foreach ($dong as $d) {
            foreach ($tong as $k => $_) {
                $tong[$k] += (float) $d[$k];
            }
        }
        if ($this->nhap('xuat') === '1') {
            $this->xuat_excel('phieu_thu_chi.xuat', 'cong_no_khach_hang', 'Công nợ khách hàng', ['Mã', 'Khách hàng', 'Phát sinh', 'Đã thu', 'Còn nợ', 'Quá hạn', 'Hạn mức'],
                array_map(static fn(array $d): array => [$d['ma'], $d['ten'], (float) $d['phat_sinh'], (float) $d['da_thu'], (float) $d['con_no'], (float) $d['qua_han'], (float) $d['han_muc_cong_no']], $dong));
        }
        $this->hien('cong_no/ds', ['tieu_de' => 'Công nợ khách hàng', 'dong' => $dong, 'tong' => $tong, 'q' => $q, 'chi_no' => $chi_no]);
    }

    public function chi_tiet(array $t): void
    {
        $kh = (new DoiTacMo())->tim_cho_man_hinh((int) $t['id'], 'khach_hang') ?? $this->khong_tim_thay();
        $ct = CongTyHienTai::bat_buoc();
        [$pv, $pts] = PhamViDuLieu::dieu_kien('d', 'chi_nhanh_id', ['nguoi_phu_trach_id', 'nguoi_tao_id']);
        $don = CoSoDuLieu::lay_tat_ca(
            'SELECT d.id, d.so, d.ngay, d.trang_thai, d.ngay_den_han, d.tong_thanh_toan - d.tong_tra_lai AS tong_thanh_toan, d.tinh_trang_thanh_toan, ' . self::DA_THU_DON . ' AS da_thu
               FROM don_hang_khach d WHERE d.khach_hang_id = ? AND d.cong_ty_id = ? AND d.da_xoa = 0 AND d.trang_thai IN (' . self::TRANG_THAI_PS . ") AND $pv ORDER BY d.ngay DESC, d.id DESC LIMIT 300",
            array_merge([(int) $kh['id'], $ct], $pts)
        );
        $phieu = (new PhieuThuChiMo())->tim_kiem(['doi_tac' => (int) $kh['id'], 'tt' => 'da_ghi', 'nhom' => 'khach_hang'], 300, 0);
        $dc = (new DieuChinhCongNoMo())->tim_kiem(['doi_tac' => (int) $kh['id'], 'nhom' => 'khach_hang', 'tt' => 'da_ghi'], 300, 0);
        $this->hien('cong_no/chi_tiet', ['tieu_de' => 'Công nợ: ' . $kh['ten'], 'kh' => $kh, 'dieu_chinh' => $dc, 'don' => $don, 'phieu' => $phieu]);
    }
}

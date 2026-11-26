<?php
declare(strict_types=1);

final class BangDieuKhienController extends Controller
{
    public function index(array $t): void
    {
        $ct = CongTyHienTai::bat_buoc();
        $dem = static fn(string $sql): int => (int) CoSoDuLieu::lay_gia_tri($sql, [$ct]);
        $goi = CoSoDuLieu::lay_mot('SELECT g.* FROM cong_ty c LEFT JOIN goi_dich_vu g ON g.id = c.goi_id WHERE c.id = ?', [$ct]);
        $thong_bao = CoSoDuLieu::lay_tat_ca(
            'SELECT tieu_de, noi_dung FROM thong_bao_he_thong
              WHERE dang_hoat_dong = 1 AND da_xoa = 0 AND CURDATE() BETWEEN tu_ngay AND den_ngay AND (cong_ty_id IS NULL OR cong_ty_id = ?)
              ORDER BY id DESC LIMIT 5',
            [$ct]
        );
        $nd = XacThuc::nguoi_dung();
        $con_lai = !empty($nd['ngay_het_han']) ? (int) floor((strtotime((string) $nd['ngay_het_han']) - strtotime(date('Y-m-d'))) / 86400) : null;
        $this->hien('bang_dieu_khien/index', [
            'so_lieu' => $this->so_lieu($ct),
            'tieu_de' => 'Bảng điều khiển',
            'so_nguoi_dung' => $dem('SELECT COUNT(*) FROM nguoi_dung WHERE cong_ty_id = ? AND da_xoa = 0 AND dang_hoat_dong = 1'),
            'so_vai_tro' => $dem('SELECT COUNT(*) FROM vai_tro WHERE cong_ty_id = ? AND da_xoa = 0'),
            'so_chi_nhanh' => $dem('SELECT COUNT(*) FROM chi_nhanh WHERE cong_ty_id = ? AND da_xoa = 0 AND dang_hoat_dong = 1'),
            'goi' => $goi, 'thong_bao_he_thong' => $thong_bao, 'con_lai' => $con_lai,
            'nhac_dong_thang' => $this->nhac_dong_thang(),
            'cong_viec_qua_han' => XacThuc::co_quyen('cong_viec.xem') ? CongViecMo::dem_qua_han_cua_toi() : 0,
        ]);
    }

    /** Nhắc đóng tháng khi tháng trước chưa đóng và người xem có quyền đóng. */
    private function nhac_dong_thang(): ?string
    {
        if (!XacThuc::co_quyen('ky_khoa_so.dong')) {
            return null;
        }
        [$nam, $thang] = DongThangController::thang_ke_tiep();
        return sprintf('%04d-%02d-01', $nam, $thang) < date('Y-m-01') ? sprintf('%02d/%d', $thang, $nam) : null;
    }

    /** Số liệu kinh doanh theo quyền và phạm vi dữ liệu của người đang xem. Mục nào không có quyền thì không có khóa. */
    private function so_lieu(int $ct): array
    {
        $kq = [];
        $dau_thang = date('Y-m-01');
        $ps_don = ['dang_xu_ly', 'da_san_xuat_xong', 'da_giao_hang', 'hoan_tat'];
        $in = "'" . implode("','", $ps_don) . "'";
        if (XacThuc::co_quyen('don_hang_khach.xem')) {
            [$pv, $pts] = PhamViDuLieu::dieu_kien('d', 'chi_nhanh_id', ['nguoi_phu_trach_id', 'nguoi_tao_id']);
            $r = CoSoDuLieu::lay_mot(
                "SELECT COALESCE(SUM(IF(d.ngay >= ? AND d.trang_thai <> 'nhap', d.tong_thanh_toan - d.tong_tra_lai, 0)), 0) AS doanh_thu, COUNT(CASE WHEN d.trang_thai = 'nhap' THEN 1 END) AS nhap,
                        COUNT(CASE WHEN d.trang_thai IN ('dang_xu_ly','da_san_xuat_xong') AND d.tinh_trang_giao <> 'du' THEN 1 END) AS cho_giao
                   FROM don_hang_khach d WHERE d.cong_ty_id = ? AND d.da_xoa = 0 AND d.trang_thai <> 'da_huy' AND $pv", array_merge([$dau_thang, $ct], $pts)
            );
            $kq['doanh_thu_thang'] = (float) $r['doanh_thu'];
            $kq['don_nhap'] = (int) $r['nhap'];
            $kq['don_cho_giao'] = (int) $r['cho_giao'];
            $kq['thang'] = [];
            foreach (CoSoDuLieu::lay_tat_ca(
                "SELECT DATE_FORMAT(d.ngay, '%Y-%m') AS thang, SUM(d.tong_thanh_toan - d.tong_tra_lai) AS tien FROM don_hang_khach d
                  WHERE d.cong_ty_id = ? AND d.da_xoa = 0 AND d.trang_thai IN ($in) AND d.ngay >= DATE_SUB(?, INTERVAL 11 MONTH) AND $pv GROUP BY thang",
                array_merge([$ct, $dau_thang], $pts)
            ) as $m) {
                $kq['thang'][$m['thang']] = (float) $m['tien'];
            }
        }
        if (XacThuc::co_quyen('phieu_thu_chi.xem')) {
            [$pv, $pts] = PhamViDuLieu::dieu_kien('d', 'chi_nhanh_id', ['nguoi_phu_trach_id', 'nguoi_tao_id']);
            $r = CoSoDuLieu::lay_mot(
                "SELECT COALESCE(SUM(d.tong_thanh_toan - d.tong_tra_lai - COALESCE((SELECT SUM(IF(p.loai = 'thu', p.so_tien_cong_no, -p.so_tien_cong_no)) FROM phieu_thu_chi p WHERE p.don_hang_id = d.id AND p.cong_ty_id = d.cong_ty_id AND p.da_ghi_so = 1 AND p.da_xoa = 0), 0)), 0) AS phai_thu,
                        COALESCE(SUM(IF(d.ngay_den_han < CURDATE() AND d.tinh_trang_thanh_toan <> 'du', d.tong_thanh_toan - d.tong_tra_lai - COALESCE((SELECT SUM(IF(p.loai = 'thu', p.so_tien_cong_no, -p.so_tien_cong_no)) FROM phieu_thu_chi p WHERE p.don_hang_id = d.id AND p.cong_ty_id = d.cong_ty_id AND p.da_ghi_so = 1 AND p.da_xoa = 0), 0), 0)), 0) AS qua_han
                   FROM don_hang_khach d WHERE d.cong_ty_id = ? AND d.da_xoa = 0 AND d.trang_thai IN ($in) AND $pv", array_merge([$ct], $pts)
            );
            [$pv, $pts] = PhamViDuLieu::dieu_kien('a', 'chi_nhanh_id', ['nguoi_tao_id']);
            $dc_kh = (float) CoSoDuLieu::lay_gia_tri("SELECT COALESCE(SUM(IF(a.kieu = 'tang', a.so_tien, -a.so_tien)), 0) FROM dieu_chinh_cong_no a WHERE a.cong_ty_id = ? AND a.nhom_cong_no = 'khach_hang' AND a.da_ghi_so = 1 AND a.da_xoa = 0 AND " . $pv, array_merge([$ct], $pts));
            $kq['phai_thu'] = (float) $r['phai_thu'] + $dc_kh;
            $kq['phai_thu_qua_han'] = (float) $r['qua_han'];
            [$pv, $pts] = PhamViDuLieu::dieu_kien('h', 'chi_nhanh_id', ['nguoi_tao_id']);
            $ps = (float) CoSoDuLieu::lay_gia_tri('SELECT COALESCE(SUM(h.tong_thanh_toan), 0) FROM hoa_don_nhan_hang h WHERE h.cong_ty_id = ? AND h.da_xoa = 0 AND h.da_ghi_so = 1 AND ' . $pv, array_merge([$ct], $pts));
            [$pv, $pts] = PhamViDuLieu::dieu_kien('p', 'chi_nhanh_id', ['nguoi_tao_id']);
            $tra = (float) CoSoDuLieu::lay_gia_tri("SELECT COALESCE(SUM(IF(p.loai = 'chi', p.so_tien_cong_no, -p.so_tien_cong_no)), 0) FROM phieu_thu_chi p WHERE p.cong_ty_id = ? AND p.nhom_cong_no = 'nha_cung_cap' AND p.doi_tac_id IS NOT NULL AND p.da_ghi_so = 1 AND p.da_xoa = 0 AND " . $pv, array_merge([$ct], $pts));
            [$pv, $pts] = PhamViDuLieu::dieu_kien('t', 'chi_nhanh_id', ['nguoi_tao_id']);
            $tl = (float) CoSoDuLieu::lay_gia_tri('SELECT COALESCE(SUM(t.tong_thanh_toan), 0) FROM tra_lai_hang_ncc t WHERE t.cong_ty_id = ? AND t.da_xoa = 0 AND t.da_ghi_so = 1 AND ' . $pv, array_merge([$ct], $pts));
            [$pv, $pts] = PhamViDuLieu::dieu_kien('a', 'chi_nhanh_id', ['nguoi_tao_id']);
            $dc_ncc = (float) CoSoDuLieu::lay_gia_tri("SELECT COALESCE(SUM(IF(a.kieu = 'tang', a.so_tien, -a.so_tien)), 0) FROM dieu_chinh_cong_no a WHERE a.cong_ty_id = ? AND a.nhom_cong_no = 'nha_cung_cap' AND a.da_ghi_so = 1 AND a.da_xoa = 0 AND " . $pv, array_merge([$ct], $pts));
            $kq['phai_tra'] = round($ps - $tl - $tra + $dc_ncc, 2);
            $kq['quy'] = (new PhieuThuChiMo())->cac_quy();
        }
        if (XacThuc::co_quyen('don_hang_khach.xem')) {
            [$pv, $pts] = PhamViDuLieu::dieu_kien('d', 'chi_nhanh_id', ['nguoi_phu_trach_id', 'nguoi_tao_id']);
            $kq['top_khach'] = CoSoDuLieu::lay_tat_ca(
                "SELECT kh.id, kh.ten, SUM(d.tong_thanh_toan - d.tong_tra_lai) AS tien FROM don_hang_khach d JOIN doi_tac kh ON kh.id = d.khach_hang_id AND kh.cong_ty_id = d.cong_ty_id
                  WHERE d.cong_ty_id = ? AND d.da_xoa = 0 AND d.trang_thai IN ($in) AND d.ngay >= ? AND $pv GROUP BY kh.id, kh.ten ORDER BY tien DESC LIMIT 5",
                array_merge([$ct, $dau_thang], $pts)
            );
            $kq['doanh_thu_nhom'] = CoSoDuLieu::lay_tat_ca(
                "SELECT COALESCE(n.ten, 'Chưa phân nhóm') AS ten, SUM(l.thanh_tien) AS tien FROM don_hang_khach_dong l JOIN don_hang_khach d ON d.id = l.don_hang_id AND d.cong_ty_id = l.cong_ty_id
                   JOIN mat_hang m ON m.id = l.mat_hang_id AND m.cong_ty_id = l.cong_ty_id LEFT JOIN nhom_mat_hang n ON n.id = m.nhom_id AND n.cong_ty_id = m.cong_ty_id
                  WHERE d.cong_ty_id = ? AND d.da_xoa = 0 AND d.trang_thai IN ($in) AND d.ngay >= ? AND $pv GROUP BY n.id, n.ten ORDER BY tien DESC",
                array_merge([$ct, $dau_thang], $pts)
            );
            $kq['top_hang'] = CoSoDuLieu::lay_tat_ca(
                "SELECT m.id, m.ten, SUM(l.thanh_tien) AS tien, SUM(l.so_luong) AS sl FROM don_hang_khach_dong l JOIN don_hang_khach d ON d.id = l.don_hang_id AND d.cong_ty_id = l.cong_ty_id
                   JOIN mat_hang m ON m.id = l.mat_hang_id AND m.cong_ty_id = l.cong_ty_id
                  WHERE d.cong_ty_id = ? AND d.da_xoa = 0 AND d.trang_thai IN ($in) AND d.ngay >= ? AND $pv GROUP BY m.id, m.ten ORDER BY tien DESC LIMIT 5",
                array_merge([$ct, $dau_thang], $pts)
            );
            $kq['don_qua_han'] = CoSoDuLieu::lay_tat_ca(
                "SELECT x.* FROM (SELECT d.id, d.so, kh.ten, d.ngay_den_han, d.tong_thanh_toan - d.tong_tra_lai - COALESCE((SELECT SUM(IF(p.loai = 'thu', p.so_tien_cong_no, -p.so_tien_cong_no)) FROM phieu_thu_chi p WHERE p.don_hang_id = d.id AND p.cong_ty_id = d.cong_ty_id AND p.da_ghi_so = 1 AND p.da_xoa = 0), 0) AS con
                   FROM don_hang_khach d JOIN doi_tac kh ON kh.id = d.khach_hang_id AND kh.cong_ty_id = d.cong_ty_id
                  WHERE d.cong_ty_id = ? AND d.da_xoa = 0 AND d.trang_thai IN ($in) AND d.ngay_den_han < CURDATE() AND $pv) x WHERE x.con > 0.004 ORDER BY x.ngay_den_han LIMIT 5",
                array_merge([$ct], $pts)
            );
        }
        if (XacThuc::co_quyen('phieu_thu_chi.xem')) {
            [$pv, $pts] = PhamViDuLieu::dieu_kien('p', 'chi_nhanh_id', ['nguoi_tao_id']);
            $kq['thu_chi'] = [];
            foreach (CoSoDuLieu::lay_tat_ca(
                "SELECT DATE_FORMAT(p.ngay, '%Y-%m') AS thang, SUM(IF(p.loai = 'thu', p.so_tien, 0)) AS thu, SUM(IF(p.loai = 'chi', p.so_tien, 0)) AS chi FROM phieu_thu_chi p
                  WHERE p.cong_ty_id = ? AND p.da_xoa = 0 AND p.da_ghi_so = 1 AND p.ngay >= DATE_SUB(?, INTERVAL 11 MONTH) AND $pv GROUP BY thang",
                array_merge([$ct, $dau_thang], $pts)
            ) as $m) {
                $kq['thu_chi'][$m['thang']] = [(float) $m['thu'], (float) $m['chi']];
            }
        }
        if (XacThuc::co_quyen('don_dat_ncc.xem')) {
            [$pv, $pts] = PhamViDuLieu::dieu_kien('d', 'chi_nhanh_id', ['nguoi_phu_trach_id', 'nguoi_tao_id']);
            $kq['don_ncc_cho_nhan'] = (int) CoSoDuLieu::lay_gia_tri("SELECT COUNT(*) FROM don_dat_ncc d WHERE d.cong_ty_id = ? AND d.da_xoa = 0 AND d.trang_thai = 'dang_xu_ly' AND $pv", array_merge([$ct], $pts));
        }
        if (XacThuc::co_quyen('phieu_kho.xem') && XacThuc::co_quyen('bao_cao_gia_von.xem')) {
            // Giá trị tồn theo nhóm hàng (có giá vốn nên cần quyền xem giá vốn)
            $kq['ton_nhom'] = CoSoDuLieu::lay_tat_ca(
                'SELECT COALESCE(n.ten, \'Chưa phân nhóm\') AS ten, SUM(tk.so_luong * tk.gia_von) AS tien FROM ton_kho tk JOIN mat_hang m ON m.id = tk.mat_hang_id AND m.cong_ty_id = tk.cong_ty_id
                   LEFT JOIN nhom_mat_hang n ON n.id = m.nhom_id AND n.cong_ty_id = m.cong_ty_id
                  WHERE tk.cong_ty_id = ? AND m.da_xoa = 0 GROUP BY n.id, n.ten HAVING tien > 0 ORDER BY tien DESC', [$ct]
            );
        }
        if (XacThuc::co_quyen('phieu_kho.xem')) {
            $kq['sap_het'] = CoSoDuLieu::lay_tat_ca(
                "SELECT * FROM (SELECT m.id, m.ma, m.ten, m.ton_toi_thieu, COALESCE(SUM(tk.so_luong), 0) AS ton FROM mat_hang m LEFT JOIN ton_kho tk ON tk.mat_hang_id = m.id AND tk.cong_ty_id = m.cong_ty_id
                  WHERE m.cong_ty_id = ? AND m.da_xoa = 0 AND m.dang_hoat_dong = 1 AND m.loai = 'hang_hoa' AND m.ton_toi_thieu > 0 GROUP BY m.id, m.ma, m.ten, m.ton_toi_thieu) x
                  WHERE x.ton < x.ton_toi_thieu ORDER BY (x.ton / x.ton_toi_thieu) LIMIT 8", [$ct]
            );
        }
        return $kq;
    }
}

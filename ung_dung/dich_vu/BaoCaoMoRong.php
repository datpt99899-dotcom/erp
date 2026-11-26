<?php
declare(strict_types=1);

/** Các báo cáo bổ sung cho BaoCaoController (dùng chung khung bảng: tieu_de, cot, dong, tong, loc, ghi_chu). */
trait BaoCaoMoRong
{
    private function so_quy(string $tu, string $den): array
    {
        $ct = CongTyHienTai::bat_buoc();
        [$pv, $pts] = PhamViDuLieu::dieu_kien('p', 'chi_nhanh_id', ['nguoi_tao_id']);
        $r = CoSoDuLieu::lay_tat_ca(
            "SELECT q.ma, q.ten, q.so_du_dau,
                    COALESCE(SUM(IF(p.ngay < ?, IF(p.loai = 'thu', p.so_tien, -p.so_tien), 0)), 0) AS truoc,
                    COALESCE(SUM(IF(p.ngay BETWEEN ? AND ? AND p.loai = 'thu', p.so_tien, 0)), 0) AS thu,
                    COALESCE(SUM(IF(p.ngay BETWEEN ? AND ? AND p.loai = 'chi', p.so_tien, 0)), 0) AS chi
               FROM tai_khoan_quy q LEFT JOIN phieu_thu_chi p ON p.tai_khoan_id = q.id AND p.cong_ty_id = q.cong_ty_id AND p.da_ghi_so = 1 AND p.da_xoa = 0 AND p.ngay <= ? AND $pv
              WHERE q.cong_ty_id = ? AND q.da_xoa = 0 GROUP BY q.id, q.ma, q.ten, q.so_du_dau ORDER BY q.ten",
            array_merge([$tu, $tu, $den, $tu, $den, $den], $pts, [$ct])
        );
        $cot = [['Tài khoản quỹ', 'ct'], ['Mã', 'ct'], ['Số dư đầu kỳ', 'tien'], ['Thu trong kỳ', 'tien'], ['Chi trong kỳ', 'tien'], ['Số dư cuối kỳ', 'tien']];
        $dong = array_map(static function (array $x): array {
            $dau = (float) $x['so_du_dau'] + (float) $x['truoc'];
            return [$x['ten'], $x['ma'], $dau, (float) $x['thu'], (float) $x['chi'], $dau + (float) $x['thu'] - (float) $x['chi']];
        }, $r);
        return ['tieu_de' => 'Sổ quỹ tổng hợp', 'cot' => $cot, 'dong' => $dong, 'tong' => $this->tong($cot, $dong), 'loc' => ['ky'], 'ghi_chu' => 'Chỉ tính phiếu thu, phiếu chi đã ghi sổ. Số dư đầu kỳ = số dư đầu của quỹ + thu − chi trước ngày bắt đầu kỳ.'];
    }

    private function thu_chi_ly_do(string $tu, string $den): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('p', 'chi_nhanh_id', ['nguoi_tao_id']);
        $r = CoSoDuLieu::lay_tat_ca(
            "SELECT COALESCE(l.ten, '(Không chọn lý do)') AS ten, SUM(IF(p.loai = 'thu', p.so_tien, 0)) AS thu, SUM(IF(p.loai = 'chi', p.so_tien, 0)) AS chi, COUNT(*) AS so
               FROM phieu_thu_chi p LEFT JOIN ly_do_thu_chi l ON l.id = p.ly_do_id AND l.cong_ty_id = p.cong_ty_id
              WHERE p.cong_ty_id = ? AND p.da_xoa = 0 AND p.da_ghi_so = 1 AND p.ngay BETWEEN ? AND ? AND $pv
              GROUP BY l.id, l.ten ORDER BY (SUM(IF(p.loai = 'thu', p.so_tien, 0)) + SUM(IF(p.loai = 'chi', p.so_tien, 0))) DESC",
            array_merge([CongTyHienTai::bat_buoc(), $tu, $den], $pts)
        );
        $cot = [['Lý do', 'ct'], ['Số phiếu', 'so'], ['Thu', 'tien'], ['Chi', 'tien'], ['Thu − chi', 'tien']];
        $dong = array_map(static fn(array $x): array => [$x['ten'], (float) $x['so'], (float) $x['thu'], (float) $x['chi'], (float) $x['thu'] - (float) $x['chi']], $r);
        return ['tieu_de' => 'Thu, chi theo lý do', 'cot' => $cot, 'dong' => $dong, 'tong' => $this->tong($cot, $dong), 'loc' => ['ky'], 'ghi_chu' => 'Phiếu thu, phiếu chi đã ghi sổ trong kỳ, nhóm theo lý do.'];
    }

    private function doanh_thu_thang(string $tu, string $den): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('d', 'chi_nhanh_id', ['nguoi_phu_trach_id', 'nguoi_tao_id']);
        $r = CoSoDuLieu::lay_tat_ca(
            "SELECT DATE_FORMAT(d.ngay, '%Y-%m') AS thang, COUNT(*) AS so_don, SUM(d.tong_thanh_toan) AS tt, SUM(d.tong_tra_lai) AS tra
               FROM don_hang_khach d WHERE d.cong_ty_id = ? AND d.da_xoa = 0 AND d.trang_thai NOT IN ('nhap', 'da_huy') AND d.ngay BETWEEN ? AND ? AND $pv
              GROUP BY thang ORDER BY thang",
            array_merge([CongTyHienTai::bat_buoc(), $tu, $den], $pts)
        );
        $cot = [['Tháng', 'ct'], ['Số đơn', 'so'], ['Tổng thanh toán', 'tien'], ['Hàng trả lại', 'tien'], ['Doanh thu thực', 'tien'], ['So với tháng trước %', 'ty_le']];
        $dong = [];
        $truoc = null;
        foreach ($r as $x) {
            $dt = (float) $x['tt'] - (float) $x['tra'];
            [$n, $m] = explode('-', $x['thang']);
            $dong[] = [$m . '/' . $n, (float) $x['so_don'], (float) $x['tt'], (float) $x['tra'], $dt, $truoc !== null && $truoc > 0 ? round(($dt - $truoc) / $truoc * 100, 1) : 0.0];
            $truoc = $dt;
        }
        $tong = $this->tong($cot, $dong);
        if ($tong) {
            $tong[5] = '';
        }
        return ['tieu_de' => 'Doanh thu theo tháng', 'cot' => $cot, 'dong' => $dong, 'tong' => $tong, 'loc' => ['ky'], 'ghi_chu' => 'Đơn đã xác nhận theo ngày đơn. Cột cuối là mức tăng, giảm doanh thu thực so với tháng liền trước trong bảng.'];
    }

    private function doanh_thu_nhan_vien(string $tu, string $den): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('d', 'chi_nhanh_id', ['nguoi_phu_trach_id', 'nguoi_tao_id']);
        $r = CoSoDuLieu::lay_tat_ca(
            "SELECT COALESCE(n.ho_ten, '(Chưa giao người phụ trách)') AS ten, COUNT(*) AS so_don, SUM(d.tong_thanh_toan) AS tt, SUM(d.tong_tra_lai) AS tra
               FROM don_hang_khach d LEFT JOIN nguoi_dung n ON n.id = d.nguoi_phu_trach_id AND n.cong_ty_id = d.cong_ty_id
              WHERE d.cong_ty_id = ? AND d.da_xoa = 0 AND d.trang_thai NOT IN ('nhap', 'da_huy') AND d.ngay BETWEEN ? AND ? AND $pv
              GROUP BY n.id, n.ho_ten ORDER BY (SUM(d.tong_thanh_toan) - SUM(d.tong_tra_lai)) DESC",
            array_merge([CongTyHienTai::bat_buoc(), $tu, $den], $pts)
        );
        $cot = [['Người phụ trách', 'ct'], ['Số đơn', 'so'], ['Tổng thanh toán', 'tien'], ['Hàng trả lại', 'tien'], ['Doanh thu thực', 'tien'], ['Bình quân / đơn', 'tien']];
        $dong = array_map(static fn(array $x): array => [$x['ten'], (float) $x['so_don'], (float) $x['tt'], (float) $x['tra'], (float) $x['tt'] - (float) $x['tra'], (float) $x['so_don'] > 0 ? round(((float) $x['tt'] - (float) $x['tra']) / (float) $x['so_don'], 0) : 0.0], $r);
        $tong = $this->tong($cot, $dong);
        if ($tong) {
            $tong[5] = $tong[1] > 0 ? round($tong[4] / $tong[1], 0) : 0.0;
        }
        return ['tieu_de' => 'Doanh thu theo người phụ trách', 'cot' => $cot, 'dong' => $dong, 'tong' => $tong, 'loc' => ['ky'], 'ghi_chu' => 'Đơn đã xác nhận trong kỳ, nhóm theo người phụ trách đơn.'];
    }

    private function mua_hang_ncc(string $tu, string $den): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('d', 'chi_nhanh_id', ['nguoi_phu_trach_id', 'nguoi_tao_id']);
        $r = CoSoDuLieu::lay_tat_ca(
            "SELECT n.ma, n.ten, COUNT(*) AS so_don, SUM(d.tong_tien_hang) AS tien_hang, SUM(d.tong_thue) AS thue, SUM(d.tong_thanh_toan) AS tt, SUM(d.tong_tra_lai) AS tra
               FROM don_dat_ncc d JOIN doi_tac n ON n.id = d.nha_cung_cap_id AND n.cong_ty_id = d.cong_ty_id
              WHERE d.cong_ty_id = ? AND d.da_xoa = 0 AND d.trang_thai NOT IN ('nhap', 'da_huy') AND d.ngay BETWEEN ? AND ? AND $pv
              GROUP BY n.id, n.ma, n.ten ORDER BY (SUM(d.tong_thanh_toan) - SUM(d.tong_tra_lai)) DESC LIMIT 1000",
            array_merge([CongTyHienTai::bat_buoc(), $tu, $den], $pts)
        );
        $cot = [['Nhà cung cấp', 'ct'], ['Mã', 'ct'], ['Số đơn', 'so'], ['Tiền hàng', 'tien'], ['Thuế GTGT', 'tien'], ['Tổng thanh toán', 'tien'], ['Hàng trả lại', 'tien'], ['Giá trị mua thực', 'tien']];
        $dong = array_map(static fn(array $x): array => [$x['ten'], $x['ma'], (float) $x['so_don'], (float) $x['tien_hang'], (float) $x['thue'], (float) $x['tt'], (float) $x['tra'], (float) $x['tt'] - (float) $x['tra']], $r);
        return ['tieu_de' => 'Mua hàng theo nhà cung cấp', 'cot' => $cot, 'dong' => $dong, 'tong' => $this->tong($cot, $dong), 'loc' => ['ky'], 'ghi_chu' => 'Đơn đặt nhà cung cấp đã xác nhận trong kỳ (không tính nháp, hủy).'];
    }

    private function chenh_lech_ty_gia(string $tu, string $den): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('p', 'chi_nhanh_id', ['nguoi_tao_id']);
        $r = CoSoDuLieu::lay_tat_ca(
            "SELECT p.so, p.ngay, p.loai, t.ma AS tien_te, p.so_tien_ngoai_te, p.ty_gia, p.so_tien, p.so_tien_cong_no, COALESCE(d.so, dn.so) AS so_don
               FROM phieu_thu_chi p JOIN tien_te t ON t.id = p.tien_te_id AND t.cong_ty_id = p.cong_ty_id
               LEFT JOIN don_hang_khach d ON d.id = p.don_hang_id AND d.cong_ty_id = p.cong_ty_id LEFT JOIN don_dat_ncc dn ON dn.id = p.don_dat_ncc_id AND dn.cong_ty_id = p.cong_ty_id
              WHERE p.cong_ty_id = ? AND p.da_xoa = 0 AND p.da_ghi_so = 1 AND p.tien_te_id IS NOT NULL AND p.ngay BETWEEN ? AND ? AND $pv ORDER BY p.ngay, p.id",
            array_merge([CongTyHienTai::bat_buoc(), $tu, $den], $pts)
        );
        $cot = [['Phiếu', 'ct'], ['Ngày', 'ct'], ['Đơn', 'ct'], ['Tiền tệ', 'ct'], ['Số ngoại tệ', 'sl'], ['Tỷ giá', 'tien'], ['VND thực', 'tien'], ['VND ghi công nợ', 'tien'], ['Lãi (+) / lỗ (−)', 'tien']];
        $dong = array_map(static function (array $x): array {
            $cl = (float) $x['so_tien'] - (float) $x['so_tien_cong_no'];
            return [$x['so'], ngay($x['ngay']), (string) $x['so_don'], $x['tien_te'], (float) $x['so_tien_ngoai_te'], (float) $x['ty_gia'], (float) $x['so_tien'], (float) $x['so_tien_cong_no'], $x['loai'] === 'thu' ? $cl : -$cl];
        }, $r);
        $tong = $this->tong($cot, $dong);
        if ($tong) {
            $tong[4] = $tong[5] = '';
        }
        return ['tieu_de' => 'Chênh lệch tỷ giá khi thu, chi', 'cot' => $cot, 'dong' => $dong, 'tong' => $tong, 'loc' => ['ky'], 'ghi_chu' => 'Phiếu thu, chi bằng ngoại tệ đã ghi sổ. Thu: VND thực lớn hơn công nợ là lãi. Chi: VND thực nhỏ hơn công nợ là lãi.'];
    }

    private function ket_qua_kinh_doanh(string $tu, string $den): array
    {
        $lg = $this->lai_gop($tu, $den);
        $dt = (float) ($lg['tong'][4] ?? 0);
        $gv = (float) ($lg['tong'][5] ?? 0);
        [$pv, $pts] = PhamViDuLieu::dieu_kien('p', 'chi_nhanh_id', ['nguoi_tao_id']);
        $pc = CoSoDuLieu::lay_tat_ca(
            "SELECT l.nhom, l.loai, l.ten, SUM(p.so_tien) AS tien FROM phieu_thu_chi p JOIN ly_do_thu_chi l ON l.id = p.ly_do_id AND l.cong_ty_id = p.cong_ty_id
              WHERE p.cong_ty_id = ? AND p.da_xoa = 0 AND p.da_ghi_so = 1 AND p.ngay BETWEEN ? AND ? AND l.nhom IN ('khac', 'tra_luong') AND $pv
              GROUP BY l.id, l.nhom, l.loai, l.ten ORDER BY l.ten",
            array_merge([CongTyHienTai::bat_buoc(), $tu, $den], $pts)
        );
        $dong = [['Doanh thu bán hàng thuần (chưa thuế, đã trừ hàng trả lại)', $dt], ['Giá vốn hàng bán', -$gv], ['LÃI GỘP', $dt - $gv]];
        $chi = 0.0;
        $thu = 0.0;
        foreach ($pc as $x) {
            if ($x['loai'] === 'chi') {
                $chi += (float) $x['tien'];
                $dong[] = ['   Chi phí: ' . $x['ten'], -(float) $x['tien']];
            } else {
                $thu += (float) $x['tien'];
                $dong[] = ['   Thu nhập khác: ' . $x['ten'], (float) $x['tien']];
            }
        }
        $lntt = $dt - $gv - $chi + $thu;
        $suat = (float) CaiDatCongTy::lay('thue_suat_tndn');
        $thue = $lntt > 0 ? round($lntt * $suat / 100, 2) : 0.0;
        $dong[] = ['LÃI (LỖ) TRƯỚC THUẾ THU NHẬP DOANH NGHIỆP', $lntt];
        $dong[] = ['   Thuế TNDN tạm tính (' . rtrim(rtrim(number_format($suat, 2, ',', ''), '0'), ',') . '% trên lãi trước thuế; lỗ thì không tính)', -$thue];
        $dong[] = ['LỢI NHUẬN SAU THUẾ', $lntt - $thue];
        $cot = [['Chỉ tiêu', 'ct'], ['Số tiền', 'tien']];
        return ['tieu_de' => 'Kết quả kinh doanh', 'cot' => $cot, 'dong' => $dong, 'tong' => [], 'loc' => ['ky'], 'ghi_chu' => 'Quản trị, không thay thế báo cáo tài chính. Thuế TNDN là số tạm tính trên kỳ đang xem theo thuế suất ở Cài đặt công ty, chưa điều chỉnh chi phí không được trừ, ưu đãi hay chuyển lỗ; quyết toán thuế theo năm. Chi phí và thu nhập khác lấy từ phiếu chi, phiếu thu đã ghi sổ có lý do thuộc nhóm "Chi khác", "Trả lương" hoặc "Thu khác"; tiền trả nhà cung cấp và nộp thuế không phải chi phí.'];
    }

    private function nhat_ky_chung(string $tu, string $den): array
    {
        HachToan::dong_bo();
        $r = CoSoDuLieu::lay_tat_ca(
            "SELECT b.ngay, b.so, COALESCE(NULLIF(d.dien_giai, ''), b.dien_giai) AS dg, t.ma, t.ten, d.no, d.co FROM but_toan b JOIN but_toan_dong d ON d.but_toan_id = b.id
               JOIN tai_khoan_ke_toan t ON t.id = d.tai_khoan_id WHERE b.cong_ty_id = ? AND b.ngay BETWEEN ? AND ? ORDER BY b.ngay, b.id, d.id LIMIT 5000",
            [CongTyHienTai::bat_buoc(), $tu, $den]
        );
        $cot = [['Ngày', 'ct'], ['Số bút toán', 'ct'], ['Diễn giải', 'ct'], ['Tài khoản', 'ct'], ['Nợ', 'tien'], ['Có', 'tien']];
        $dong = array_map(static fn(array $x): array => [ngay($x['ngay']), $x['so'], (string) $x['dg'], $x['ma'] . ' ' . $x['ten'], (float) $x['no'], (float) $x['co']], $r);
        $tong = $this->tong($cot, $dong);
        if ($tong) {
            $tong[1] = $tong[2] = $tong[3] = '';
        }
        return ['tieu_de' => 'Sổ nhật ký chung', 'cot' => $cot, 'dong' => $dong, 'tong' => $tong, 'loc' => ['ky'], 'ghi_chu' => 'Bút toán tự sinh từ chứng từ đã ghi sổ và bút toán nhập tay. Tối đa 5.000 dòng; thu hẹp kỳ nếu cần.'];
    }

    private function so_cai(string $tu, string $den, string $ma_tk): array
    {
        HachToan::dong_bo();
        $ct = CongTyHienTai::bat_buoc();
        $tk = CoSoDuLieu::lay_mot('SELECT id, ma, ten, tinh_chat FROM tai_khoan_ke_toan WHERE cong_ty_id = ? AND ma = ? AND da_xoa = 0', [$ct, $ma_tk])
            ?? CoSoDuLieu::lay_mot('SELECT id, ma, ten, tinh_chat FROM tai_khoan_ke_toan WHERE cong_ty_id = ? AND da_xoa = 0 ORDER BY ma LIMIT 1', [$ct]);
        $cot = [['Ngày', 'ct'], ['Số bút toán', 'ct'], ['Diễn giải', 'ct'], ['Nợ', 'tien'], ['Có', 'tien'], ['Số dư', 'tien']];
        if (!$tk) {
            return ['tieu_de' => 'Sổ cái', 'cot' => $cot, 'dong' => [], 'tong' => [], 'loc' => ['ky', 'tk'], 'tk' => '', 'ghi_chu' => 'Chưa có tài khoản.'];
        }
        $dau = CoSoDuLieu::lay_mot('SELECT COALESCE(SUM(d.no), 0) AS no, COALESCE(SUM(d.co), 0) AS co FROM but_toan_dong d JOIN but_toan b ON b.id = d.but_toan_id WHERE d.cong_ty_id = ? AND d.tai_khoan_id = ? AND b.ngay < ?', [$ct, $tk['id'], $tu]);
        $dau_so = $tk['tinh_chat'] === 'no' ? (float) $dau['no'] - (float) $dau['co'] : (float) $dau['co'] - (float) $dau['no'];
        $du = $dau_so;
        $dong = [['', '', 'Số dư đầu kỳ', 0.0, 0.0, $du]];
        $sno = 0.0;
        $sco = 0.0;
        foreach (CoSoDuLieu::lay_tat_ca("SELECT b.ngay, b.so, COALESCE(NULLIF(d.dien_giai, ''), b.dien_giai) AS dg, d.no, d.co FROM but_toan_dong d JOIN but_toan b ON b.id = d.but_toan_id
                                           WHERE d.cong_ty_id = ? AND d.tai_khoan_id = ? AND b.ngay BETWEEN ? AND ? ORDER BY b.ngay, b.id, d.id LIMIT 5000", [$ct, $tk['id'], $tu, $den]) as $x) {
            $du += $tk['tinh_chat'] === 'no' ? (float) $x['no'] - (float) $x['co'] : (float) $x['co'] - (float) $x['no'];
            $sno += (float) $x['no'];
            $sco += (float) $x['co'];
            $dong[] = [ngay($x['ngay']), $x['so'], (string) $x['dg'], (float) $x['no'], (float) $x['co'], $du];
        }
        return ['tieu_de' => 'Sổ cái tài khoản ' . $tk['ma'] . ' – ' . $tk['ten'], 'cot' => $cot, 'dong' => $dong, 'tong' => ['Cộng phát sinh', '', '', $sno, $sco, $du], 'loc' => ['ky', 'tk'], 'tk' => $tk['ma'],
                'ghi_chu' => 'Số dư tính theo bên ' . ($tk['tinh_chat'] === 'no' ? 'Nợ (Nợ − Có)' : 'Có (Có − Nợ)') . '. Cột cuối của dòng cộng là số dư cuối kỳ.'];
    }

    private function doi_chieu_kho_so_cai(string $den): array
    {
        HachToan::dong_bo();
        $ct = CongTyHienTai::bat_buoc();
        $so_cai = (float) CoSoDuLieu::lay_gia_tri(
            "SELECT COALESCE(SUM(d.no - d.co), 0) FROM but_toan_dong d JOIN but_toan b ON b.id = d.but_toan_id AND b.cong_ty_id = d.cong_ty_id
               JOIN tai_khoan_ke_toan t ON t.id = d.tai_khoan_id AND t.cong_ty_id = d.cong_ty_id
              WHERE d.cong_ty_id = ? AND t.ma = '156' AND b.ngay <= ?", [$ct, $den]);
        $kho = 0.0;
        foreach (KhoService::ton_den_ngay($den) as $x) {
            $kho += round($x['so_luong'] * $x['gia_von'], 2);
        }
        $kho = round($kho, 2);
        $lech = round($so_cai - $kho, 2);
        $cot = [['Chỉ tiêu', 'ct'], ['Giá trị (đ)', 'tien']];
        $dong = [['Số dư tài khoản 156 – Hàng hóa trên sổ cái', $so_cai], ['Giá trị tồn kho theo sổ kho (tồn × giá vốn bình quân)', $kho], ['Chênh lệch (sổ cái − kho)', $lech]];
        $sai_so = max(1000.0, abs($kho) * 0.0001);
        $ghi = abs($lech) <= $sai_so
            ? 'KHỚP: sổ cái 156 bằng giá trị tồn kho tại ngày ' . date('d/m/Y', strtotime($den)) . (abs($lech) >= 1 ? ' (chênh ' . number_format(abs($lech), 0, ',', '.') . ' đ do làm tròn giá vốn bình quân, dưới 0,01%).' : '.')
            : 'CHÊNH LỆCH ' . number_format(abs($lech), 0, ',', '.') . ' đ. Thường do: phiếu kho hoặc kiểm kê chưa ghi sổ, tồn kho nhập trực tiếp không qua chứng từ, hoặc chứng từ nhận hàng sửa sau khi ghi sổ.';
        return ['tieu_de' => 'Đối chiếu kho và sổ cái 156 đến ' . date('d/m/Y', strtotime($den)), 'cot' => $cot, 'dong' => $dong, 'tong' => [], 'loc' => ['den'],
                'ghi_chu' => $ghi . ' Chi phí bổ sung đã ghi sổ được tính vào cả hai vế (Nợ 156 / Có 642).'];
    }

    private function can_doi_phat_sinh(string $tu, string $den): array
    {
        HachToan::dong_bo();
        $ct = CongTyHienTai::bat_buoc();
        $r = CoSoDuLieu::lay_tat_ca(
            "SELECT t.ma, t.ten, t.loai,
                    COALESCE(SUM(IF(b.ngay < ?, d.no, 0)), 0) AS dn, COALESCE(SUM(IF(b.ngay < ?, d.co, 0)), 0) AS dc,
                    COALESCE(SUM(IF(b.ngay BETWEEN ? AND ?, d.no, 0)), 0) AS pn, COALESCE(SUM(IF(b.ngay BETWEEN ? AND ?, d.co, 0)), 0) AS pc
               FROM tai_khoan_ke_toan t LEFT JOIN but_toan_dong d ON d.tai_khoan_id = t.id AND d.cong_ty_id = t.cong_ty_id LEFT JOIN but_toan b ON b.id = d.but_toan_id AND b.ngay <= ?
              WHERE t.cong_ty_id = ? AND t.da_xoa = 0 GROUP BY t.id, t.ma, t.ten, t.loai ORDER BY t.ma",
            [$tu, $tu, $tu, $den, $tu, $den, $den, $ct]
        );
        $cot = [['Tài khoản', 'ct'], ['Đầu kỳ Nợ', 'tien'], ['Đầu kỳ Có', 'tien'], ['Phát sinh Nợ', 'tien'], ['Phát sinh Có', 'tien'], ['Cuối kỳ Nợ', 'tien'], ['Cuối kỳ Có', 'tien']];
        $dong = [];
        $kq = 0.0;
        foreach ($r as $x) {
            $n0 = (float) $x['dn'] - (float) $x['dc'];
            $c1 = $n0 + (float) $x['pn'] - (float) $x['pc'];
            if (abs($n0) < 0.005 && abs((float) $x['pn']) < 0.005 && abs((float) $x['pc']) < 0.005) {
                continue;
            }
            $dong[] = [$x['ma'] . ' ' . $x['ten'], max($n0, 0), max(-$n0, 0), (float) $x['pn'], (float) $x['pc'], max($c1, 0), max(-$c1, 0)];
            if (in_array($x['loai'], ['doanh_thu', 'chi_phi'], true)) {
                $kq += (float) $x['pc'] - (float) $x['pn'];
            }
        }
        $tong = $this->tong($cot, $dong);
        $ok = $tong && abs($tong[1] - $tong[2] + 0) >= 0 && abs(($tong[3]) - ($tong[4])) < 0.01;
        return ['tieu_de' => 'Bảng cân đối phát sinh', 'cot' => $cot, 'dong' => $dong, 'tong' => $tong, 'loc' => ['ky'],
                'ghi_chu' => ($ok || !$tong ? 'Tổng phát sinh Nợ bằng tổng phát sinh Có. ' : 'CẢNH BÁO: phát sinh Nợ và Có không bằng nhau. ') . 'Lãi (lỗ) phát sinh trong kỳ theo sổ cái (doanh thu − chi phí): ' . number_format($kq, 0, ',', '.') . ' đ.'];
    }

    private function can_doi_ke_toan(string $den): array
    {
        HachToan::dong_bo();
        $r = CoSoDuLieu::lay_tat_ca(
            "SELECT t.ma, t.ten, t.loai, COALESCE(SUM(d.no), 0) AS no, COALESCE(SUM(d.co), 0) AS co
               FROM tai_khoan_ke_toan t LEFT JOIN but_toan b ON b.cong_ty_id = t.cong_ty_id AND b.ngay <= ?
               LEFT JOIN but_toan_dong d ON d.but_toan_id = b.id AND d.tai_khoan_id = t.id
              WHERE t.cong_ty_id = ? AND t.da_xoa = 0 GROUP BY t.id, t.ma, t.ten, t.loai ORDER BY t.ma",
            [$den, CongTyHienTai::bat_buoc()]
        );
        $nhom = ['ts' => [], 'npt' => [], 'von' => []];
        $lai = 0.0;
        foreach ($r as $x) {
            $v = (float) $x['no'] - (float) $x['co'];
            if (in_array($x['loai'], ['doanh_thu', 'chi_phi'], true)) {
                $lai -= $v;
            } elseif (abs($v) >= 0.005) {
                if ($x['loai'] === 'tai_san') {
                    $nhom['ts'][] = [$x['ma'] . ' ' . $x['ten'], $v];
                } else {
                    $nhom[$x['loai'] === 'von' ? 'von' : 'npt'][] = [$x['ma'] . ' ' . $x['ten'], -$v];
                }
            }
        }
        $nhom['von'][] = ['Lãi (lỗ) lũy kế chưa kết chuyển', $lai];
        $dong = [];
        $tong = [];
        foreach (['ts' => 'TÀI SẢN', 'npt' => 'NỢ PHẢI TRẢ', 'von' => 'VỐN CHỦ SỞ HỮU'] as $k => $ten) {
            $t = array_sum(array_column($nhom[$k], 1));
            $tong[$k] = $t;
            $dong[] = [$ten, $t];
            foreach ($nhom[$k] as $d) {
                $dong[] = ['      ' . $d[0], $d[1]];
            }
        }
        $dong[] = ['TỔNG NGUỒN VỐN (Nợ phải trả + Vốn)', $tong['npt'] + $tong['von']];
        $ok = abs($tong['ts'] - $tong['npt'] - $tong['von']) < 0.01;
        return ['tieu_de' => 'Bảng cân đối kế toán', 'cot' => [['Chỉ tiêu', 'ct'], ['Số tiền', 'tien']], 'dong' => $dong, 'tong' => [],
                'loc' => ['ky'], 'ghi_chu' => 'Tính đến hết ngày "Đến ngày". ' . ($ok ? 'Tổng tài sản bằng tổng nguồn vốn.' : 'CẢNH BÁO: tài sản và nguồn vốn chưa cân (thường do tồn kho đầu kỳ chưa có số dư đầu hoặc chứng từ nhập tay lệch).') . ' Lãi (lỗ) là chênh lệch doanh thu và chi phí lũy kế, chưa kết chuyển.'];
    }

    private function de_xuat_mua(): array
    {
        $ct = CongTyHienTai::bat_buoc();
        $r = CoSoDuLieu::lay_tat_ca(
            "SELECT m.ma, m.ten, v.ten AS dvt, m.ton_toi_thieu AS tt, m.gia_mua,
                    COALESCE((SELECT SUM(k.so_luong) FROM ton_kho k WHERE k.mat_hang_id = m.id AND k.cong_ty_id = m.cong_ty_id), 0) AS ton,
                    COALESCE((SELECT SUM(l.so_luong - l.so_luong_da_nhan) FROM don_dat_ncc_dong l JOIN don_dat_ncc d ON d.id = l.don_id AND d.cong_ty_id = l.cong_ty_id
                               WHERE l.mat_hang_id = m.id AND l.cong_ty_id = m.cong_ty_id AND d.da_xoa = 0 AND d.trang_thai = 'dang_xu_ly' AND l.so_luong > l.so_luong_da_nhan), 0) AS dang_dat,
                    COALESCE((SELECT SUM(l.so_luong - l.so_luong_da_giao) FROM don_hang_khach_dong l JOIN don_hang_khach d ON d.id = l.don_hang_id AND d.cong_ty_id = l.cong_ty_id
                               WHERE l.mat_hang_id = m.id AND l.cong_ty_id = m.cong_ty_id AND d.da_xoa = 0 AND d.trang_thai IN ('dang_xu_ly','da_san_xuat_xong') AND l.so_luong > l.so_luong_da_giao), 0) AS cho_giao
               FROM mat_hang m LEFT JOIN don_vi_tinh v ON v.id = m.don_vi_id AND v.cong_ty_id = m.cong_ty_id
              WHERE m.cong_ty_id = ? AND m.da_xoa = 0 AND m.dang_hoat_dong = 1 AND m.loai = 'hang_hoa' ORDER BY m.ten LIMIT 2000", [$ct]
        );
        $cot = [['Mặt hàng', 'ct'], ['Mã', 'ct'], ['ĐVT', 'ct'], ['Tồn hiện có', 'sl'], ['Tồn tối thiểu', 'sl'], ['Đang đặt NCC, chưa nhận', 'sl'], ['Khách đã đặt, chưa giao', 'sl'], ['Nên mua thêm', 'sl'], ['Giá mua tham khảo', 'tien'], ['Thành tiền dự kiến', 'tien']];
        $dong = [];
        foreach ($r as $x) {
            $can = max((float) $x['tt'], 0) + (float) $x['cho_giao'] - (float) $x['ton'] - (float) $x['dang_dat'];
            if ($can <= 0.0005 || ((float) $x['tt'] <= 0 && (float) $x['cho_giao'] <= 0)) {
                continue;
            }
            $dong[] = [$x['ten'], $x['ma'], (string) $x['dvt'], (float) $x['ton'], (float) $x['tt'], (float) $x['dang_dat'], (float) $x['cho_giao'], $can, (float) $x['gia_mua'], round($can * (float) $x['gia_mua'], 0)];
        }
        usort($dong, static fn(array $a, array $b): int => $b[9] <=> $a[9]);
        $tong = $this->tong($cot, $dong);
        if ($tong) {
            foreach ([3, 4, 5, 6, 7, 8] as $i) {
                $tong[$i] = '';
            }
        }
        return ['tieu_de' => 'Đề xuất mua hàng', 'cot' => $cot, 'dong' => $dong, 'tong' => $tong, 'loc' => [], 'ghi_chu' => 'Nên mua thêm = tồn tối thiểu + hàng khách đã đặt chưa giao − tồn hiện có − hàng đang đặt nhà cung cấp chưa nhận. Chỉ hiện mặt hàng có số dương. Dùng làm cơ sở lập đơn đặt nhà cung cấp.'];
    }

    private function ton_cham(string $den): array
    {
        $ct = CongTyHienTai::bat_buoc();
        $r = CoSoDuLieu::lay_tat_ca(
            "SELECT m.ma, m.ten, v.ten AS dvt, SUM(k.so_luong) AS ton, SUM(k.so_luong * k.gia_von) AS gt,
                    (SELECT MAX(s.ngay) FROM so_kho s WHERE s.mat_hang_id = m.id AND s.cong_ty_id = m.cong_ty_id AND s.so_luong < 0 AND s.ngay <= ?) AS xuat_cuoi,
                    (SELECT MAX(s.ngay) FROM so_kho s WHERE s.mat_hang_id = m.id AND s.cong_ty_id = m.cong_ty_id AND s.so_luong > 0 AND s.ngay <= ?) AS nhap_cuoi
               FROM ton_kho k JOIN mat_hang m ON m.id = k.mat_hang_id AND m.cong_ty_id = k.cong_ty_id LEFT JOIN don_vi_tinh v ON v.id = m.don_vi_id AND v.cong_ty_id = m.cong_ty_id
              WHERE k.cong_ty_id = ? AND m.da_xoa = 0 GROUP BY m.id, m.ma, m.ten, v.ten HAVING SUM(k.so_luong) > 0.0005 ORDER BY m.ten LIMIT 2000", [$den, $den, $ct]
        );
        $cot = [['Mặt hàng', 'ct'], ['Mã', 'ct'], ['ĐVT', 'ct'], ['Tồn', 'sl'], ['Giá trị tồn', 'tien'], ['Lần nhập cuối', 'ct'], ['Lần xuất cuối', 'ct'], ['Số ngày không xuất', 'so']];
        $dong = [];
        foreach ($r as $x) {
            $moc = $x['xuat_cuoi'] ?: ($x['nhap_cuoi'] ?: $den);
            $ngay_kx = (int) floor((strtotime($den) - strtotime((string) $moc)) / 86400);
            $dong[] = [$x['ten'], $x['ma'], (string) $x['dvt'], (float) $x['ton'], (float) $x['gt'], $x['nhap_cuoi'] ? ngay($x['nhap_cuoi']) : '—', $x['xuat_cuoi'] ? ngay($x['xuat_cuoi']) : 'Chưa xuất', (float) max($ngay_kx, 0)];
        }
        usort($dong, static fn(array $a, array $b): int => $b[7] <=> $a[7]);
        $tong = $this->tong($cot, $dong);
        if ($tong) {
            $tong[3] = $tong[5] = $tong[6] = $tong[7] = '';
        }
        return ['tieu_de' => 'Hàng tồn chậm luân chuyển', 'cot' => $cot, 'dong' => $dong, 'tong' => $tong, 'loc' => ['den'], 'ghi_chu' => 'Mặt hàng còn tồn, xếp theo số ngày kể từ lần xuất gần nhất (chưa xuất thì tính từ lần nhập cuối) đến ngày chọn. Giá trị theo giá vốn bình quân hiện tại.'];
    }

    private function don_cho_giao(): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('d', 'chi_nhanh_id', ['nguoi_phu_trach_id', 'nguoi_tao_id']);
        $r = CoSoDuLieu::lay_tat_ca(
            "SELECT d.so, d.ngay, kh.ten AS khach, d.trang_thai, SUM(l.so_luong) AS dat, SUM(l.so_luong_da_giao) AS giao, SUM((l.so_luong - l.so_luong_da_giao) * l.don_gia * (1 - l.chiet_khau_phan_tram / 100)) AS gia_tri
               FROM don_hang_khach d JOIN don_hang_khach_dong l ON l.don_hang_id = d.id AND l.cong_ty_id = d.cong_ty_id JOIN doi_tac kh ON kh.id = d.khach_hang_id AND kh.cong_ty_id = d.cong_ty_id
              WHERE d.cong_ty_id = ? AND d.da_xoa = 0 AND d.trang_thai IN ('dang_xu_ly', 'da_san_xuat_xong') AND l.so_luong > l.so_luong_da_giao AND $pv
              GROUP BY d.id, d.so, d.ngay, kh.ten, d.trang_thai ORDER BY d.ngay LIMIT 1000",
            array_merge([CongTyHienTai::bat_buoc()], $pts)
        );
        $cot = [['Đơn', 'ct'], ['Ngày đặt', 'ct'], ['Khách hàng', 'ct'], ['Số ngày chờ', 'so'], ['SL đặt', 'sl'], ['SL đã giao', 'sl'], ['Giá trị chưa giao', 'tien']];
        $dong = array_map(static fn(array $x): array => [$x['so'], ngay($x['ngay']), $x['khach'], (float) max(0, (int) floor((time() - strtotime($x['ngay'])) / 86400)), (float) $x['dat'], (float) $x['giao'], (float) $x['gia_tri']], $r);
        $tong = $this->tong($cot, $dong);
        if ($tong) {
            $tong[1] = $tong[2] = $tong[3] = $tong[4] = $tong[5] = '';
        }
        return ['tieu_de' => 'Đơn bán chờ giao hàng', 'cot' => $cot, 'dong' => $dong, 'tong' => $tong, 'loc' => [], 'ghi_chu' => 'Đơn đã xác nhận còn dòng chưa giao đủ (kể cả giao từng phần). Giá trị tính trên phần chưa giao, chưa thuế.'];
    }

    private function don_mua_cho_nhan(): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('d', 'chi_nhanh_id', ['nguoi_phu_trach_id', 'nguoi_tao_id']);
        $r = CoSoDuLieu::lay_tat_ca(
            "SELECT d.so, d.ngay, n.ten AS ncc, SUM(l.so_luong) AS dat, SUM(l.so_luong_da_nhan) AS nhan, SUM((l.so_luong - l.so_luong_da_nhan) * l.don_gia * (1 - l.chiet_khau_phan_tram / 100)) AS gia_tri
               FROM don_dat_ncc d JOIN don_dat_ncc_dong l ON l.don_id = d.id AND l.cong_ty_id = d.cong_ty_id JOIN doi_tac n ON n.id = d.nha_cung_cap_id AND n.cong_ty_id = d.cong_ty_id
              WHERE d.cong_ty_id = ? AND d.da_xoa = 0 AND d.trang_thai = 'dang_xu_ly' AND l.so_luong > l.so_luong_da_nhan AND $pv
              GROUP BY d.id, d.so, d.ngay, n.ten ORDER BY d.ngay LIMIT 1000",
            array_merge([CongTyHienTai::bat_buoc()], $pts)
        );
        $cot = [['Đơn đặt', 'ct'], ['Ngày đặt', 'ct'], ['Nhà cung cấp', 'ct'], ['Số ngày chờ', 'so'], ['SL đặt', 'sl'], ['SL đã nhận', 'sl'], ['Giá trị chưa nhận', 'tien']];
        $dong = array_map(static fn(array $x): array => [$x['so'], ngay($x['ngay']), $x['ncc'], (float) max(0, (int) floor((time() - strtotime($x['ngay'])) / 86400)), (float) $x['dat'], (float) $x['nhan'], (float) $x['gia_tri']], $r);
        $tong = $this->tong($cot, $dong);
        if ($tong) {
            $tong[1] = $tong[2] = $tong[3] = $tong[4] = $tong[5] = '';
        }
        return ['tieu_de' => 'Đơn mua chờ nhận hàng', 'cot' => $cot, 'dong' => $dong, 'tong' => $tong, 'loc' => [], 'ghi_chu' => 'Đơn đặt nhà cung cấp đã xác nhận, còn dòng chưa nhận đủ. Giá trị tính trên phần chưa nhận, chưa thuế.'];
    }

    private function tong_hop_cham_cong(string $tu, string $den): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('n', 'chi_nhanh_id', []);
        $nv = CoSoDuLieu::lay_tat_ca('SELECT n.id, n.ma, n.ho_ten, n.luong_co_ban FROM nhan_vien n WHERE n.cong_ty_id = ? AND n.da_xoa = 0 AND n.dang_lam = 1 AND ' . $pv . ' ORDER BY n.ma', array_merge([CongTyHienTai::bat_buoc()], $pts));
        $cc = ChamCong::tong_hop($tu, $den);
        $ts = BangLuongMo::thong_so();
        $cot = [['Nhân viên', 'ct'], ['Mã', 'ct'], ['Số ngày đã chấm', 'so'], ['Ngày công', 'sl'], ['Nghỉ phép', 'so'], ['Vắng, nghỉ không lương', 'so'], ['Giờ tăng ca', 'sl'], ['Tiền tăng ca ước tính', 'tien']];
        $dong = [];
        foreach ($nv as $n) {
            $c = $cc[(int) $n['id']] ?? ['cong' => 0.0, 'tang_ca' => 0.0, 'phep' => 0, 'vang' => 0, 'so_ngay' => 0];
            $dong[] = [$n['ho_ten'], $n['ma'], (float) $c['so_ngay'], (float) $c['cong'], (float) $c['phep'], (float) $c['vang'], (float) $c['tang_ca'], ChamCong::tien_tang_ca((float) $n['luong_co_ban'], (float) $ts['ngay_cong_chuan'], (float) $c['tang_ca'])];
        }
        return ['tieu_de' => 'Tổng hợp chấm công', 'cot' => $cot, 'dong' => $dong, 'tong' => $this->tong($cot, $dong), 'loc' => ['ky'], 'ghi_chu' => 'Nhân viên đang làm trong phạm vi chi nhánh của bạn. Tiền tăng ca = lương cơ bản ÷ công chuẩn ÷ 8 × giờ × 150%.'];
    }
}

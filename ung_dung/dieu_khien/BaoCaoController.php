<?php
declare(strict_types=1);

/** Các báo cáo cơ bản. Quyền xem: bao_cao.xem; xuất Excel: bao_cao.xuat. Dữ liệu theo phạm vi của người dùng. */
final class BaoCaoController extends Controller
{
    use BaoCaoMoRong;

    private const DANH_SACH = [
        'doanh-thu-khach-hang' => ['Doanh thu theo khách hàng', 'Số đơn, tiền hàng, chiết khấu, thuế, hàng trả lại và doanh thu thực của từng khách trong kỳ.'],
        'doanh-thu-mat-hang' => ['Doanh thu theo mặt hàng', 'Số lượng bán và thành tiền từng mặt hàng trong kỳ (theo đơn hàng đã xác nhận).'],
        'nhap-xuat-ton' => ['Nhập – xuất – tồn', 'Tồn đầu kỳ, nhập, xuất và tồn cuối kỳ của từng mặt hàng, theo sổ kho.'],
        'tuoi-no-phai-thu' => ['Tuổi nợ phải thu', 'Số tiền khách còn nợ theo đơn hàng, chia theo số ngày quá hạn, tính đến hôm nay.'],
        'tuoi-no-phai-tra' => ['Tuổi nợ phải trả', 'Số tiền còn nợ nhà cung cấp theo đơn đặt, chia theo số ngày quá hạn, tính đến hôm nay.'],
        'lai-gop' => ['Lãi gộp theo mặt hàng', 'Doanh thu, giá vốn và lãi gộp của hàng đã xuất kho bán trong kỳ.'],
        'tong-hop-cham-cong' => ['Tổng hợp chấm công', 'Ngày công, nghỉ phép, vắng và giờ tăng ca của từng nhân viên trong kỳ.'],
        'de-xuat-mua' => ['Đề xuất mua hàng', 'Mặt hàng cần mua thêm dựa trên tồn tối thiểu, hàng khách đã đặt chưa giao và hàng đang đặt nhà cung cấp.'],
        'ton-cham' => ['Hàng tồn chậm luân chuyển', 'Mặt hàng còn tồn nhưng lâu không xuất, kèm giá trị tồn.'],
        'don-cho-giao' => ['Đơn bán chờ giao hàng', 'Đơn của khách còn hàng chưa giao đủ, kể cả giao từng phần.'],
        'don-mua-cho-nhan' => ['Đơn mua chờ nhận hàng', 'Đơn đặt nhà cung cấp còn hàng chưa nhận đủ.'],
        'can-doi-ke-toan' => ['Bảng cân đối kế toán', 'Tài sản, nợ phải trả và vốn chủ sở hữu tính đến một ngày, kèm kiểm tra cân đối.'],
        'can-doi-phat-sinh' => ['Bảng cân đối phát sinh', 'Số dư đầu kỳ, phát sinh Nợ, Có và số dư cuối kỳ của từng tài khoản kế toán.'],
        'so-cai' => ['Sổ cái', 'Chi tiết phát sinh và số dư lũy kế của một tài khoản kế toán.'],
        'nhat-ky-chung' => ['Sổ nhật ký chung', 'Toàn bộ bút toán trong kỳ theo thứ tự thời gian.'],
        'doanh-thu-thang' => ['Doanh thu theo tháng', 'Số đơn, doanh thu thực từng tháng và mức tăng giảm so với tháng trước.'],
        'doanh-thu-nhan-vien' => ['Doanh thu theo người phụ trách', 'Số đơn, doanh thu thực và giá trị bình quân mỗi đơn của từng người phụ trách.'],
        'mua-hang-ncc' => ['Mua hàng theo nhà cung cấp', 'Số đơn, tiền hàng, thuế, hàng trả lại và giá trị mua thực của từng nhà cung cấp.'],
        'so-quy' => ['Sổ quỹ tổng hợp', 'Số dư đầu kỳ, thu, chi và số dư cuối kỳ của từng tài khoản quỹ.'],
        'thu-chi-ly-do' => ['Thu, chi theo lý do', 'Tổng thu và tổng chi theo từng lý do thu chi trong kỳ.'],
        'chenh-lech-ty-gia' => ['Chênh lệch tỷ giá', 'Các phiếu thu, chi bằng ngoại tệ và lãi, lỗ do tỷ giá lúc thu, chi khác tỷ giá của đơn.'],
        'ket-qua-kinh-doanh' => ['Kết quả kinh doanh', 'Doanh thu thuần, giá vốn, lãi gộp, chi phí hoạt động và lãi (lỗ) trong kỳ.'],
        'gia-tri-ton-kho' => ['Giá trị tồn kho', 'Số lượng, giá vốn bình quân và giá trị tồn của từng mặt hàng theo kho.'],
        'doi-chieu-kho-so-cai' => ['Đối chiếu kho và sổ cái', 'So sánh số dư tài khoản 156 trên sổ cái với giá trị tồn kho theo sổ kho, báo khớp hoặc lệch.'],
    ];
    private const GIA_VON = ['lai-gop', 'gia-tri-ton-kho', 'ket-qua-kinh-doanh', 'ton-cham', 'doi-chieu-kho-so-cai'];

    public function ds(array $t): void
    {
        $ds = array_filter(self::DANH_SACH, static fn(string $ma): bool => (!in_array($ma, self::GIA_VON, true) || XacThuc::co_quyen('bao_cao_gia_von.xem'))
            && (!in_array($ma, ['nhat-ky-chung', 'so-cai', 'can-doi-phat-sinh', 'can-doi-ke-toan', 'doi-chieu-kho-so-cai'], true) || XacThuc::co_quyen('ke_toan.xem'))
            && ($ma !== 'tong-hop-cham-cong' || XacThuc::co_quyen('tien_luong.xem')), ARRAY_FILTER_USE_KEY);
        $this->hien('bao_cao/ds', ['tieu_de' => 'Báo cáo', 'ds' => $ds]);
    }

    public function chay(array $t): void
    {
        $ma = (string) ($this->co_dinh['bao_cao'] ?? '');
        $tu = KiemTra::ngay($this->nhap('tu')) ? $this->nhap('tu') : date('Y-m-01');
        $den = KiemTra::ngay($this->nhap('den')) ? $this->nhap('den') : date('Y-m-d');
        if ($tu > $den) {
            [$tu, $den] = [$den, $tu];
        }
        $kho = $this->nhap_so('kho');
        $gv = in_array($ma, self::GIA_VON, true);
        if ($gv) {
            $this->yeu_cau_quyen('bao_cao_gia_von.xem');
        }
        $b = match ($ma) {
            'lai-gop' => $this->lai_gop($tu, $den),
            'gia-tri-ton-kho' => $this->gia_tri_ton($kho, KiemTra::ngay($this->nhap('den')) ? $this->nhap('den') : ''),
            'doi-chieu-kho-so-cai' => $this->doi_chieu_kho_so_cai(KiemTra::ngay($this->nhap('den')) ? $this->nhap('den') : date('Y-m-d')),
            'tong-hop-cham-cong' => $this->tong_hop_cham_cong($tu, $den),
            'de-xuat-mua' => $this->de_xuat_mua(),
            'ton-cham' => $this->ton_cham(KiemTra::ngay($this->nhap('den')) ? $this->nhap('den') : date('Y-m-d')),
            'don-cho-giao' => $this->don_cho_giao(),
            'don-mua-cho-nhan' => $this->don_mua_cho_nhan(),
            'nhat-ky-chung' => $this->nhat_ky_chung($tu, $den),
            'so-cai' => $this->so_cai($tu, $den, $this->nhap('tk')),
            'can-doi-phat-sinh' => $this->can_doi_phat_sinh($tu, $den),
            'can-doi-ke-toan' => $this->can_doi_ke_toan($den),
            'ket-qua-kinh-doanh' => $this->ket_qua_kinh_doanh($tu, $den),
            'doanh-thu-thang' => $this->doanh_thu_thang($tu, $den),
            'doanh-thu-nhan-vien' => $this->doanh_thu_nhan_vien($tu, $den),
            'mua-hang-ncc' => $this->mua_hang_ncc($tu, $den),
            'so-quy' => $this->so_quy($tu, $den),
            'thu-chi-ly-do' => $this->thu_chi_ly_do($tu, $den),
            'chenh-lech-ty-gia' => $this->chenh_lech_ty_gia($tu, $den),
            'doanh-thu-khach-hang' => $this->doanh_thu_khach($tu, $den),
            'doanh-thu-mat-hang' => $this->doanh_thu_hang($tu, $den),
            'nhap-xuat-ton' => $this->nhap_xuat_ton($tu, $den, $kho),
            'tuoi-no-phai-thu' => $this->tuoi_no('khach'),
            'tuoi-no-phai-tra' => $this->tuoi_no('ncc'),
            default => $this->khong_tim_thay(),
        };
        if ($this->nhap('xuat') === '1') {
            $this->xuat_excel($gv ? 'bao_cao_gia_von.xuat' : 'bao_cao.xuat', 'bao_cao_' . str_replace('-', '_', $ma), $b['tieu_de'], array_column($b['cot'], 0),
                array_map(static fn(array $d): array => array_map(static fn($v) => is_float($v) || is_int($v) ? $v : (string) $v, $d), array_merge($b['dong'], $b['tong'] ? [$b['tong']] : [])));
        }
        $this->hien('bao_cao/bang', ['tai_khoan' => in_array('tk', $b['loc'], true) ? CoSoDuLieu::lay_tat_ca('SELECT ma, ten FROM tai_khoan_ke_toan WHERE cong_ty_id = ? AND da_xoa = 0 ORDER BY ma', [CongTyHienTai::bat_buoc()]) : [], 'tieu_de' => $b['tieu_de'], 'b' => $b, 'ma' => $ma, 'tu' => $tu, 'den' => $den, 'kho_chon' => $kho, 'kho' => PhamViDuLieu::kho_hoat_dong()]);
    }

    /** Dòng tổng cộng: cột đầu là nhãn, các cột kiểu số được cộng dồn. */
    private function tong(array $cot, array $dong): array
    {
        if (!$dong) {
            return [];
        }
        $t = ['Tổng'];
        foreach ($cot as $i => $c) {
            if ($i > 0) {
                $t[] = in_array($c[1], ['tien', 'sl', 'so'], true) ? array_sum(array_map(static fn(array $d): float => (float) $d[$i], $dong)) : '';
            }
        }
        return $t;
    }

    private function doanh_thu_khach(string $tu, string $den): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('d', 'chi_nhanh_id', ['nguoi_phu_trach_id', 'nguoi_tao_id']);
        $r = CoSoDuLieu::lay_tat_ca(
            "SELECT kh.ma, kh.ten, COUNT(*) AS so_don, SUM(d.tong_tien_hang) AS tien_hang, SUM(d.tong_chiet_khau) AS ck, SUM(d.tong_thue) AS thue, SUM(d.tong_thanh_toan) AS tt, SUM(d.tong_tra_lai) AS tra
               FROM don_hang_khach d JOIN doi_tac kh ON kh.id = d.khach_hang_id AND kh.cong_ty_id = d.cong_ty_id
              WHERE d.cong_ty_id = ? AND d.da_xoa = 0 AND d.trang_thai NOT IN ('nhap', 'da_huy') AND d.ngay BETWEEN ? AND ? AND $pv
              GROUP BY kh.id, kh.ma, kh.ten ORDER BY (SUM(d.tong_thanh_toan) - SUM(d.tong_tra_lai)) DESC, kh.ten LIMIT 1000",
            array_merge([CongTyHienTai::bat_buoc(), $tu, $den], $pts)
        );
        $cot = [['Khách hàng', 'ct'], ['Mã', 'ct'], ['Số đơn', 'so'], ['Tiền hàng', 'tien'], ['Chiết khấu', 'tien'], ['Thuế GTGT', 'tien'], ['Tổng thanh toán', 'tien'], ['Hàng trả lại', 'tien'], ['Doanh thu thực', 'tien']];
        $dong = array_map(static fn(array $x): array => [$x['ten'], $x['ma'], (float) $x['so_don'], (float) $x['tien_hang'], (float) $x['ck'], (float) $x['thue'], (float) $x['tt'], (float) $x['tra'], (float) $x['tt'] - (float) $x['tra']], $r);
        return ['tieu_de' => 'Doanh thu theo khách hàng', 'cot' => $cot, 'dong' => $dong, 'tong' => $this->tong($cot, $dong), 'loc' => ['ky'], 'ghi_chu' => 'Chỉ tính đơn đã xác nhận (không tính đơn nháp và đơn hủy), theo ngày đơn.'];
    }

    private function doanh_thu_hang(string $tu, string $den): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('d', 'chi_nhanh_id', ['nguoi_phu_trach_id', 'nguoi_tao_id']);
        $r = CoSoDuLieu::lay_tat_ca(
            "SELECT m.ma, m.ten, v.ten AS dvt, SUM(l.so_luong) AS sl, SUM(l.thanh_tien) AS tt, COUNT(DISTINCT d.id) AS so_don
               FROM don_hang_khach_dong l JOIN don_hang_khach d ON d.id = l.don_hang_id AND d.cong_ty_id = l.cong_ty_id
               JOIN mat_hang m ON m.id = l.mat_hang_id AND m.cong_ty_id = l.cong_ty_id LEFT JOIN don_vi_tinh v ON v.id = m.don_vi_id AND v.cong_ty_id = m.cong_ty_id
              WHERE d.cong_ty_id = ? AND d.da_xoa = 0 AND d.trang_thai NOT IN ('nhap', 'da_huy') AND d.ngay BETWEEN ? AND ? AND $pv
              GROUP BY m.id, m.ma, m.ten, v.ten ORDER BY SUM(l.thanh_tien) DESC, m.ten LIMIT 1000",
            array_merge([CongTyHienTai::bat_buoc(), $tu, $den], $pts)
        );
        $cot = [['Mặt hàng', 'ct'], ['Mã', 'ct'], ['ĐVT', 'ct'], ['Số đơn', 'so'], ['Số lượng', 'sl'], ['Thành tiền', 'tien']];
        $dong = array_map(static fn(array $x): array => [$x['ten'], $x['ma'], (string) $x['dvt'], (float) $x['so_don'], (float) $x['sl'], (float) $x['tt']], $r);
        return ['tieu_de' => 'Doanh thu theo mặt hàng', 'cot' => $cot, 'dong' => $dong, 'tong' => $this->tong($cot, $dong), 'loc' => ['ky'], 'ghi_chu' => 'Thành tiền theo dòng đơn, trước khi trừ hàng trả lại. Chỉ tính đơn đã xác nhận.'];
    }

    private function nhap_xuat_ton(string $tu, string $den, int $kho): array
    {
        $ct = CongTyHienTai::bat_buoc();
        $ids = array_map(static fn(array $k): int => (int) $k['id'], PhamViDuLieu::kho_hoat_dong());
        if ($kho > 0) {
            $ids = in_array($kho, $ids, true) ? [$kho] : [];
        }
        $dong = [];
        if ($ids) {
            $in = implode(',', array_fill(0, count($ids), '?'));
            $r = CoSoDuLieu::lay_tat_ca(
                "SELECT m.ma, m.ten, v.ten AS dvt,
                        COALESCE(SUM(IF(s.ngay < ?, s.so_luong, 0)), 0) AS dau,
                        COALESCE(SUM(IF(s.ngay BETWEEN ? AND ? AND s.so_luong > 0, s.so_luong, 0)), 0) AS nhap,
                        COALESCE(-SUM(IF(s.ngay BETWEEN ? AND ? AND s.so_luong < 0, s.so_luong, 0)), 0) AS xuat
                   FROM so_kho s JOIN mat_hang m ON m.id = s.mat_hang_id AND m.cong_ty_id = s.cong_ty_id LEFT JOIN don_vi_tinh v ON v.id = m.don_vi_id AND v.cong_ty_id = m.cong_ty_id
                  WHERE s.cong_ty_id = ? AND s.kho_id IN ($in) AND s.ngay <= ? GROUP BY m.id, m.ma, m.ten, v.ten
                  HAVING dau <> 0 OR nhap <> 0 OR xuat <> 0 ORDER BY m.ten LIMIT 2000",
                array_merge([$tu, $tu, $den, $tu, $den, $ct], $ids, [$den])
            );
            foreach ($r as $x) {
                $dong[] = [$x['ten'], $x['ma'], (string) $x['dvt'], (float) $x['dau'], (float) $x['nhap'], (float) $x['xuat'], (float) $x['dau'] + (float) $x['nhap'] - (float) $x['xuat']];
            }
        }
        $cot = [['Mặt hàng', 'ct'], ['Mã', 'ct'], ['ĐVT', 'ct'], ['Tồn đầu kỳ', 'sl'], ['Nhập', 'sl'], ['Xuất', 'sl'], ['Tồn cuối kỳ', 'sl']];
        return ['tieu_de' => 'Nhập – xuất – tồn', 'cot' => $cot, 'dong' => $dong, 'tong' => $this->tong($cot, $dong), 'loc' => ['ky', 'kho'], 'ghi_chu' => 'Tính từ sổ kho; chuyển kho giữa hai kho được chọn cùng lúc tính vừa là nhập vừa là xuất.'];
    }

    private function lai_gop(string $tu, string $den): array
    {
        $ct = CongTyHienTai::bat_buoc();
        [$pv, $pts] = PhamViDuLieu::dieu_kien('p', 'chi_nhanh_id', ['nguoi_tao_id']);
        $r = CoSoDuLieu::lay_tat_ca(
            "SELECT m.ma, m.ten, v.ten AS dvt, SUM(a.sl) AS sl, SUM(a.dt) AS dt, SUM(COALESCE(b.gv, 0)) AS gv
               FROM (SELECT p.id AS pid, l.mat_hang_id, SUM(l.so_luong) AS sl, SUM(l.so_luong * dl.don_gia * (1 - dl.chiet_khau_phan_tram / 100)) AS dt
                       FROM phieu_xuat_kho_dong l JOIN phieu_xuat_kho p ON p.id = l.phieu_id AND p.cong_ty_id = l.cong_ty_id
                       JOIN don_hang_khach_dong dl ON dl.id = l.don_hang_dong_id AND dl.cong_ty_id = l.cong_ty_id
                      WHERE p.cong_ty_id = ? AND p.da_xoa = 0 AND p.da_ghi_so = 1 AND p.ngay BETWEEN ? AND ? AND $pv GROUP BY p.id, l.mat_hang_id) a
               LEFT JOIN (SELECT chung_tu_id, mat_hang_id, -SUM(so_luong * gia_von) AS gv FROM so_kho WHERE cong_ty_id = ? AND loai_chung_tu = 'phieu_xuat_kho' GROUP BY chung_tu_id, mat_hang_id) b ON b.chung_tu_id = a.pid AND b.mat_hang_id = a.mat_hang_id
               JOIN mat_hang m ON m.id = a.mat_hang_id AND m.cong_ty_id = ? LEFT JOIN don_vi_tinh v ON v.id = m.don_vi_id AND v.cong_ty_id = m.cong_ty_id
              GROUP BY m.id, m.ma, m.ten, v.ten ORDER BY (SUM(a.dt) - SUM(COALESCE(b.gv, 0))) DESC, m.ten LIMIT 1000",
            array_merge([$ct, $tu, $den], $pts, [$ct, $ct])
        );
        // Hàng khách trả lại đã ghi sổ trong kỳ: trừ doanh thu (thành tiền chưa thuế) và giá vốn nhập lại kho.
        [$pvt, $ptst] = PhamViDuLieu::dieu_kien('p', 'chi_nhanh_id', ['nguoi_tao_id']);
        $tra = [];
        foreach (CoSoDuLieu::lay_tat_ca(
            "SELECT l.mat_hang_id, SUM(l.so_luong) AS sl, SUM(l.thanh_tien) AS dt, SUM(COALESCE(b.gv, 0)) AS gv
               FROM tra_lai_hang_khach_dong l JOIN tra_lai_hang_khach p ON p.id = l.phieu_id AND p.cong_ty_id = l.cong_ty_id
               LEFT JOIN (SELECT chung_tu_id, mat_hang_id, SUM(so_luong * gia_von) AS gv FROM so_kho WHERE cong_ty_id = ? AND loai_chung_tu = 'tra_lai_hang_khach' GROUP BY chung_tu_id, mat_hang_id) b ON b.chung_tu_id = p.id AND b.mat_hang_id = l.mat_hang_id
              WHERE p.cong_ty_id = ? AND p.da_xoa = 0 AND p.da_ghi_so = 1 AND p.ngay BETWEEN ? AND ? AND $pvt GROUP BY l.mat_hang_id",
            array_merge([$ct, $ct, $tu, $den], $ptst)
        ) as $x) {
            $tra[(int) $x['mat_hang_id']] = $x;
        }
        if ($tra) {
            $ma = array_flip(array_column($r, 'ma'));
            foreach ($tra as $mh => $x) {
                $m = CoSoDuLieu::lay_mot('SELECT m.ma, m.ten, v.ten AS dvt FROM mat_hang m LEFT JOIN don_vi_tinh v ON v.id = m.don_vi_id AND v.cong_ty_id = m.cong_ty_id WHERE m.id = ? AND m.cong_ty_id = ?', [$mh, $ct]);
                if (!$m) {
                    continue;
                }
                if (isset($ma[$m['ma']])) {
                    $i = $ma[$m['ma']];
                } else {
                    $r[] = ['ma' => $m['ma'], 'ten' => $m['ten'], 'dvt' => $m['dvt'], 'sl' => 0, 'dt' => 0, 'gv' => 0];
                    $i = array_key_last($r);
                    $ma[$m['ma']] = $i;
                }
                $r[$i]['sl'] = (float) $r[$i]['sl'] - (float) $x['sl'];
                $r[$i]['dt'] = (float) $r[$i]['dt'] - (float) $x['dt'];
                $r[$i]['gv'] = (float) $r[$i]['gv'] - (float) $x['gv'];
            }
            usort($r, static fn(array $a, array $b): int => ((float) $b['dt'] - (float) $b['gv']) <=> ((float) $a['dt'] - (float) $a['gv']));
        }
        $cot = [['Mặt hàng', 'ct'], ['Mã', 'ct'], ['ĐVT', 'ct'], ['Số lượng bán', 'sl'], ['Doanh thu', 'tien'], ['Giá vốn', 'tien'], ['Lãi gộp', 'tien'], ['Tỷ suất %', 'ty_le']];
        $dong = array_map(static function (array $x): array {
            $lai = (float) $x['dt'] - (float) $x['gv'];
            return [$x['ten'], $x['ma'], (string) $x['dvt'], (float) $x['sl'], (float) $x['dt'], (float) $x['gv'], $lai, (float) $x['dt'] > 0 ? round($lai / (float) $x['dt'] * 100, 1) : 0.0];
        }, $r);
        $tong = $this->tong($cot, $dong);
        if ($tong) {
            $tong[7] = $tong[4] > 0 ? round($tong[6] / $tong[4] * 100, 1) : 0.0;
        }
        return ['tieu_de' => 'Lãi gộp theo mặt hàng', 'cot' => $cot, 'dong' => $dong, 'tong' => $tong, 'loc' => ['ky'], 'ghi_chu' => 'Tính theo phiếu xuất kho bán hàng đã ghi sổ trong kỳ: doanh thu = số lượng xuất × đơn giá sau chiết khấu (chưa thuế); giá vốn = giá vốn bình quân tại thời điểm xuất. Đã trừ hàng khách trả lại đã ghi sổ trong kỳ (theo ngày phiếu trả, giá vốn nhập lại kho). Phiếu xuất trước khi có tính giá vốn có giá vốn bằng 0.'];
    }

    private function gia_tri_ton(int $kho, string $den = ''): array
    {
        $ct = CongTyHienTai::bat_buoc();
        $ids = array_map(static fn(array $k): int => (int) $k['id'], PhamViDuLieu::kho_hoat_dong());
        if ($kho > 0) {
            $ids = in_array($kho, $ids, true) ? [$kho] : [];
        }
        $dong = [];
        $theo_ngay = $den !== '' && $den < date('Y-m-d');
        if ($ids) {
            $in = implode(',', array_fill(0, count($ids), '?'));
            if ($theo_ngay) {
                // Tồn tại cuối ngày: lấy ảnh chụp khi đóng tháng nếu đúng cuối tháng đã đóng, ngược lại dựng lại từ sổ kho.
                $nam = (int) substr($den, 0, 4);
                $thang = (int) substr($den, 5, 2);
                $chup = $den === date('Y-m-t', strtotime($den)) && CoSoDuLieu::lay_gia_tri('SELECT da_dong FROM ky_khoa_so WHERE cong_ty_id = ? AND nam = ? AND thang = ?', [$ct, $nam, $thang]);
                $x = [];
                if ($chup) {
                    foreach (CoSoDuLieu::lay_tat_ca('SELECT kho_id, mat_hang_id, so_luong, gia_von FROM ky_khoa_so_ton WHERE cong_ty_id = ? AND nam = ? AND thang = ?', [$ct, $nam, $thang]) as $r) {
                        $x[] = ['kho_id' => (int) $r['kho_id'], 'mat_hang_id' => (int) $r['mat_hang_id'], 'so_luong' => (float) $r['so_luong'], 'gia_von' => (float) $r['gia_von']];
                    }
                } else {
                    $x = array_values(KhoService::ton_den_ngay($den));
                }
                $ten_mh = [];
                foreach (CoSoDuLieu::lay_tat_ca('SELECT m.id, m.ma, m.ten, v.ten AS dvt FROM mat_hang m LEFT JOIN don_vi_tinh v ON v.id = m.don_vi_id AND v.cong_ty_id = m.cong_ty_id WHERE m.cong_ty_id = ?', [$ct]) as $m) {
                    $ten_mh[(int) $m['id']] = $m;
                }
                $ten_kho = [];
                foreach (CoSoDuLieu::lay_tat_ca('SELECT id, ten FROM kho WHERE cong_ty_id = ?', [$ct]) as $k) {
                    $ten_kho[(int) $k['id']] = $k['ten'];
                }
                foreach ($x as $r) {
                    if (!in_array($r['kho_id'], $ids, true) || $r['so_luong'] == 0.0 || !isset($ten_mh[$r['mat_hang_id']])) {
                        continue;
                    }
                    $m = $ten_mh[$r['mat_hang_id']];
                    $dong[] = [$m['ten'], $m['ma'], (string) $m['dvt'], $ten_kho[$r['kho_id']] ?? '', $r['so_luong'], $r['gia_von'], round($r['so_luong'] * $r['gia_von'], 2)];
                }
                usort($dong, static fn(array $a, array $b): int => [$a[0], $a[3]] <=> [$b[0], $b[3]]);
            } else {
                foreach (CoSoDuLieu::lay_tat_ca(
                    "SELECT m.ma, m.ten, v.ten AS dvt, k.ten AS kho, t.so_luong, t.gia_von FROM ton_kho t JOIN mat_hang m ON m.id = t.mat_hang_id AND m.cong_ty_id = t.cong_ty_id
                       JOIN kho k ON k.id = t.kho_id AND k.cong_ty_id = t.cong_ty_id LEFT JOIN don_vi_tinh v ON v.id = m.don_vi_id AND v.cong_ty_id = m.cong_ty_id
                      WHERE t.cong_ty_id = ? AND t.kho_id IN ($in) AND t.so_luong <> 0 ORDER BY m.ten, k.ten LIMIT 3000", array_merge([$ct], $ids)
                ) as $x) {
                    $dong[] = [$x['ten'], $x['ma'], (string) $x['dvt'], $x['kho'], (float) $x['so_luong'], (float) $x['gia_von'], round((float) $x['so_luong'] * (float) $x['gia_von'], 2)];
                }
            }
        }
        $cot = [['Mặt hàng', 'ct'], ['Mã', 'ct'], ['ĐVT', 'ct'], ['Kho', 'ct'], ['Tồn', 'sl'], ['Giá vốn bình quân', 'tien'], ['Giá trị tồn', 'tien']];
        $tong = $this->tong($cot, $dong);
        if ($tong) {
            $tong[5] = '';
        }
        return ['tieu_de' => 'Giá trị tồn kho' . ($theo_ngay ? ' đến ' . date('d/m/Y', strtotime($den)) : ''), 'cot' => $cot, 'dong' => $dong, 'tong' => $tong, 'loc' => ['kho', 'den'],
            'ghi_chu' => 'Giá trị tồn = tồn × giá vốn bình quân gia quyền di động của từng kho (đã gồm chi phí bổ sung). Để trống ngày thì lấy tồn hiện tại; chọn ngày trong quá khứ thì lấy ảnh chụp lúc đóng tháng (nếu đúng cuối tháng đã đóng) hoặc dựng lại từ sổ kho.'];
    }

    private function tuoi_no(string $loai): array
    {
        $ct = CongTyHienTai::bat_buoc();
        if ($loai === 'khach') {
            [$pv, $pts] = PhamViDuLieu::dieu_kien('d', 'chi_nhanh_id', ['nguoi_phu_trach_id', 'nguoi_tao_id']);
            $sql = "SELECT dt.id, dt.ma, dt.ten, d.ngay_den_han, DATEDIFF(CURDATE(), d.ngay_den_han) AS tre,
                           d.tong_thanh_toan - d.tong_tra_lai - COALESCE((SELECT SUM(IF(p.loai = 'thu', p.so_tien_cong_no, -p.so_tien_cong_no)) FROM phieu_thu_chi p WHERE p.don_hang_id = d.id AND p.cong_ty_id = d.cong_ty_id AND p.da_ghi_so = 1 AND p.da_xoa = 0), 0) AS con
                      FROM don_hang_khach d JOIN doi_tac dt ON dt.id = d.khach_hang_id AND dt.cong_ty_id = d.cong_ty_id
                     WHERE d.cong_ty_id = ? AND d.da_xoa = 0 AND d.trang_thai IN ('dang_xu_ly','da_san_xuat_xong','da_giao_hang','hoan_tat') AND $pv";
            $tieu_de = 'Tuổi nợ phải thu';
            $nhan = 'Khách hàng';
        } else {
            [$pv, $pts] = PhamViDuLieu::dieu_kien('d', 'chi_nhanh_id', ['nguoi_phu_trach_id', 'nguoi_tao_id']);
            $sql = "SELECT dt.id, dt.ma, dt.ten, d.ngay_den_han, DATEDIFF(CURDATE(), d.ngay_den_han) AS tre,
                           d.tong_thanh_toan - d.tong_tra_lai - COALESCE((SELECT SUM(IF(p.loai = 'chi', p.so_tien_cong_no, -p.so_tien_cong_no)) FROM phieu_thu_chi p WHERE p.don_dat_ncc_id = d.id AND p.cong_ty_id = d.cong_ty_id AND p.da_ghi_so = 1 AND p.da_xoa = 0), 0) AS con
                      FROM don_dat_ncc d JOIN doi_tac dt ON dt.id = d.nha_cung_cap_id AND dt.cong_ty_id = d.cong_ty_id
                     WHERE d.cong_ty_id = ? AND d.da_xoa = 0 AND d.trang_thai IN ('dang_xu_ly','da_nhan_hang','hoan_tat') AND $pv";
            $tieu_de = 'Tuổi nợ phải trả';
            $nhan = 'Nhà cung cấp';
        }
        $nhom = [];
        foreach (CoSoDuLieu::lay_tat_ca($sql, array_merge([$ct], $pts)) as $x) {
            $con = round((float) $x['con'], 2);
            if ($con <= 0.004) {
                continue;
            }
            $tre = $x['tre'] === null ? 0 : (int) $x['tre'];
            $k = $tre <= 0 ? 0 : ($tre <= 30 ? 1 : ($tre <= 60 ? 2 : ($tre <= 90 ? 3 : 4)));
            $nhom[$x['id']] ??= ['ten' => $x['ten'], 'ma' => $x['ma'], 'b' => [0.0, 0.0, 0.0, 0.0, 0.0]];
            $nhom[$x['id']]['b'][$k] += $con;
        }
        $dong = array_map(static fn(array $g): array => [$g['ten'], $g['ma'], ...$g['b'], array_sum($g['b'])], array_values($nhom));
        usort($dong, static fn(array $a, array $b): int => $b[7] <=> $a[7]);
        $cot = [[$nhan, 'ct'], ['Mã', 'ct'], ['Chưa đến hạn', 'tien'], ['Quá 1–30 ngày', 'tien'], ['Quá 31–60 ngày', 'tien'], ['Quá 61–90 ngày', 'tien'], ['Quá trên 90 ngày', 'tien'], ['Tổng còn nợ', 'tien']];
        return ['tieu_de' => $tieu_de, 'cot' => $cot, 'dong' => $dong, 'tong' => $this->tong($cot, $dong), 'loc' => [], 'ghi_chu' => 'Tính theo từng đơn: giá trị sau trả lại trừ số đã thu/chi gắn với đơn đó. Khoản thu/chi không gắn đơn và điều chỉnh công nợ không nằm trong báo cáo này, nên tổng có thể khác màn hình Công nợ.'];
    }
}

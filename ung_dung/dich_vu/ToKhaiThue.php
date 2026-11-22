<?php
declare(strict_types=1);

/** Số liệu tờ khai thuế GTGT (đầu ra, đầu vào) và thuế TNCN đã khấu trừ của một kỳ. */
final class ToKhaiThue
{
    public const LOAI = ['gtgt' => 'Thuế GTGT', 'tncn' => 'Thuế TNCN', 'tndn' => 'Thuế TNDN', 'khac' => 'Thuế, phí khác'];

    /** @return array{0:string,1:string,2:int,3:int} từ ngày, đến ngày, tháng đầu, tháng cuối */
    public static function khoang(int $nam, string $loai_ky, int $ky): array
    {
        if ($loai_ky === 'quy') {
            $t1 = ($ky - 1) * 3 + 1;
            $t2 = $t1 + 2;
        } else {
            $t1 = $t2 = $ky;
        }
        $tu = sprintf('%04d-%02d-01', $nam, $t1);
        return [$tu, date('Y-m-t', strtotime(sprintf('%04d-%02d-01', $nam, $t2))), $t1, $t2];
    }

    private static function tong(string $bang, string $dieu_kien_them, string $tu, string $den, array $cot_chu): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('d', 'chi_nhanh_id', $cot_chu);
        $r = CoSoDuLieu::lay_mot("SELECT COUNT(*) AS so, COALESCE(SUM(d.tong_tien_hang - d.tong_chiet_khau),0) AS tien, COALESCE(SUM(d.tong_thue),0) AS thue FROM $bang d
            WHERE d.cong_ty_id = ? AND d.da_xoa = 0 AND $dieu_kien_them AND d.ngay BETWEEN ? AND ? AND $pv", array_merge([CongTyHienTai::bat_buoc(), $tu, $den], $pts));
        return ['so' => (int) $r['so'], 'tien' => (float) $r['tien'], 'thue' => (float) $r['thue']];
    }

    public static function tinh(int $nam, string $loai_ky, int $ky): array
    {
        [$tu, $den, $t1, $t2] = self::khoang($nam, $loai_ky, $ky);
        $ct = CongTyHienTai::bat_buoc();
        $ban = self::tong('don_hang_khach', "d.trang_thai NOT IN ('nhap', 'da_huy')", $tu, $den, ['nguoi_phu_trach_id', 'nguoi_tao_id']);
        $khach_tra = self::tong('tra_lai_hang_khach', 'd.da_ghi_so = 1', $tu, $den, ['nguoi_tao_id']);
        $mua = self::tong('hoa_don_nhan_hang', 'd.da_ghi_so = 1', $tu, $den, ['nguoi_tao_id']);
        $ncc_tra = self::tong('tra_lai_hang_ncc', 'd.da_ghi_so = 1', $tu, $den, ['nguoi_tao_id']);
        $ra = ['tien' => $ban['tien'] - $khach_tra['tien'], 'thue' => $ban['thue'] - $khach_tra['thue']];
        $vao = ['tien' => $mua['tien'] - $ncc_tra['tien'], 'thue' => $mua['thue'] - $ncc_tra['thue']];
        $chenh = round($ra['thue'] - $vao['thue'], 2);
        [$pv, $pts] = PhamViDuLieu::dieu_kien('p', 'chi_nhanh_id', []);
        $tncn = (float) CoSoDuLieu::lay_gia_tri('SELECT COALESCE(SUM(p.tong_thue),0) FROM bang_luong p WHERE p.cong_ty_id = ? AND p.da_xoa = 0 AND p.da_ghi_so = 1 AND p.nam = ? AND p.thang BETWEEN ? AND ? AND ' . $pv, array_merge([$ct, $nam, $t1, $t2], $pts));
        [$pvh, $ptsh] = PhamViDuLieu::dieu_kien('h', 'chi_nhanh_id', ['nguoi_tao_id']);
        $hd = CoSoDuLieu::lay_mot("SELECT COUNT(*) AS so, COALESCE(SUM(h.tong_thue),0) AS thue FROM hoa_don_gtgt h WHERE h.cong_ty_id = ? AND h.da_xoa = 0 AND h.trang_thai = 'da_phat_hanh' AND h.ngay BETWEEN ? AND ? AND $pvh", array_merge([$ct, $tu, $den], $ptsh));
        $da_nop = [];
        foreach (array_keys(self::LOAI) as $l) {
            $da_nop[$l] = (float) CoSoDuLieu::lay_gia_tri('SELECT COALESCE(SUM(n.so_tien),0) FROM nop_thue n JOIN phieu_thu_chi c ON c.id = n.phieu_chi_id AND c.cong_ty_id = n.cong_ty_id AND c.da_xoa = 0 AND c.da_ghi_so = 1
                WHERE n.cong_ty_id = ? AND n.da_xoa = 0 AND n.loai_thue = ? AND n.nam = ? AND n.thang BETWEEN ? AND ?', [$ct, $l, $nam, $t1, $t2]);
        }
        return ['tu' => $tu, 'den' => $den, 'ban' => $ban, 'khach_tra' => $khach_tra, 'mua' => $mua, 'ncc_tra' => $ncc_tra, 'ra' => $ra, 'vao' => $vao,
            'gtgt_phai_nop' => max(0.0, $chenh), 'gtgt_con_khau_tru' => max(0.0, -$chenh), 'tncn' => $tncn, 'da_nop' => $da_nop, 'hd_so' => (int) $hd['so'], 'hd_thue' => (float) $hd['thue'], 'theo_ts' => self::theo_thue_suat($tu, $den)];
    }

    /** Phân tích theo thuế suất (%): tiền chưa thuế và thuế đầu ra, đầu vào, đã trừ hàng trả lại. @return array<string,array{ra_tien:float,ra_thue:float,vao_tien:float,vao_thue:float}> */
    public static function theo_thue_suat(string $tu, string $den): array
    {
        $ct = CongTyHienTai::bat_buoc();
        $kq = [];
        $cong = static function (string $khoa_t, string $khoa_v, array $rows, int $dau) use (&$kq): void {
            foreach ($rows as $r) {
                $ts = rtrim(rtrim(number_format((float) $r['ts'], 2, '.', ''), '0'), '.') ?: '0';
                $kq[$ts] ??= ['ra_tien' => 0.0, 'ra_thue' => 0.0, 'vao_tien' => 0.0, 'vao_thue' => 0.0];
                $kq[$ts][$khoa_t] += $dau * (float) $r['tien'];
                $kq[$ts][$khoa_v] += $dau * (float) $r['thue'];
            }
        };
        [$pv, $pts] = PhamViDuLieu::dieu_kien('d', 'chi_nhanh_id', ['nguoi_phu_trach_id', 'nguoi_tao_id']);
        $cong('ra_tien', 'ra_thue', CoSoDuLieu::lay_tat_ca("SELECT l.thue_gtgt AS ts, SUM(l.thanh_tien) AS tien, SUM(ROUND(l.thanh_tien * l.thue_gtgt / 100, 2)) AS thue
            FROM don_hang_khach_dong l JOIN don_hang_khach d ON d.id = l.don_hang_id AND d.cong_ty_id = l.cong_ty_id
            WHERE d.cong_ty_id = ? AND d.da_xoa = 0 AND d.trang_thai NOT IN ('nhap', 'da_huy') AND d.ngay BETWEEN ? AND ? AND $pv GROUP BY l.thue_gtgt", array_merge([$ct, $tu, $den], $pts)), 1);
        $tra = [
            ['tra_lai_hang_khach', 'don_hang_khach_dong', 'ra_tien', 'ra_thue', -1],
            ['hoa_don_nhan_hang', 'don_dat_ncc_dong', 'vao_tien', 'vao_thue', 1],
            ['tra_lai_hang_ncc', 'don_dat_ncc_dong', 'vao_tien', 'vao_thue', -1],
        ];
        foreach ($tra as [$bang, $bang_don, $kt, $kv, $dau]) {
            [$pvp, $ptsp] = PhamViDuLieu::dieu_kien('p', 'chi_nhanh_id', ['nguoi_tao_id']);
            $cong($kt, $kv, CoSoDuLieu::lay_tat_ca("SELECT dd.thue_gtgt AS ts, SUM(l.thanh_tien) AS tien, SUM(l.tien_thue) AS thue
                FROM {$bang}_dong l JOIN $bang p ON p.id = l.phieu_id AND p.cong_ty_id = l.cong_ty_id JOIN $bang_don dd ON dd.id = l.don_dong_id AND dd.cong_ty_id = l.cong_ty_id
                WHERE p.cong_ty_id = ? AND p.da_xoa = 0 AND p.da_ghi_so = 1 AND p.ngay BETWEEN ? AND ? AND $pvp GROUP BY dd.thue_gtgt", array_merge([$ct, $tu, $den], $ptsp)), $dau);
        }
        ksort($kq, SORT_NUMERIC);
        return $kq;
    }
}

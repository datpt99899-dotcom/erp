<?php
declare(strict_types=1);

/** Đưa danh sách quyền khai báo trong cấu hình vào bảng quyen (chạy khi cài đặt hoặc khi thêm phân hệ mới). */
final class DongBoQuyen
{
    /** @return array<int,array{ma:string,phan_he:string,hanh_dong:string,ten:string,nhom:string}> */
    public static function danh_sach_khai_bao(): array
    {
        $ch = require GOC . '/ung_dung/cau_hinh/quyen.php';
        $nhan = $ch['hanh_dong'];
        $kq = [];
        foreach ($ch['phan_he'] as $khoa => [$ten, $nhom, $hanh_dong]) {
            foreach ($hanh_dong as $hd) {
                $kq[] = ['ma' => "$khoa.$hd", 'phan_he' => $khoa, 'hanh_dong' => $hd, 'ten' => $ten . ': ' . ($nhan[$hd] ?? $hd), 'nhom' => $nhom];
            }
        }
        foreach (self::danh_muc_chung() as $khoa => $dm) {
            foreach (['xem' => 'Xem', 'tao' => 'Tạo', 'sua' => 'Sửa', 'xoa' => 'Xóa'] as $hd => $nh) {
                $kq[] = [
                    'ma' => "danh_muc_chung.$khoa.$hd", 'phan_he' => "danh_muc_chung.$khoa", 'hanh_dong' => $hd,
                    'ten' => $dm['ten'] . ': ' . $nh, 'nhom' => 'Danh mục chung',
                ];
            }
        }
        return $kq;
    }

    /** Danh mục khu vực công ty dùng quyền riêng danh_muc_chung.<khóa>.*; chi_nhanh dùng quyền chi_nhanh.* */
    public static function danh_muc_chung(): array
    {
        $kq = [];
        foreach ((require GOC . '/ung_dung/cau_hinh/danh_muc_chung.php') as $khoa => $dm) {
            if (($dm['pham_vi'] ?? 'cong_ty') === 'cong_ty' && empty($dm['quyen_phan_he'])) {
                $kq[$khoa] = $dm;
            }
        }
        return $kq;
    }

    public static function dong_bo(): int
    {
        $them = 0;
        $thu_tu = 0;
        $ma_con = [];
        foreach (self::danh_sach_khai_bao() as $q) {
            $thu_tu++;
            $ma_con[] = $q['ma'];
            $them += CoSoDuLieu::thuc_thi(
                'INSERT INTO quyen (ma, phan_he, hanh_dong, ten, nhom, thu_tu) VALUES (?, ?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE phan_he = VALUES(phan_he), hanh_dong = VALUES(hanh_dong), ten = VALUES(ten), nhom = VALUES(nhom), thu_tu = VALUES(thu_tu)',
                [$q['ma'], $q['phan_he'], $q['hanh_dong'], $q['ten'], $q['nhom'], $thu_tu]
            ) === 1 ? 1 : 0;
        }
        // Quyền không còn khai báo thì gỡ (vai_tro_quyen tự xóa theo).
        if ($ma_con) {
            $in = implode(',', array_fill(0, count($ma_con), '?'));
            CoSoDuLieu::thuc_thi("DELETE FROM quyen WHERE ma NOT IN ($in)", $ma_con);
        }
        return $them;
    }

    /** Chuyển đặc tả 'xgu+danh_dau_san_xuat' thành danh sách mã quyền cho một phân hệ. */
    public static function mo_rong(string $phan_he, string $dac_ta): array
    {
        $ky_hieu = (require GOC . '/ung_dung/cau_hinh/quyen.php')['ky_hieu'];
        [$ky, $them] = array_pad(explode('+', $dac_ta, 2), 2, '');
        $kq = [];
        foreach (str_split($ky) as $k) {
            if (isset($ky_hieu[$k])) {
                $kq[] = "$phan_he." . $ky_hieu[$k];
            }
        }
        foreach (array_filter(explode('+', $them)) as $hd) {
            $kq[] = "$phan_he.$hd";
        }
        return $kq;
    }
}

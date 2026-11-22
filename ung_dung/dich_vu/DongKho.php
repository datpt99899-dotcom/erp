<?php
declare(strict_types=1);

/** Đọc và kiểm tra các dòng hàng của phiếu kho từ form (dùng cho phiếu chuyển kho và kiểm kê). */
final class DongKho
{
    /** @return array{0:array,1:string[]} dòng hợp lệ và lỗi */
    public static function doc(bool $cho_phep_khong): array
    {
        $loi = [];
        $dong = [];
        $gop = [];
        $ct = CongTyHienTai::bat_buoc();
        foreach (is_array($_POST['dong'] ?? null) ? $_POST['dong'] : [] as $d) {
            if (!is_array($d) || trim((string) ($d['mat_hang_id'] ?? '')) === '') {
                continue;
            }
            $mh = CoSoDuLieu::lay_mot('SELECT id, ma, ten, loai FROM mat_hang WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0', [(int) $d['mat_hang_id'], $ct]);
            $n = count($dong) + 1;
            if (!$mh) {
                $loi[] = "Dòng $n: mặt hàng không hợp lệ.";
                continue;
            }
            if ($mh['loai'] !== 'hang_hoa') {
                $loi[] = "Dòng $n: \"{$mh['ten']}\" là dịch vụ, không có tồn kho.";
                continue;
            }
            $sl = str_replace([',', ' '], '', trim((string) ($d['so_luong'] ?? '')));
            if (!is_numeric($sl) || (float) $sl < 0 || (float) $sl > 999999999 || (!$cho_phep_khong && (float) $sl <= 0)) {
                $loi[] = "Dòng $n ({$mh['ten']}): số lượng " . ($cho_phep_khong ? 'không được âm.' : 'phải lớn hơn 0.');
                continue;
            }
            if (isset($gop[$mh['id']])) {
                $loi[] = "Mặt hàng \"{$mh['ten']}\" xuất hiện hai lần, hãy gộp thành một dòng.";
                continue;
            }
            $gop[$mh['id']] = true;
            $dong[] = ['mat_hang_id' => (int) $mh['id'], 'so_luong' => round((float) $sl, 3)];
        }
        if (!$dong && !$loi) {
            $loi[] = 'Phiếu cần ít nhất một dòng hàng.';
        }
        return [$dong, $loi];
    }

    /** Bổ sung mã/tên/ĐVT cho các dòng form để hiển thị lại khi lỗi. */
    public static function lam_giau(array $dong): array
    {
        $hien = [];
        foreach ($dong as $d) {
            if (is_array($d) && trim((string) ($d['mat_hang_id'] ?? '')) !== '' && ($mh = CoSoDuLieu::lay_mot(
                'SELECT m.ma AS ma_mat_hang, m.ten AS ten_mat_hang, v.ten AS ten_don_vi FROM mat_hang m LEFT JOIN don_vi_tinh v ON v.id = m.don_vi_id AND v.cong_ty_id = m.cong_ty_id WHERE m.id = ? AND m.cong_ty_id = ?',
                [(int) $d['mat_hang_id'], CongTyHienTai::bat_buoc()]))) {
                $hien[] = $mh + $d;
            }
        }
        return $hien;
    }
}

<?php
declare(strict_types=1);

/**
 * Tồn kho. so_kho là sổ cái (mỗi lần nhập/xuất một dòng, có dấu), ton_kho là số dư hiện tại.
 * Xuất kho dùng UPDATE có điều kiện nên hai người xuất cùng lúc không thể làm tồn âm.
 * Phải gọi trong một giao dịch của chứng từ.
 */
final class TonKho
{
    /** @throws RuntimeException nếu xuất vượt tồn */
    public static function ghi(int $kho_id, int $mat_hang_id, float $so_luong, string $ngay, string $loai_ct, int $ct_id): void
    {
        $ct = CongTyHienTai::bat_buoc();
        $nd = XacThuc::nguoi_dung();
        if ($so_luong > 0) {
            CoSoDuLieu::thuc_thi(
                'INSERT INTO ton_kho (cong_ty_id, kho_id, mat_hang_id, so_luong) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE so_luong = so_luong + VALUES(so_luong)',
                [$ct, $kho_id, $mat_hang_id, $so_luong]
            );
        } elseif ($so_luong < 0) {
            $n = CoSoDuLieu::thuc_thi(
                'UPDATE ton_kho SET so_luong = so_luong - ? WHERE cong_ty_id = ? AND kho_id = ? AND mat_hang_id = ? AND so_luong >= ?',
                [-$so_luong, $ct, $kho_id, $mat_hang_id, -$so_luong]
            );
            if ($n !== 1) {
                $ten = (string) CoSoDuLieu::lay_gia_tri('SELECT ten FROM mat_hang WHERE id = ? AND cong_ty_id = ?', [$mat_hang_id, $ct]);
                throw new RuntimeException("Không đủ tồn kho cho \"$ten\" (còn " . rtrim(rtrim(number_format(self::ton($kho_id, $mat_hang_id), 3, '.', ''), '0'), '.') . ').');
            }
        } else {
            return;
        }
        CoSoDuLieu::thuc_thi(
            'INSERT INTO so_kho (cong_ty_id, kho_id, mat_hang_id, ngay, loai_chung_tu, chung_tu_id, so_luong, nguoi_tao_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [$ct, $kho_id, $mat_hang_id, $ngay, $loai_ct, $ct_id, $so_luong, $nd ? (int) $nd['id'] : null]
        );
    }

    /** Hoàn lại toàn bộ ảnh hưởng của một chứng từ (khi bỏ ghi sổ). Có thể làm tồn âm nếu hàng nhập đã bị xuất đi: khi đó báo lỗi. */
    public static function go(string $loai_ct, int $ct_id): void
    {
        $ct = CongTyHienTai::bat_buoc();
        $dong = CoSoDuLieu::lay_tat_ca(
            'SELECT kho_id, mat_hang_id, SUM(so_luong) AS sl FROM so_kho WHERE cong_ty_id = ? AND loai_chung_tu = ? AND chung_tu_id = ? GROUP BY kho_id, mat_hang_id',
            [$ct, $loai_ct, $ct_id]
        );
        foreach ($dong as $d) {
            $sl = (float) $d['sl'];
            if ($sl > 0) { // đã nhập: phải còn đủ hàng để rút lại
                $n = CoSoDuLieu::thuc_thi(
                    'UPDATE ton_kho SET so_luong = so_luong - ? WHERE cong_ty_id = ? AND kho_id = ? AND mat_hang_id = ? AND so_luong >= ?',
                    [$sl, $ct, (int) $d['kho_id'], (int) $d['mat_hang_id'], $sl]
                );
                if ($n !== 1) {
                    $ten = (string) CoSoDuLieu::lay_gia_tri('SELECT ten FROM mat_hang WHERE id = ?', [(int) $d['mat_hang_id']]);
                    throw new RuntimeException("Không bỏ ghi sổ được vì \"$ten\" đã được xuất đi, tồn hiện tại không đủ để rút lại.");
                }
            } elseif ($sl < 0) {
                CoSoDuLieu::thuc_thi(
                    'INSERT INTO ton_kho (cong_ty_id, kho_id, mat_hang_id, so_luong) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE so_luong = so_luong + VALUES(so_luong)',
                    [$ct, (int) $d['kho_id'], (int) $d['mat_hang_id'], -$sl]
                );
            }
        }
        CoSoDuLieu::thuc_thi('DELETE FROM so_kho WHERE cong_ty_id = ? AND loai_chung_tu = ? AND chung_tu_id = ?', [$ct, $loai_ct, $ct_id]);
    }

    public static function ton(int $kho_id, int $mat_hang_id): float
    {
        return (float) CoSoDuLieu::lay_gia_tri(
            'SELECT so_luong FROM ton_kho WHERE cong_ty_id = ? AND kho_id = ? AND mat_hang_id = ?', [CongTyHienTai::bat_buoc(), $kho_id, $mat_hang_id]
        );
    }
}

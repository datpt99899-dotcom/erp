<?php
declare(strict_types=1);

/** Lịch sử 20 trang gần nhất của từng người dùng (mục Lịch sử ở thanh bên phải). */
final class LichSu
{
    private const TOI_DA = 20;

    public static function ghi(string $tieu_de): void
    {
        $nd = XacThuc::nguoi_dung();
        if (!$nd) {
            return;
        }
        $duong_dan = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
        $duong_dan = substr($duong_dan, strlen(duong_dan_goc())) ?: '/';
        $truy_van = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_QUERY);
        if ($duong_dan === '/' || str_starts_with($duong_dan, '/thanh-phai') || str_starts_with($duong_dan, '/yeu-thich')) {
            return;
        }
        $day_du = $duong_dan . ($truy_van !== '' ? '?' . $truy_van : '');
        try {
            CoSoDuLieu::thuc_thi(
                'INSERT INTO lich_su_truy_cap (cong_ty_id, nguoi_dung_id, tieu_de, duong_dan, ngay_tao) VALUES (?, ?, ?, ?, NOW())
                 ON DUPLICATE KEY UPDATE tieu_de = VALUES(tieu_de), ngay_tao = NOW()',
                [$nd['cong_ty_id'], $nd['id'], mb_substr($tieu_de, 0, 150), mb_substr($day_du, 0, 300)]
            );
            CoSoDuLieu::thuc_thi(
                'DELETE FROM lich_su_truy_cap WHERE nguoi_dung_id = ? AND cong_ty_id = ? AND id NOT IN (
                    SELECT id FROM (SELECT id FROM lich_su_truy_cap WHERE nguoi_dung_id = ? AND cong_ty_id = ?
                                    ORDER BY ngay_tao DESC, id DESC LIMIT ' . self::TOI_DA . ') t)',
                [$nd['id'], $nd['cong_ty_id'], $nd['id'], $nd['cong_ty_id']]
            );
        } catch (\Throwable $loi) {
            Loi::ghi_nhat_ky($loi);
        }
    }

    /** @return array<int,array<string,mixed>> */
    public static function gan_day(int $so_luong = 20): array
    {
        $nd = XacThuc::nguoi_dung();
        if (!$nd) {
            return [];
        }
        return CoSoDuLieu::lay_tat_ca(
            'SELECT tieu_de, duong_dan, ngay_tao FROM lich_su_truy_cap WHERE nguoi_dung_id = ? AND cong_ty_id = ?
              ORDER BY ngay_tao DESC, id DESC LIMIT ' . max(1, $so_luong),
            [$nd['id'], $nd['cong_ty_id']]
        );
    }
}

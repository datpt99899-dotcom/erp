<?php
declare(strict_types=1);

/** Sự kiện chăm sóc khách: gọi điện, gặp mặt, gửi báo giá… có hạn nhắc và trạng thái hoàn thành. */
final class SuKienCrmMo extends Model
{
    protected string $bang = 'su_kien_crm';
    protected array $cot_ghi = ['loai', 'tieu_de', 'noi_dung', 'chi_nhanh_id', 'khach_hang_id', 'co_hoi_id', 'han', 'da_xong', 'ngay_xong'];

    public const LOAI = ['goi_dien' => 'Gọi điện', 'gap_mat' => 'Gặp mặt', 'email' => 'Gửi email', 'bao_gia' => 'Gửi báo giá', 'khac' => 'Khác'];

    private function loc(array $f): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('s', 'chi_nhanh_id', ['nguoi_tao_id']);
        $dk = ['s.cong_ty_id = ?', 's.da_xoa = 0', $pv];
        $ts = array_merge([$this->cong_ty_id()], $pts);
        if (isset(self::LOAI[$f['loai'] ?? ''])) {
            $dk[] = 's.loai = ?';
            $ts[] = $f['loai'];
        }
        if (($f['tt'] ?? '') === 'xong') {
            $dk[] = 's.da_xong = 1';
        } elseif (($f['tt'] ?? '') === 'chua') {
            $dk[] = 's.da_xong = 0';
        } elseif (($f['tt'] ?? '') === 'qua_han') {
            $dk[] = 's.da_xong = 0 AND s.han IS NOT NULL AND s.han < CURDATE()';
        }
        if ((int) ($f['khach_hang'] ?? 0) > 0) {
            $dk[] = 's.khach_hang_id = ?';
            $ts[] = (int) $f['khach_hang'];
        }
        if ((int) ($f['co_hoi'] ?? 0) > 0) {
            $dk[] = 's.co_hoi_id = ?';
            $ts[] = (int) $f['co_hoi'];
        }
        if (($f['q'] ?? '') !== '') {
            $k = '%' . addcslashes((string) $f['q'], '%_\\') . '%';
            $dk[] = '(s.tieu_de LIKE ? OR s.noi_dung LIKE ? OR dt.ten LIKE ?)';
            array_push($ts, $k, $k, $k);
        }
        return [implode(' AND ', $dk), $ts];
    }

    private const TU = 'FROM su_kien_crm s LEFT JOIN doi_tac dt ON dt.id = s.khach_hang_id AND dt.cong_ty_id = s.cong_ty_id LEFT JOIN co_hoi_ban_hang ch ON ch.id = s.co_hoi_id AND ch.cong_ty_id = s.cong_ty_id';

    public function tim_kiem(array $f, int $gh, int $lech): array
    {
        [$dk, $ts] = $this->loc($f);
        return CoSoDuLieu::lay_tat_ca('SELECT s.*, dt.ten AS ten_khach_hang, ch.ten AS ten_co_hoi, ch.so AS so_co_hoi ' . self::TU . " WHERE $dk ORDER BY s.da_xong ASC, (s.han IS NULL), s.han ASC, s.id DESC LIMIT " . max(1, $gh) . ' OFFSET ' . max(0, $lech), $ts);
    }

    public function dem_tim_kiem(array $f): int
    {
        [$dk, $ts] = $this->loc($f);
        return (int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) ' . self::TU . " WHERE $dk", $ts);
    }

    public function tim_cho_man_hinh(int $id): ?array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('s', 'chi_nhanh_id', ['nguoi_tao_id']);
        return CoSoDuLieu::lay_mot(
            'SELECT s.*, dt.ten AS ten_khach_hang, ch.ten AS ten_co_hoi ' . self::TU . ' WHERE s.id = ? AND s.cong_ty_id = ? AND s.da_xoa = 0 AND ' . $pv,
            array_merge([$id, $this->cong_ty_id()], $pts)
        );
    }

    public function dem_qua_han(): int
    {
        [$dk, $ts] = $this->loc(['tt' => 'qua_han']);
        return (int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) ' . self::TU . " WHERE $dk", $ts);
    }
}

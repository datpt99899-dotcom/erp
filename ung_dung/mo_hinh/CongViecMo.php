<?php
declare(strict_types=1);

/** Công việc giao cho một người, có hạn, mức ưu tiên, trạng thái; có thể gắn với khách hàng hoặc cơ hội. */
final class CongViecMo extends Model
{
    protected string $bang = 'cong_viec';
    protected array $cot_ghi = ['tieu_de', 'mo_ta', 'nguoi_nhan_id', 'han', 'uu_tien', 'trang_thai', 'ngay_xong', 'khach_hang_id', 'co_hoi_id'];

    public const TRANG_THAI = ['moi' => 'Mới', 'dang_lam' => 'Đang làm', 'xong' => 'Xong', 'huy' => 'Hủy'];
    public const UU_TIEN = ['thap' => 'Thấp', 'trung_binh' => 'Trung bình', 'cao' => 'Cao'];

    private function loc(array $f): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('c', null, ['nguoi_tao_id', 'nguoi_nhan_id']);
        $dk = ['c.cong_ty_id = ?', 'c.da_xoa = 0', $pv];
        $ts = array_merge([$this->cong_ty_id()], $pts);
        if (!empty($f['toi'])) {
            $dk[] = 'c.nguoi_nhan_id = ?';
            $ts[] = (int) XacThuc::nguoi_dung()['id'];
        }
        if ((int) ($f['nguoi_nhan'] ?? 0) > 0) {
            $dk[] = 'c.nguoi_nhan_id = ?';
            $ts[] = (int) $f['nguoi_nhan'];
        }
        $tt = $f['tt'] ?? '';
        if (isset(self::TRANG_THAI[$tt])) {
            $dk[] = 'c.trang_thai = ?';
            $ts[] = $tt;
        } elseif ($tt === 'dang_mo') {
            $dk[] = "c.trang_thai IN ('moi','dang_lam')";
        } elseif ($tt === 'qua_han') {
            $dk[] = "c.trang_thai IN ('moi','dang_lam') AND c.han IS NOT NULL AND c.han < CURDATE()";
        }
        if (isset(self::UU_TIEN[$f['uu_tien'] ?? ''])) {
            $dk[] = 'c.uu_tien = ?';
            $ts[] = $f['uu_tien'];
        }
        if ((int) ($f['co_hoi'] ?? 0) > 0) {
            $dk[] = 'c.co_hoi_id = ?';
            $ts[] = (int) $f['co_hoi'];
        }
        if (($f['q'] ?? '') !== '') {
            $k = '%' . addcslashes((string) $f['q'], '%_\\') . '%';
            $dk[] = '(c.tieu_de LIKE ? OR c.mo_ta LIKE ?)';
            array_push($ts, $k, $k);
        }
        return [implode(' AND ', $dk), $ts];
    }

    private const TU = 'FROM cong_viec c JOIN nguoi_dung nn ON nn.id = c.nguoi_nhan_id LEFT JOIN nguoi_dung ng ON ng.id = c.nguoi_tao_id LEFT JOIN doi_tac dt ON dt.id = c.khach_hang_id AND dt.cong_ty_id = c.cong_ty_id LEFT JOIN co_hoi_ban_hang ch ON ch.id = c.co_hoi_id AND ch.cong_ty_id = c.cong_ty_id';
    private const COT = 'c.*, nn.ho_ten AS ten_nguoi_nhan, ng.ho_ten AS ten_nguoi_giao, dt.ten AS ten_khach_hang, ch.ten AS ten_co_hoi, ch.so AS so_co_hoi';

    public function tim_kiem(array $f, int $gh, int $lech): array
    {
        [$dk, $ts] = $this->loc($f);
        return CoSoDuLieu::lay_tat_ca('SELECT ' . self::COT . ' ' . self::TU . " WHERE $dk ORDER BY (c.trang_thai IN ('xong','huy')), (c.han IS NULL), c.han ASC, c.id DESC LIMIT " . max(1, $gh) . ' OFFSET ' . max(0, $lech), $ts);
    }

    public function dem_tim_kiem(array $f): int
    {
        [$dk, $ts] = $this->loc($f);
        return (int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) ' . self::TU . " WHERE $dk", $ts);
    }

    public function tim_cho_man_hinh(int $id): ?array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('c', null, ['nguoi_tao_id', 'nguoi_nhan_id']);
        return CoSoDuLieu::lay_mot('SELECT ' . self::COT . ' ' . self::TU . ' WHERE c.id = ? AND c.cong_ty_id = ? AND c.da_xoa = 0 AND ' . $pv, array_merge([$id, $this->cong_ty_id()], $pts));
    }

    /** Người dùng đang hoạt động của công ty hiện tại, để chọn người nhận. */
    public static function nguoi_nhan_duoc_chon(): array
    {
        return CoSoDuLieu::lay_tat_ca('SELECT id, ho_ten FROM nguoi_dung WHERE cong_ty_id = ? AND da_xoa = 0 AND dang_hoat_dong = 1 ORDER BY ho_ten', [CongTyHienTai::bat_buoc()]);
    }

    /** Số việc quá hạn của riêng người dùng hiện tại (nhắc ở bảng điều khiển). */
    public static function dem_qua_han_cua_toi(): int
    {
        return (int) CoSoDuLieu::lay_gia_tri("SELECT COUNT(*) FROM cong_viec WHERE cong_ty_id = ? AND da_xoa = 0 AND nguoi_nhan_id = ? AND trang_thai IN ('moi','dang_lam') AND han IS NOT NULL AND han < CURDATE()", [CongTyHienTai::bat_buoc(), (int) XacThuc::nguoi_dung()['id']]);
    }
}

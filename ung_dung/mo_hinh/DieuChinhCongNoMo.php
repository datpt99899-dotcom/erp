<?php
declare(strict_types=1);

/** Phiếu điều chỉnh công nợ: tăng hoặc giảm số nợ của một khách hàng/nhà cung cấp (xóa nợ, nợ đầu kỳ, chênh lệch…). Ghi sổ mới có hiệu lực. */
final class DieuChinhCongNoMo extends Model
{
    protected string $bang = 'dieu_chinh_cong_no';
    protected array $cot_ghi = ['so', 'ngay', 'chi_nhanh_id', 'doi_tac_id', 'nhom_cong_no', 'kieu', 'so_tien', 'ly_do', 'da_ghi_so'];
    protected array $cot_giai_phong = ['so'];

    private function loc(array $f): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('p', 'chi_nhanh_id', ['nguoi_tao_id']);
        $dk = ['p.cong_ty_id = ?', 'p.da_xoa = 0', $pv];
        $ts = array_merge([$this->cong_ty_id()], $pts);
        if (in_array($f['nhom'] ?? '', ['khach_hang', 'nha_cung_cap'], true)) {
            $dk[] = 'p.nhom_cong_no = ?';
            $ts[] = $f['nhom'];
        }
        if ((int) ($f['doi_tac'] ?? 0) > 0) {
            $dk[] = 'p.doi_tac_id = ?';
            $ts[] = (int) $f['doi_tac'];
        }
        if (($f['tt'] ?? '') === 'da_ghi') {
            $dk[] = 'p.da_ghi_so = 1';
        } elseif (($f['tt'] ?? '') === 'nhap') {
            $dk[] = 'p.da_ghi_so = 0';
        }
        if (($f['q'] ?? '') !== '') {
            $k = '%' . addcslashes((string) $f['q'], '%_\\') . '%';
            $dk[] = '(p.so LIKE ? OR dt.ten LIKE ? OR p.ly_do LIKE ?)';
            array_push($ts, $k, $k, $k);
        }
        return [implode(' AND ', $dk), $ts];
    }

    private const TU = 'FROM dieu_chinh_cong_no p JOIN doi_tac dt ON dt.id = p.doi_tac_id AND dt.cong_ty_id = p.cong_ty_id';

    public function tim_kiem(array $f, int $gh, int $lech): array
    {
        [$dk, $ts] = $this->loc($f);
        return CoSoDuLieu::lay_tat_ca('SELECT p.*, dt.ten AS ten_doi_tac, dt.ma AS ma_doi_tac ' . self::TU . " WHERE $dk ORDER BY p.ngay DESC, p.id DESC LIMIT " . max(1, $gh) . ' OFFSET ' . max(0, $lech), $ts);
    }

    public function dem_tim_kiem(array $f): int
    {
        [$dk, $ts] = $this->loc($f);
        return (int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) ' . self::TU . " WHERE $dk", $ts);
    }

    public function tim_cho_man_hinh(int $id): ?array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('p', 'chi_nhanh_id', ['nguoi_tao_id']);
        return CoSoDuLieu::lay_mot(
            'SELECT p.*, dt.ten AS ten_doi_tac, dt.ma AS ma_doi_tac, dt.la_khach_hang, dt.la_nha_cung_cap, cn.ten AS ten_chi_nhanh ' . self::TU
            . ' LEFT JOIN chi_nhanh cn ON cn.id = p.chi_nhanh_id AND cn.cong_ty_id = p.cong_ty_id WHERE p.id = ? AND p.cong_ty_id = ? AND p.da_xoa = 0 AND ' . $pv,
            array_merge([$id, $this->cong_ty_id()], $pts)
        );
    }
}

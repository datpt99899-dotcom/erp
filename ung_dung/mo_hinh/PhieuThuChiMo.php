<?php
declare(strict_types=1);

final class PhieuThuChiMo extends Model
{
    protected string $bang = 'phieu_thu_chi';
    protected array $cot_ghi = ['so', 'loai', 'ngay', 'chi_nhanh_id', 'tai_khoan_id', 'doi_tac_id', 'don_hang_id', 'don_dat_ncc_id', 'nhom_cong_no', 'ly_do_id', 'so_tien', 'tien_te_id', 'ty_gia', 'so_tien_ngoai_te', 'so_tien_cong_no', 'dien_giai', 'da_ghi_so'];
    protected array $cot_giai_phong = ['so'];

    private function loc(array $f): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('p', 'chi_nhanh_id', ['nguoi_tao_id']);
        $dk = ['p.cong_ty_id = ?', 'p.da_xoa = 0', $pv];
        $ts = array_merge([$this->cong_ty_id()], $pts);
        if (in_array($f['loai'] ?? '', ['thu', 'chi'], true)) {
            $dk[] = 'p.loai = ?';
            $ts[] = $f['loai'];
        }
        foreach (['quy' => 'tai_khoan_id', 'doi_tac' => 'doi_tac_id', 'don_hang' => 'don_hang_id', 'don_dat_ncc' => 'don_dat_ncc_id'] as $k => $cot) {
            if ((int) ($f[$k] ?? 0) > 0) {
                $dk[] = "p.$cot = ?";
                $ts[] = (int) $f[$k];
            }
        }
        if (in_array($f['nhom'] ?? '', ['khach_hang', 'nha_cung_cap'], true)) {
            $dk[] = 'p.nhom_cong_no = ?';
            $ts[] = $f['nhom'];
        }
        if (($f['tt'] ?? '') === 'da_ghi') {
            $dk[] = 'p.da_ghi_so = 1';
        } elseif (($f['tt'] ?? '') === 'nhap') {
            $dk[] = 'p.da_ghi_so = 0';
        }
        if (($f['q'] ?? '') !== '') {
            $k = '%' . addcslashes((string) $f['q'], '%_\\') . '%';
            $dk[] = '(p.so LIKE ? OR p.dien_giai LIKE ? OR dt.ten LIKE ? OR d.so LIKE ? OR dn.so LIKE ?)';
            array_push($ts, $k, $k, $k, $k, $k);
        }
        foreach (['tu' => '>=', 'den' => '<='] as $k => $op) {
            if (KiemTra::ngay((string) ($f[$k] ?? ''))) {
                $dk[] = "p.ngay $op ?";
                $ts[] = $f[$k];
            }
        }
        return [implode(' AND ', $dk), $ts];
    }

    private const TU = 'FROM phieu_thu_chi p LEFT JOIN doi_tac dt ON dt.id = p.doi_tac_id AND dt.cong_ty_id = p.cong_ty_id
                        LEFT JOIN don_hang_khach d ON d.id = p.don_hang_id AND d.cong_ty_id = p.cong_ty_id
                        LEFT JOIN don_dat_ncc dn ON dn.id = p.don_dat_ncc_id AND dn.cong_ty_id = p.cong_ty_id
                        LEFT JOIN tai_khoan_quy q ON q.id = p.tai_khoan_id AND q.cong_ty_id = p.cong_ty_id
                        LEFT JOIN ly_do_thu_chi ld ON ld.id = p.ly_do_id AND ld.cong_ty_id = p.cong_ty_id';

    public function tim_kiem(array $f, int $gh, int $lech): array
    {
        [$dk, $ts] = $this->loc($f);
        return CoSoDuLieu::lay_tat_ca(
            'SELECT p.*, dt.ten AS ten_doi_tac, COALESCE(d.so, dn.so) AS so_don, (SELECT tt.ma FROM tien_te tt WHERE tt.id = p.tien_te_id) AS ma_tien_te, q.ten AS ten_quy, ld.ten AS ten_ly_do ' . self::TU . " WHERE $dk ORDER BY p.ngay DESC, p.id DESC LIMIT " . max(1, $gh) . ' OFFSET ' . max(0, $lech), $ts
        );
    }

    public function dem_tim_kiem(array $f): int
    {
        [$dk, $ts] = $this->loc($f);
        return (int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) ' . self::TU . " WHERE $dk", $ts);
    }

    /** Tổng thu và tổng chi của các phiếu đã ghi sổ khớp bộ lọc. */
    public function tong_loc(array $f): array
    {
        [$dk, $ts] = $this->loc($f);
        $r = CoSoDuLieu::lay_mot(
            "SELECT COALESCE(SUM(IF(p.loai = 'thu', p.so_tien, 0)), 0) AS thu, COALESCE(SUM(IF(p.loai = 'chi', p.so_tien, 0)), 0) AS chi " . self::TU . " WHERE $dk AND p.da_ghi_so = 1", $ts
        );
        return ['thu' => (float) $r['thu'], 'chi' => (float) $r['chi']];
    }

    public function tim_cho_man_hinh(int $id): ?array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('p', 'chi_nhanh_id', ['nguoi_tao_id']);
        return CoSoDuLieu::lay_mot(
            'SELECT p.*, dt.ten AS ten_doi_tac, dt.ma AS ma_doi_tac, COALESCE(d.so, dn.so) AS so_don, (SELECT tt.ma FROM tien_te tt WHERE tt.id = p.tien_te_id) AS ma_tien_te, q.ten AS ten_quy, ld.ten AS ten_ly_do, cn.ten AS ten_chi_nhanh ' . self::TU
            . ' LEFT JOIN chi_nhanh cn ON cn.id = p.chi_nhanh_id AND cn.cong_ty_id = p.cong_ty_id'
            . " WHERE p.id = ? AND p.cong_ty_id = ? AND p.da_xoa = 0 AND $pv", array_merge([$id, $this->cong_ty_id()], $pts)
        );
    }

    /** Số dư quỹ = số dư đầu + thu đã ghi sổ - chi đã ghi sổ. */
    public function so_du_quy(int $quy_id): float
    {
        return (float) CoSoDuLieu::lay_gia_tri(
            'SELECT q.so_du_dau + COALESCE((SELECT SUM(IF(p.loai = \'thu\', p.so_tien, -p.so_tien)) FROM phieu_thu_chi p
                                             WHERE p.tai_khoan_id = q.id AND p.cong_ty_id = q.cong_ty_id AND p.da_ghi_so = 1 AND p.da_xoa = 0), 0)
               FROM tai_khoan_quy q WHERE q.id = ? AND q.cong_ty_id = ?', [$quy_id, $this->cong_ty_id()]
        );
    }

    /** @return array<int,array<string,mixed>> các quỹ kèm số dư hiện tại */
    /** Mã lý do thu chi đầu tiên thuộc một nhóm (dùng khi hệ thống tự tạo phiếu: trả lương, nộp thuế). */
    public static function ly_do_theo_nhom(string $nhom): ?int
    {
        $id = CoSoDuLieu::lay_gia_tri('SELECT id FROM ly_do_thu_chi WHERE cong_ty_id = ? AND nhom = ? ORDER BY id LIMIT 1', [CongTyHienTai::bat_buoc(), $nhom]);
        return $id === null || $id === false ? null : (int) $id;
    }

    public function cac_quy(): array
    {
        return CoSoDuLieu::lay_tat_ca(
            'SELECT q.id, q.ma, q.ten, q.loai, q.dang_hoat_dong, q.so_du_dau + COALESCE((SELECT SUM(IF(p.loai = \'thu\', p.so_tien, -p.so_tien)) FROM phieu_thu_chi p
                    WHERE p.tai_khoan_id = q.id AND p.cong_ty_id = q.cong_ty_id AND p.da_ghi_so = 1 AND p.da_xoa = 0), 0) AS so_du
               FROM tai_khoan_quy q WHERE q.cong_ty_id = ? AND q.da_xoa = 0 ORDER BY q.thu_tu, q.ten', [$this->cong_ty_id()]
        );
    }
}

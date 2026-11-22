<?php
declare(strict_types=1);

final class BangGiaMo extends Model
{
    protected string $bang = 'bang_gia';
    protected array $cot_ghi = ['ten', 'loai', 'doi_tac_id', 'nhom_doi_tac_id', 'tu_ngay', 'den_ngay', 'dang_ap_dung', 'ghi_chu'];

    private const TU = 'FROM bang_gia b LEFT JOIN doi_tac d ON d.id = b.doi_tac_id AND d.cong_ty_id = b.cong_ty_id LEFT JOIN nhom_doi_tac n ON n.id = b.nhom_doi_tac_id AND n.cong_ty_id = b.cong_ty_id';

    private function loc(string $loai, array $f): array
    {
        $dk = ['b.cong_ty_id = ?', 'b.da_xoa = 0', 'b.loai = ?'];
        $ts = [$this->cong_ty_id(), $loai];
        if (($f['q'] ?? '') !== '') {
            $dk[] = 'b.ten LIKE ?';
            $ts[] = '%' . addcslashes((string) $f['q'], '%_\\') . '%';
        }
        if (($f['tt'] ?? '') === 'ap_dung') {
            $dk[] = 'b.dang_ap_dung = 1';
        } elseif (($f['tt'] ?? '') === 'ngung') {
            $dk[] = 'b.dang_ap_dung = 0';
        }
        return [implode(' AND ', $dk), $ts];
    }

    public function tim_kiem(string $loai, array $f, int $gh, int $lech): array
    {
        [$dk, $ts] = $this->loc($loai, $f);
        return CoSoDuLieu::lay_tat_ca('SELECT b.*, d.ten AS ten_doi_tac, n.ten AS ten_nhom, (SELECT COUNT(*) FROM bang_gia_dong x WHERE x.bang_gia_id = b.id) AS so_dong ' . self::TU . " WHERE $dk ORDER BY b.id DESC LIMIT " . max(1, $gh) . ' OFFSET ' . max(0, $lech), $ts);
    }

    public function dem_tim_kiem(string $loai, array $f): int
    {
        [$dk, $ts] = $this->loc($loai, $f);
        return (int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) ' . self::TU . " WHERE $dk", $ts);
    }

    public function tim_cho_man_hinh(int $id, string $loai): ?array
    {
        return CoSoDuLieu::lay_mot('SELECT b.*, d.ten AS ten_doi_tac ' . self::TU . ' WHERE b.id = ? AND b.cong_ty_id = ? AND b.da_xoa = 0 AND b.loai = ?', [$id, $this->cong_ty_id(), $loai]);
    }

    public function dong_cua(int $id): array
    {
        return CoSoDuLieu::lay_tat_ca('SELECT g.*, m.ma AS ma_mat_hang, m.ten AS ten_mat_hang, v.ten AS ten_don_vi FROM bang_gia_dong g JOIN mat_hang m ON m.id = g.mat_hang_id AND m.cong_ty_id = g.cong_ty_id
            LEFT JOIN don_vi_tinh v ON v.id = m.don_vi_id AND v.cong_ty_id = m.cong_ty_id WHERE g.bang_gia_id = ? AND g.cong_ty_id = ? ORDER BY g.so_dong', [$id, $this->cong_ty_id()]);
    }

    public function dat_dong(int $id, array $dong): void
    {
        $ct = $this->cong_ty_id();
        CoSoDuLieu::thuc_thi('DELETE FROM bang_gia_dong WHERE bang_gia_id = ? AND cong_ty_id = ?', [$id, $ct]);
        foreach (array_values($dong) as $i => $d) {
            CoSoDuLieu::thuc_thi('INSERT INTO bang_gia_dong (cong_ty_id, bang_gia_id, so_dong, mat_hang_id, so_luong_tu, don_gia) VALUES (?, ?, ?, ?, ?, ?)', [$ct, $id, $i + 1, $d['mat_hang_id'], $d['so_luong_tu'], $d['don_gia']]);
        }
    }

    public static function nhom(): array
    {
        return CoSoDuLieu::lay_tat_ca('SELECT id, ten FROM nhom_doi_tac WHERE cong_ty_id = ? AND da_xoa = 0 ORDER BY ten', [CongTyHienTai::bat_buoc()]);
    }

    public static function doi_tac(string $loai): array
    {
        $cot = $loai === 'ban' ? 'la_khach_hang' : 'la_nha_cung_cap';
        return CoSoDuLieu::lay_tat_ca("SELECT id, ma, ten FROM doi_tac WHERE cong_ty_id = ? AND da_xoa = 0 AND $cot = 1 ORDER BY ten LIMIT 1000", [CongTyHienTai::bat_buoc()]);
    }
}

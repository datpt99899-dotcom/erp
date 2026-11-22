<?php
declare(strict_types=1);

final class MatHangMo extends Model
{
    protected string $bang = 'mat_hang';
    protected array $cot_ghi = ['ma', 'ten', 'loai', 'nhom_id', 'don_vi_id', 'gia_ban', 'gia_mua', 'thue_suat_id', 'ton_toi_thieu', 'ma_vach', 'mo_ta', 'dang_hoat_dong'];
    protected array $cot_giai_phong = ['ma', 'ma_vach'];

    private function loc(array $f): array
    {
        $dk = ['m.cong_ty_id = ?', 'm.da_xoa = 0'];
        $ts = [$this->cong_ty_id()];
        if (($f['q'] ?? '') !== '') {
            $k = '%' . addcslashes((string) $f['q'], '%_\\') . '%';
            $dk[] = '(m.ten LIKE ? OR m.ma LIKE ? OR m.ma_vach LIKE ?)';
            array_push($ts, $k, $k, $k);
        }
        if ((int) ($f['nhom'] ?? 0) > 0) {
            $ds = [(int) $f['nhom']];
            $tat_ca = CoSoDuLieu::lay_tat_ca('SELECT id, nhom_cha_id FROM nhom_mat_hang WHERE cong_ty_id = ? AND da_xoa = 0', [$this->cong_ty_id()]);
            do {
                $them = false;
                foreach ($tat_ca as $n) {
                    if ($n['nhom_cha_id'] !== null && in_array((int) $n['nhom_cha_id'], $ds, true) && !in_array((int) $n['id'], $ds, true)) {
                        $ds[] = (int) $n['id'];
                        $them = true;
                    }
                }
            } while ($them);
            $dk[] = 'm.nhom_id IN (' . implode(',', array_fill(0, count($ds), '?')) . ')';
            $ts = array_merge($ts, $ds);
        }
        if (in_array($f['loai'] ?? '', ['hang_hoa', 'dich_vu'], true)) {
            $dk[] = 'm.loai = ?';
            $ts[] = $f['loai'];
        }
        if (($f['tt'] ?? '') === 'hoat_dong') {
            $dk[] = 'm.dang_hoat_dong = 1';
        } elseif (($f['tt'] ?? '') === 'ngung') {
            $dk[] = 'm.dang_hoat_dong = 0';
        }
        return [implode(' AND ', $dk), $ts];
    }

    public function tim_kiem(array $f, int $gioi_han, int $lech): array
    {
        [$dk, $ts] = $this->loc($f);
        return CoSoDuLieu::lay_tat_ca(
            "SELECT m.*, n.ten AS ten_nhom, v.ten AS ten_don_vi, t.ty_le AS ty_le_thue
               FROM mat_hang m
               LEFT JOIN nhom_mat_hang n ON n.id = m.nhom_id AND n.cong_ty_id = m.cong_ty_id
               LEFT JOIN don_vi_tinh v ON v.id = m.don_vi_id AND v.cong_ty_id = m.cong_ty_id
               LEFT JOIN thue_suat t ON t.id = m.thue_suat_id AND t.cong_ty_id = m.cong_ty_id
              WHERE $dk ORDER BY m.ten ASC, m.id ASC LIMIT " . max(1, $gioi_han) . ' OFFSET ' . max(0, $lech),
            $ts
        );
    }

    public function dem_tim_kiem(array $f): int
    {
        [$dk, $ts] = $this->loc($f);
        return (int) CoSoDuLieu::lay_gia_tri("SELECT COUNT(*) FROM mat_hang m WHERE $dk", $ts);
    }

    public function da_ton_tai(string $cot, string $gia_tri, ?int $tru_id = null): bool
    {
        if (!in_array($cot, ['ma', 'ma_vach'], true)) {
            throw new \InvalidArgumentException('Cột không hợp lệ.');
        }
        return (int) CoSoDuLieu::lay_gia_tri(
            "SELECT COUNT(*) FROM mat_hang WHERE cong_ty_id = ? AND da_xoa = 0 AND $cot = ?" . ($tru_id ? ' AND id <> ' . (int) $tru_id : ''),
            [$this->cong_ty_id(), $gia_tri]
        ) > 0;
    }

    public function dang_dung(int $id): array
    {
        $kq = [];
        foreach ([['don_hang_khach_dong', 'mat_hang_id', 'đơn hàng của khách'], ['don_dat_ncc_dong', 'mat_hang_id', 'đơn đặt nhà cung cấp'],
                  ['phieu_xuat_kho_dong', 'mat_hang_id', 'phiếu xuất kho'], ['phieu_kho_dong', 'mat_hang_id', 'phiếu nhập, xuất kho'], ['so_kho', 'mat_hang_id', 'sổ kho']] as [$b, $c, $nhan]) {
            if (!CoSoDuLieu::co_bang($b)) {
                continue;
            }
            $n = (int) CoSoDuLieu::lay_gia_tri("SELECT COUNT(*) FROM `$b` WHERE `$c` = ? AND cong_ty_id = ?", [$id, $this->cong_ty_id()]);
            if ($n > 0) {
                $kq[$nhan] = $n;
            }
        }
        return $kq;
    }

    /** Gợi ý khi gõ ở dòng đơn hàng. */
    public function goi_y(string $q, int $gioi_han = 15): array
    {
        $k = '%' . addcslashes($q, '%_\\') . '%';
        return CoSoDuLieu::lay_tat_ca(
            'SELECT m.id, m.ma, m.ten, m.don_vi_id, m.gia_ban, m.gia_mua, m.thue_suat_id, v.ten AS ten_don_vi, COALESCE(t.ty_le, 0) AS ty_le_thue
               FROM mat_hang m LEFT JOIN don_vi_tinh v ON v.id = m.don_vi_id AND v.cong_ty_id = m.cong_ty_id
               LEFT JOIN thue_suat t ON t.id = m.thue_suat_id AND t.cong_ty_id = m.cong_ty_id
              WHERE m.cong_ty_id = ? AND m.da_xoa = 0 AND m.dang_hoat_dong = 1 AND (m.ten LIKE ? OR m.ma LIKE ? OR m.ma_vach LIKE ?)
              ORDER BY m.ten LIMIT ' . $gioi_han,
            [$this->cong_ty_id(), $k, $k, $k]
        );
    }
}

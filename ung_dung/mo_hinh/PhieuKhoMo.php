<?php
declare(strict_types=1);

/** Phiếu nhập / xuất kho khác (không gắn đơn hàng): nhập đầu kỳ, nhập mua, xuất hủy, điều chỉnh... */
final class PhieuKhoMo extends Model
{
    protected string $bang = 'phieu_kho';
    protected array $cot_ghi = ['so', 'loai', 'ngay', 'chi_nhanh_id', 'kho_id', 'ly_do', 'da_ghi_so'];
    protected array $cot_giai_phong = ['so'];

    private function loc(array $f): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('p', 'chi_nhanh_id', ['nguoi_tao_id']);
        $dk = ['p.cong_ty_id = ?', 'p.da_xoa = 0', $pv];
        $ts = array_merge([$this->cong_ty_id()], $pts);
        if (in_array($f['loai'] ?? '', ['nhap', 'xuat'], true)) {
            $dk[] = 'p.loai = ?';
            $ts[] = $f['loai'];
        }
        if ((int) ($f['kho'] ?? 0) > 0) {
            $dk[] = 'p.kho_id = ?';
            $ts[] = (int) $f['kho'];
        }
        if (($f['tt'] ?? '') === 'da_ghi') {
            $dk[] = 'p.da_ghi_so = 1';
        } elseif (($f['tt'] ?? '') === 'nhap') {
            $dk[] = 'p.da_ghi_so = 0';
        }
        if (($f['q'] ?? '') !== '') {
            $k = '%' . addcslashes((string) $f['q'], '%_\\') . '%';
            $dk[] = '(p.so LIKE ? OR p.ly_do LIKE ?)';
            array_push($ts, $k, $k);
        }
        foreach (['tu' => '>=', 'den' => '<='] as $k => $op) {
            if (KiemTra::ngay((string) ($f[$k] ?? ''))) {
                $dk[] = "p.ngay $op ?";
                $ts[] = $f[$k];
            }
        }
        return [implode(' AND ', $dk), $ts];
    }

    public function tim_kiem(array $f, int $gh, int $lech): array
    {
        [$dk, $ts] = $this->loc($f);
        return CoSoDuLieu::lay_tat_ca(
            "SELECT p.*, k.ten AS ten_kho, (SELECT COUNT(*) FROM phieu_kho_dong d WHERE d.phieu_id = p.id) AS so_dong
               FROM phieu_kho p LEFT JOIN kho k ON k.id = p.kho_id AND k.cong_ty_id = p.cong_ty_id
              WHERE $dk ORDER BY p.ngay DESC, p.id DESC LIMIT " . max(1, $gh) . ' OFFSET ' . max(0, $lech), $ts
        );
    }

    public function dem_tim_kiem(array $f): int
    {
        [$dk, $ts] = $this->loc($f);
        return (int) CoSoDuLieu::lay_gia_tri("SELECT COUNT(*) FROM phieu_kho p WHERE $dk", $ts);
    }

    public function tim_cho_man_hinh(int $id): ?array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('p', 'chi_nhanh_id', ['nguoi_tao_id']);
        return CoSoDuLieu::lay_mot(
            "SELECT p.*, k.ten AS ten_kho, cn.ten AS ten_chi_nhanh FROM phieu_kho p
               LEFT JOIN kho k ON k.id = p.kho_id AND k.cong_ty_id = p.cong_ty_id
               LEFT JOIN chi_nhanh cn ON cn.id = p.chi_nhanh_id AND cn.cong_ty_id = p.cong_ty_id
              WHERE p.id = ? AND p.cong_ty_id = ? AND p.da_xoa = 0 AND $pv", array_merge([$id, $this->cong_ty_id()], $pts)
        );
    }

    public function dong_cua(int $id): array
    {
        return CoSoDuLieu::lay_tat_ca(
            'SELECT d.*, m.ma AS ma_mat_hang, m.ten AS ten_mat_hang, m.loai AS loai_mat_hang, v.ten AS ten_don_vi
               FROM phieu_kho_dong d JOIN mat_hang m ON m.id = d.mat_hang_id AND m.cong_ty_id = d.cong_ty_id
               LEFT JOIN don_vi_tinh v ON v.id = m.don_vi_id AND v.cong_ty_id = m.cong_ty_id
              WHERE d.phieu_id = ? AND d.cong_ty_id = ? ORDER BY d.so_dong', [$id, $this->cong_ty_id()]
        );
    }

    public function dat_dong(int $id, array $dong): void
    {
        $ct = $this->cong_ty_id();
        CoSoDuLieu::giao_dich(static function () use ($id, $ct, $dong): void {
            CoSoDuLieu::thuc_thi('DELETE FROM phieu_kho_dong WHERE phieu_id = ? AND cong_ty_id = ?', [$id, $ct]);
            foreach (array_values($dong) as $i => $d) {
                CoSoDuLieu::thuc_thi('INSERT INTO phieu_kho_dong (cong_ty_id, phieu_id, so_dong, mat_hang_id, so_luong) VALUES (?, ?, ?, ?, ?)', [$ct, $id, $i + 1, $d['mat_hang_id'], $d['so_luong']]);
            }
        });
    }
}

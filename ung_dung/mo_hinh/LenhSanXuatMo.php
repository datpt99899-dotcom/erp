<?php
declare(strict_types=1);

/** Lệnh sản xuất: xuất nguyên vật liệu từ kho, nhập thành phẩm vào kho theo giá thành thực tế. */
final class LenhSanXuatMo extends Model
{
    protected string $bang = 'lenh_san_xuat';
    protected array $cot_ghi = ['so', 'ngay', 'chi_nhanh_id', 'dinh_muc_id', 'so_me', 'thanh_pham_id', 'so_luong_tp', 'chi_phi_khac', 'kho_nvl_id', 'kho_tp_id', 'ghi_chu', 'gia_thanh_don_vi', 'da_ghi_so'];
    protected array $cot_giai_phong = ['so'];

    private const TU = 'FROM lenh_san_xuat p JOIN dinh_muc dm ON dm.id = p.dinh_muc_id AND dm.cong_ty_id = p.cong_ty_id JOIN mat_hang tp ON tp.id = p.thanh_pham_id AND tp.cong_ty_id = p.cong_ty_id
        LEFT JOIN kho k1 ON k1.id = p.kho_nvl_id AND k1.cong_ty_id = p.cong_ty_id LEFT JOIN kho k2 ON k2.id = p.kho_tp_id AND k2.cong_ty_id = p.cong_ty_id';

    private function loc(array $f): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('p', 'chi_nhanh_id', ['nguoi_tao_id']);
        $dk = ['p.cong_ty_id = ?', 'p.da_xoa = 0', $pv];
        $ts = array_merge([$this->cong_ty_id()], $pts);
        if (($f['tt'] ?? '') === 'da_ghi') {
            $dk[] = 'p.da_ghi_so = 1';
        } elseif (($f['tt'] ?? '') === 'nhap') {
            $dk[] = 'p.da_ghi_so = 0';
        }
        if ((int) ($f['dinh_muc'] ?? 0) > 0) {
            $dk[] = 'p.dinh_muc_id = ?';
            $ts[] = (int) $f['dinh_muc'];
        }
        if (($f['q'] ?? '') !== '') {
            $k = '%' . addcslashes((string) $f['q'], '%_\\') . '%';
            $dk[] = '(p.so LIKE ? OR tp.ten LIKE ? OR dm.ten LIKE ?)';
            array_push($ts, $k, $k, $k);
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
        return CoSoDuLieu::lay_tat_ca('SELECT p.*, dm.ten AS ten_dinh_muc, tp.ten AS ten_thanh_pham ' . self::TU . " WHERE $dk ORDER BY p.ngay DESC, p.id DESC LIMIT " . max(1, $gh) . ' OFFSET ' . max(0, $lech), $ts);
    }

    public function dem_tim_kiem(array $f): int
    {
        [$dk, $ts] = $this->loc($f);
        return (int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) ' . self::TU . " WHERE $dk", $ts);
    }

    public function tim_cho_man_hinh(int $id): ?array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('p', 'chi_nhanh_id', ['nguoi_tao_id']);
        return CoSoDuLieu::lay_mot('SELECT p.*, dm.ten AS ten_dinh_muc, dm.ma AS ma_dinh_muc, tp.ten AS ten_thanh_pham, k1.ten AS ten_kho_nvl, k2.ten AS ten_kho_tp, cn.ten AS ten_chi_nhanh ' . self::TU
            . ' LEFT JOIN chi_nhanh cn ON cn.id = p.chi_nhanh_id AND cn.cong_ty_id = p.cong_ty_id WHERE p.id = ? AND p.cong_ty_id = ? AND p.da_xoa = 0 AND ' . $pv, array_merge([$id, $this->cong_ty_id()], $pts));
    }

    public function dong_cua(int $id): array
    {
        return CoSoDuLieu::lay_tat_ca(
            'SELECT d.*, m.ma AS ma_mat_hang, m.ten AS ten_mat_hang, v.ten AS ten_don_vi FROM lenh_san_xuat_dong d JOIN mat_hang m ON m.id = d.mat_hang_id AND m.cong_ty_id = d.cong_ty_id
               LEFT JOIN don_vi_tinh v ON v.id = m.don_vi_id AND v.cong_ty_id = m.cong_ty_id WHERE d.lenh_id = ? AND d.cong_ty_id = ? ORDER BY d.so_dong', [$id, $this->cong_ty_id()]);
    }

    public function dat_dong(int $id, array $dong): void
    {
        $ct = $this->cong_ty_id();
        CoSoDuLieu::giao_dich(static function () use ($id, $ct, $dong): void {
            CoSoDuLieu::thuc_thi('DELETE FROM lenh_san_xuat_dong WHERE lenh_id = ? AND cong_ty_id = ?', [$id, $ct]);
            foreach (array_values($dong) as $i => $d) {
                CoSoDuLieu::thuc_thi('INSERT INTO lenh_san_xuat_dong (cong_ty_id, lenh_id, so_dong, mat_hang_id, so_luong) VALUES (?, ?, ?, ?, ?)', [$ct, $id, $i + 1, $d['mat_hang_id'], $d['so_luong']]);
            }
        });
    }
}

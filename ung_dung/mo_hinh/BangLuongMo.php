<?php
declare(strict_types=1);

/** Bảng lương theo tháng của một chi nhánh. Thông số tính lương được chụp lại khi tạo. */
final class BangLuongMo extends Model
{
    protected string $bang = 'bang_luong';
    protected array $cot_ghi = ['so', 'nam', 'thang', 'chi_nhanh_id', 'ngay_cong_chuan', 'giam_tru_ban_than', 'giam_tru_phu_thuoc', 'ty_le_bh', 'tran_bh', 'ghi_chu', 'tong_thu_nhap', 'tong_bh', 'tong_thue', 'tong_thuc_linh', 'phieu_chi_id', 'da_ghi_so'];
    protected array $cot_giai_phong = ['so'];

    private const TU = 'FROM bang_luong p LEFT JOIN chi_nhanh cn ON cn.id = p.chi_nhanh_id AND cn.cong_ty_id = p.cong_ty_id';

    private function loc(array $f): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('p', 'chi_nhanh_id', []);
        $dk = ['p.cong_ty_id = ?', 'p.da_xoa = 0', $pv];
        $ts = array_merge([$this->cong_ty_id()], $pts);
        if ((int) ($f['nam'] ?? 0) > 0) {
            $dk[] = 'p.nam = ?';
            $ts[] = (int) $f['nam'];
        }
        if (($f['tt'] ?? '') === 'da_ghi') {
            $dk[] = 'p.da_ghi_so = 1';
        } elseif (($f['tt'] ?? '') === 'nhap') {
            $dk[] = 'p.da_ghi_so = 0';
        }
        if ((int) ($f['chi_nhanh'] ?? 0) > 0) {
            $dk[] = 'p.chi_nhanh_id = ?';
            $ts[] = (int) $f['chi_nhanh'];
        }
        return [implode(' AND ', $dk), $ts];
    }

    public function tim_kiem(array $f, int $gh, int $lech): array
    {
        [$dk, $ts] = $this->loc($f);
        return CoSoDuLieu::lay_tat_ca('SELECT p.*, cn.ten AS ten_chi_nhanh, (SELECT COUNT(*) FROM bang_luong_dong d WHERE d.bang_luong_id = p.id) AS so_nv ' . self::TU . " WHERE $dk ORDER BY p.nam DESC, p.thang DESC, p.id DESC LIMIT " . max(1, $gh) . ' OFFSET ' . max(0, $lech), $ts);
    }

    public function dem_tim_kiem(array $f): int
    {
        [$dk, $ts] = $this->loc($f);
        return (int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) ' . self::TU . " WHERE $dk", $ts);
    }

    public function tim_cho_man_hinh(int $id): ?array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('p', 'chi_nhanh_id', []);
        return CoSoDuLieu::lay_mot('SELECT p.*, cn.ten AS ten_chi_nhanh, pc.so AS so_phieu_chi, pc.da_ghi_so AS phieu_chi_da_ghi ' . self::TU
            . ' LEFT JOIN phieu_thu_chi pc ON pc.id = p.phieu_chi_id AND pc.cong_ty_id = p.cong_ty_id AND pc.da_xoa = 0 WHERE p.id = ? AND p.cong_ty_id = ? AND p.da_xoa = 0 AND ' . $pv, array_merge([$id, $this->cong_ty_id()], $pts));
    }

    public function dong_cua(int $id): array
    {
        return CoSoDuLieu::lay_tat_ca('SELECT * FROM bang_luong_dong WHERE bang_luong_id = ? AND cong_ty_id = ? ORDER BY so_dong', [$id, $this->cong_ty_id()]);
    }

    /** Có bảng lương chưa xóa cho cùng chi nhánh, tháng, năm? */
    public function da_co(int $chi_nhanh_id, int $nam, int $thang): bool
    {
        return (int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM bang_luong WHERE cong_ty_id = ? AND chi_nhanh_id = ? AND nam = ? AND thang = ? AND da_xoa = 0', [$this->cong_ty_id(), $chi_nhanh_id, $nam, $thang]) > 0;
    }

    /** Thông số lương của công ty (tạo mặc định nếu chưa có). */
    public static function thong_so(): array
    {
        $ct = CongTyHienTai::bat_buoc();
        CoSoDuLieu::thuc_thi('INSERT IGNORE INTO cau_hinh_luong (cong_ty_id) VALUES (?)', [$ct]);
        return CoSoDuLieu::lay_mot('SELECT * FROM cau_hinh_luong WHERE cong_ty_id = ?', [$ct]);
    }

    /** Tính lại từng dòng theo số liệu nhập và cập nhật tổng. $nhap: [dong_id => [ngay_cong, thuong, khau_tru]]. */
    public function tinh_lai(array $bang, array $nhap = []): void
    {
        $ct = $this->cong_ty_id();
        $ky = sprintf('%04d-%02d', (int) $bang['nam'], (int) $bang['thang']);
        $tong = ['tt' => 0.0, 'bh' => 0.0, 'thue' => 0.0, 'tl' => 0.0];
        CoSoDuLieu::giao_dich(function () use ($bang, $nhap, $ct, $ky, &$tong): void {
            foreach ($this->dong_cua((int) $bang['id']) as $d) {
                $n = $nhap[(int) $d['id']] ?? null;
                $cong = $n ? (float) $n[0] : (float) $d['ngay_cong'];
                $thuong = $n ? (float) $n[1] : (float) $d['thuong'];
                $kt = $n ? (float) $n[2] : (float) $d['khau_tru_khac'];
                $r = TinhLuong::mot_dong($d, $bang, $cong, $thuong, $kt, $ky);
                CoSoDuLieu::thuc_thi('UPDATE bang_luong_dong SET ngay_cong = ?, thuong = ?, khau_tru_khac = ?, luong_theo_cong = ?, tong_thu_nhap = ?, bh_nv = ?, thu_nhap_tinh_thue = ?, thue_tncn = ?, thuc_linh = ? WHERE id = ? AND cong_ty_id = ?',
                    [$cong, $thuong, $kt, $r['luong_theo_cong'], $r['tong_thu_nhap'], $r['bh_nv'], $r['thu_nhap_tinh_thue'], $r['thue_tncn'], $r['thuc_linh'], (int) $d['id'], $ct]);
                $tong['tt'] += $r['tong_thu_nhap'];
                $tong['bh'] += $r['bh_nv'];
                $tong['thue'] += $r['thue_tncn'];
                $tong['tl'] += $r['thuc_linh'];
            }
            CoSoDuLieu::thuc_thi('UPDATE bang_luong SET tong_thu_nhap = ?, tong_bh = ?, tong_thue = ?, tong_thuc_linh = ? WHERE id = ? AND cong_ty_id = ?', [$tong['tt'], $tong['bh'], $tong['thue'], $tong['tl'], (int) $bang['id'], $ct]);
        });
    }
}

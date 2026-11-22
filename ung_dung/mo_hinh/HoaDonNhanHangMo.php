<?php
declare(strict_types=1);

/** Hóa đơn nhận hàng từ nhà cung cấp, luôn gắn với một đơn đặt NCC. Ghi sổ thì cộng tồn kho. */
final class HoaDonNhanHangMo extends Model
{
    protected string $bang = 'hoa_don_nhan_hang';
    protected array $cot_ghi = ['so', 'ngay', 'chi_nhanh_id', 'kho_id', 'don_id', 'nha_cung_cap_id', 'so_hoa_don_ncc', 'tong_tien_hang', 'tong_chiet_khau', 'tong_thue', 'tong_thanh_toan', 'ghi_chu', 'da_ghi_so'];
    protected array $cot_giai_phong = ['so'];

    private function loc(array $f): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('p', 'chi_nhanh_id', ['nguoi_tao_id']);
        $dk = ['p.cong_ty_id = ?', 'p.da_xoa = 0', $pv];
        $ts = array_merge([$this->cong_ty_id()], $pts);
        foreach (['kho' => 'kho_id', 'don' => 'don_id', 'ncc' => 'nha_cung_cap_id'] as $k => $cot) {
            if ((int) ($f[$k] ?? 0) > 0) {
                $dk[] = "p.$cot = ?";
                $ts[] = (int) $f[$k];
            }
        }
        if (($f['tt'] ?? '') === 'da_ghi') {
            $dk[] = 'p.da_ghi_so = 1';
        } elseif (($f['tt'] ?? '') === 'nhap') {
            $dk[] = 'p.da_ghi_so = 0';
        }
        if (($f['q'] ?? '') !== '') {
            $k = '%' . addcslashes((string) $f['q'], '%_\\') . '%';
            $dk[] = '(p.so LIKE ? OR d.so LIKE ? OR kh.ten LIKE ? OR p.so_hoa_don_ncc LIKE ?)';
            array_push($ts, $k, $k, $k, $k);
        }
        foreach (['tu' => '>=', 'den' => '<='] as $k => $op) {
            if (KiemTra::ngay((string) ($f[$k] ?? ''))) {
                $dk[] = "p.ngay $op ?";
                $ts[] = $f[$k];
            }
        }
        return [implode(' AND ', $dk), $ts];
    }

    private const TU = 'FROM hoa_don_nhan_hang p JOIN don_dat_ncc d ON d.id = p.don_id AND d.cong_ty_id = p.cong_ty_id
                        JOIN doi_tac kh ON kh.id = p.nha_cung_cap_id AND kh.cong_ty_id = p.cong_ty_id
                        LEFT JOIN kho k ON k.id = p.kho_id AND k.cong_ty_id = p.cong_ty_id';

    public function tim_kiem(array $f, int $gh, int $lech): array
    {
        [$dk, $ts] = $this->loc($f);
        return CoSoDuLieu::lay_tat_ca(
            'SELECT p.*, d.so AS so_don, kh.ten AS ten_ncc, k.ten AS ten_kho ' . self::TU . " WHERE $dk ORDER BY p.ngay DESC, p.id DESC LIMIT " . max(1, $gh) . ' OFFSET ' . max(0, $lech), $ts
        );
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
            'SELECT p.*, d.so AS so_don, d.trang_thai AS trang_thai_don, kh.ten AS ten_ncc, kh.ma AS ma_ncc, k.ten AS ten_kho, cn.ten AS ten_chi_nhanh ' . self::TU
            . ' LEFT JOIN chi_nhanh cn ON cn.id = p.chi_nhanh_id AND cn.cong_ty_id = p.cong_ty_id'
            . ' WHERE p.id = ? AND p.cong_ty_id = ? AND p.da_xoa = 0 AND ' . $pv, array_merge([$id, $this->cong_ty_id()], $pts)
        );
    }

    public function dong_cua(int $id): array
    {
        return CoSoDuLieu::lay_tat_ca(
            'SELECT l.*, m.ma AS ma_mat_hang, m.ten AS ten_mat_hang, m.loai AS loai_mat_hang, v.ten AS ten_don_vi, dl.don_gia, dl.so_luong AS sl_dat
               FROM hoa_don_nhan_hang_dong l JOIN mat_hang m ON m.id = l.mat_hang_id AND m.cong_ty_id = l.cong_ty_id
               JOIN don_dat_ncc_dong dl ON dl.id = l.don_dong_id AND dl.cong_ty_id = l.cong_ty_id
               LEFT JOIN don_vi_tinh v ON v.id = m.don_vi_id AND v.cong_ty_id = m.cong_ty_id
              WHERE l.phieu_id = ? AND l.cong_ty_id = ? ORDER BY l.so_dong', [$id, $this->cong_ty_id()]
        );
    }

    /** Dòng đơn đặt kèm số còn phải nhận. */
    public function dong_con_lai(int $don_id): array
    {
        return CoSoDuLieu::lay_tat_ca(
            'SELECT dl.id, dl.mat_hang_id, dl.so_luong, dl.so_luong_da_nhan, (dl.so_luong - dl.so_luong_da_nhan) AS con_lai, dl.don_gia, dl.chiet_khau_phan_tram, dl.thue_gtgt,
                    m.ma AS ma_mat_hang, m.ten AS ten_mat_hang, m.loai AS loai_mat_hang, v.ten AS ten_don_vi
               FROM don_dat_ncc_dong dl JOIN mat_hang m ON m.id = dl.mat_hang_id AND m.cong_ty_id = dl.cong_ty_id
               LEFT JOIN don_vi_tinh v ON v.id = dl.don_vi_id AND v.cong_ty_id = dl.cong_ty_id
              WHERE dl.don_id = ? AND dl.cong_ty_id = ? ORDER BY dl.so_dong', [$don_id, $this->cong_ty_id()]
        );
    }

    public function dat_dong(int $id, array $dong): void
    {
        $ct = $this->cong_ty_id();
        CoSoDuLieu::giao_dich(static function () use ($id, $ct, $dong): void {
            CoSoDuLieu::thuc_thi('DELETE FROM hoa_don_nhan_hang_dong WHERE phieu_id = ? AND cong_ty_id = ?', [$id, $ct]);
            foreach (array_values($dong) as $i => $d) {
                CoSoDuLieu::thuc_thi(
                    'INSERT INTO hoa_don_nhan_hang_dong (cong_ty_id, phieu_id, so_dong, don_dong_id, mat_hang_id, so_luong, thanh_tien, tien_thue) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                    [$ct, $id, $i + 1, $d['don_dong_id'], $d['mat_hang_id'], $d['so_luong'], $d['thanh_tien'], $d['tien_thue']]
                );
            }
        });
    }

    /** Tính lại số đã nhận từng dòng đơn và tình trạng nhận hàng. Gọi trong giao dịch, sau khi khóa dòng đơn. */
    public function tinh_lai_nhan_hang(int $don_id): void
    {
        $ct = $this->cong_ty_id();
        CoSoDuLieu::thuc_thi(
            'UPDATE don_dat_ncc_dong dl SET dl.so_luong_da_nhan = COALESCE((
                SELECT SUM(l.so_luong) FROM hoa_don_nhan_hang_dong l JOIN hoa_don_nhan_hang p ON p.id = l.phieu_id
                 WHERE l.don_dong_id = dl.id AND p.da_ghi_so = 1 AND p.da_xoa = 0 AND p.cong_ty_id = dl.cong_ty_id), 0)
              WHERE dl.don_id = ? AND dl.cong_ty_id = ?', [$don_id, $ct]
        );
        $r = CoSoDuLieu::lay_mot(
            'SELECT SUM(so_luong_da_nhan >= so_luong) AS du, SUM(so_luong_da_nhan > 0) AS co, COUNT(*) AS tong FROM don_dat_ncc_dong WHERE don_id = ? AND cong_ty_id = ?', [$don_id, $ct]
        );
        $tt = ((int) $r['tong'] > 0 && (int) $r['du'] === (int) $r['tong']) ? 'du' : ((int) $r['co'] > 0 ? 'mot_phan' : 'chua');
        CoSoDuLieu::thuc_thi('UPDATE don_dat_ncc SET tinh_trang_nhan = ?, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ?', [$tt, $don_id, $ct]);
        (new DonDatNccMo())->dong_bo_trang_thai($don_id);
    }
}

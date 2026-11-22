<?php
declare(strict_types=1);

/**
 * Phiếu trả lại hàng. Dùng chung cho hai chiều:
 *  - khach: khách trả hàng đã giao, ghi sổ thì nhập lại kho và giảm công nợ phải thu;
 *  - ncc: trả hàng đã nhận cho nhà cung cấp, ghi sổ thì xuất kho và giảm công nợ phải trả.
 */
abstract class TraLaiHangMo extends Model
{
    protected array $cot_ghi = ['so', 'ngay', 'chi_nhanh_id', 'kho_id', 'don_id', 'doi_tac_id', 'ly_do', 'tong_tien_hang', 'tong_chiet_khau', 'tong_thue', 'tong_thanh_toan', 'da_ghi_so'];
    protected array $cot_giai_phong = ['so'];

    abstract public static function loai(): string;

    /** Thông tin riêng của từng chiều. */
    public static function cfg(string $loai): array
    {
        return match ($loai) {
            'khach' => [
                'bang' => 'tra_lai_hang_khach', 'don_bang' => 'don_hang_khach', 'don_dong' => 'don_hang_khach_dong', 'don_fk' => 'don_hang_id', 'cot_da' => 'so_luong_da_giao',
                'dt_cot' => 'khach_hang_id', 'huong' => 1, 'url' => '/tra-lai-hang-khach', 'don_url' => '/don-hang-khach', 'quyen' => 'tra_lai_hang_khach', 'don_quyen' => 'don_hang_khach',
                'ten' => 'Trả lại hàng của khách', 'nhan_dt' => 'Khách hàng', 'nhan_don' => 'đơn hàng', 'nhan_kho' => 'Kho nhận lại', 'don_mo' => 'DonHangKhachMo',
                'trang_thai_ok' => ['dang_xu_ly', 'da_san_xuat_xong', 'da_giao_hang', 'hoan_tat'], 'tinh_trang' => 'tinh_trang_giao', 'loai_dt' => 'khach_hang',
                'ghi_so_hd' => 'nhập lại kho và giảm công nợ phải thu', 'hoan_tien' => 'Hoàn tiền cho khách',
            ],
            'ncc' => [
                'bang' => 'tra_lai_hang_ncc', 'don_bang' => 'don_dat_ncc', 'don_dong' => 'don_dat_ncc_dong', 'don_fk' => 'don_id', 'cot_da' => 'so_luong_da_nhan',
                'dt_cot' => 'nha_cung_cap_id', 'huong' => -1, 'url' => '/tra-lai-hang-ncc', 'don_url' => '/don-dat-ncc', 'quyen' => 'tra_lai_hang_ncc', 'don_quyen' => 'don_dat_ncc',
                'ten' => 'Trả lại hàng cho nhà cung cấp', 'nhan_dt' => 'Nhà cung cấp', 'nhan_don' => 'đơn đặt', 'nhan_kho' => 'Kho xuất trả', 'don_mo' => 'DonDatNccMo',
                'trang_thai_ok' => ['dang_xu_ly', 'da_nhan_hang', 'hoan_tat'], 'tinh_trang' => 'tinh_trang_nhan', 'loai_dt' => 'nha_cung_cap',
                'ghi_so_hd' => 'xuất kho và giảm công nợ phải trả', 'hoan_tien' => 'Nhà cung cấp hoàn tiền',
            ],
        };
    }

    public function c(): array
    {
        return self::cfg(static::loai());
    }

    private function loc(array $f): array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('p', 'chi_nhanh_id', ['nguoi_tao_id']);
        $dk = ['p.cong_ty_id = ?', 'p.da_xoa = 0', $pv];
        $ts = array_merge([$this->cong_ty_id()], $pts);
        foreach (['kho' => 'kho_id', 'don' => 'don_id', 'doi_tac' => 'doi_tac_id'] as $k => $cot) {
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
            $dk[] = '(p.so LIKE ? OR d.so LIKE ? OR kh.ten LIKE ?)';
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

    private function tu(): string
    {
        $c = $this->c();
        return "FROM {$c['bang']} p JOIN {$c['don_bang']} d ON d.id = p.don_id AND d.cong_ty_id = p.cong_ty_id
                JOIN doi_tac kh ON kh.id = p.doi_tac_id AND kh.cong_ty_id = p.cong_ty_id
                LEFT JOIN kho k ON k.id = p.kho_id AND k.cong_ty_id = p.cong_ty_id";
    }

    public function tim_kiem(array $f, int $gh, int $lech): array
    {
        [$dk, $ts] = $this->loc($f);
        return CoSoDuLieu::lay_tat_ca(
            'SELECT p.*, d.so AS so_don, kh.ten AS ten_doi_tac, k.ten AS ten_kho ' . $this->tu() . " WHERE $dk ORDER BY p.ngay DESC, p.id DESC LIMIT " . max(1, $gh) . ' OFFSET ' . max(0, $lech), $ts
        );
    }

    public function dem_tim_kiem(array $f): int
    {
        [$dk, $ts] = $this->loc($f);
        return (int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) ' . $this->tu() . " WHERE $dk", $ts);
    }

    public function tim_cho_man_hinh(int $id): ?array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('p', 'chi_nhanh_id', ['nguoi_tao_id']);
        return CoSoDuLieu::lay_mot(
            'SELECT p.*, d.so AS so_don, kh.ten AS ten_doi_tac, kh.ma AS ma_doi_tac, k.ten AS ten_kho, cn.ten AS ten_chi_nhanh ' . $this->tu()
            . ' LEFT JOIN chi_nhanh cn ON cn.id = p.chi_nhanh_id AND cn.cong_ty_id = p.cong_ty_id'
            . ' WHERE p.id = ? AND p.cong_ty_id = ? AND p.da_xoa = 0 AND ' . $pv, array_merge([$id, $this->cong_ty_id()], $pts)
        );
    }

    public function dong_cua(int $id): array
    {
        $c = $this->c();
        return CoSoDuLieu::lay_tat_ca(
            "SELECT l.*, m.ma AS ma_mat_hang, m.ten AS ten_mat_hang, v.ten AS ten_don_vi, dl.don_gia
               FROM {$c['bang']}_dong l JOIN mat_hang m ON m.id = l.mat_hang_id AND m.cong_ty_id = l.cong_ty_id
               JOIN {$c['don_dong']} dl ON dl.id = l.don_dong_id AND dl.cong_ty_id = l.cong_ty_id
               LEFT JOIN don_vi_tinh v ON v.id = m.don_vi_id AND v.cong_ty_id = m.cong_ty_id
              WHERE l.phieu_id = ? AND l.cong_ty_id = ? ORDER BY l.so_dong", [$id, $this->cong_ty_id()]
        );
    }

    /** Dòng đơn kèm số lượng tối đa còn trả lại được (đã giao/nhận trừ đã trả lại ở các phiếu đã ghi sổ, không tính phiếu $tru). */
    public function dong_con_lai(int $don_id, int $tru = 0): array
    {
        $c = $this->c();
        return CoSoDuLieu::lay_tat_ca(
            "SELECT dl.id, dl.mat_hang_id, dl.so_luong, dl.{$c['cot_da']} AS da, dl.don_gia, dl.chiet_khau_phan_tram, dl.thue_gtgt,
                    (dl.{$c['cot_da']} - COALESCE((SELECT SUM(l.so_luong) FROM {$c['bang']}_dong l JOIN {$c['bang']} p ON p.id = l.phieu_id
                        WHERE l.don_dong_id = dl.id AND p.da_ghi_so = 1 AND p.da_xoa = 0 AND p.id <> ? AND p.cong_ty_id = dl.cong_ty_id), 0)) AS con_lai,
                    m.ma AS ma_mat_hang, m.ten AS ten_mat_hang, m.loai AS loai_mat_hang, v.ten AS ten_don_vi
               FROM {$c['don_dong']} dl JOIN mat_hang m ON m.id = dl.mat_hang_id AND m.cong_ty_id = dl.cong_ty_id
               LEFT JOIN don_vi_tinh v ON v.id = dl.don_vi_id AND v.cong_ty_id = dl.cong_ty_id
              WHERE dl.{$c['don_fk']} = ? AND dl.cong_ty_id = ? ORDER BY dl.so_dong", [$tru, $don_id, $this->cong_ty_id()]
        );
    }

    public function dat_dong(int $id, array $dong): void
    {
        $c = $this->c();
        $ct = $this->cong_ty_id();
        CoSoDuLieu::giao_dich(static function () use ($id, $ct, $dong, $c): void {
            CoSoDuLieu::thuc_thi("DELETE FROM {$c['bang']}_dong WHERE phieu_id = ? AND cong_ty_id = ?", [$id, $ct]);
            foreach (array_values($dong) as $i => $d) {
                CoSoDuLieu::thuc_thi(
                    "INSERT INTO {$c['bang']}_dong (cong_ty_id, phieu_id, so_dong, don_dong_id, mat_hang_id, so_luong, thanh_tien, tien_thue) VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
                    [$ct, $id, $i + 1, $d['don_dong_id'], $d['mat_hang_id'], $d['so_luong'], $d['thanh_tien'], $d['tien_thue']]
                );
            }
        });
    }

    /** Tên mặt hàng đầu tiên có số lượng đã trả lại vượt số đã giao/nhận của đơn (sau khi bỏ ghi sổ phiếu giao/nhận), hoặc null. */
    public static function dong_tra_vuot(string $loai, int $don_id): ?string
    {
        $c = self::cfg($loai);
        return CoSoDuLieu::lay_gia_tri(
            "SELECT m.ten FROM {$c['don_dong']} dl JOIN mat_hang m ON m.id = dl.mat_hang_id AND m.cong_ty_id = dl.cong_ty_id
              WHERE dl.{$c['don_fk']} = ? AND dl.cong_ty_id = ? AND dl.{$c['cot_da']} < COALESCE((SELECT SUM(l.so_luong) FROM {$c['bang']}_dong l JOIN {$c['bang']} p ON p.id = l.phieu_id
                    WHERE l.don_dong_id = dl.id AND p.da_ghi_so = 1 AND p.da_xoa = 0 AND p.cong_ty_id = dl.cong_ty_id), 0) LIMIT 1",
            [$don_id, CongTyHienTai::bat_buoc()]
        ) ?: null;
    }

    /** Tính lại giá trị hàng trả lại của đơn rồi đồng bộ tình trạng thanh toán. Gọi trong giao dịch, sau khi đã khóa đơn. */
    public function tinh_lai_don(int $don_id): void
    {
        $c = $this->c();
        $ct = $this->cong_ty_id();
        CoSoDuLieu::thuc_thi(
            "UPDATE {$c['don_bang']} SET tong_tra_lai = COALESCE((SELECT SUM(p.tong_thanh_toan) FROM {$c['bang']} p WHERE p.don_id = ? AND p.da_ghi_so = 1 AND p.da_xoa = 0 AND p.cong_ty_id = ?), 0), phien_ban = phien_ban + 1
              WHERE id = ? AND cong_ty_id = ?", [$don_id, $ct, $don_id, $ct]
        );
        $mo = new ($c['don_mo'])();
        $mo->tinh_lai_thanh_toan($don_id);
    }
}

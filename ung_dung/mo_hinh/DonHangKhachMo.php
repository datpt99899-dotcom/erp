<?php
declare(strict_types=1);

final class DonHangKhachMo extends Model
{
    protected string $bang = 'don_hang_khach';
    protected array $cot_ghi = [
        'so', 'ngay', 'chi_nhanh_id', 'khach_hang_id', 'dang_don_hang', 'trang_thai', 'kho_id', 'ngay_giao_du_kien', 'dieu_khoan_id', 'han_thanh_toan_ngay',
        'ngay_den_han', 'nguoi_phu_trach_id', 'tong_tien_hang', 'tong_chiet_khau', 'tong_thue', 'tong_thanh_toan', 'tien_te_id', 'ty_gia', 'da_ghi_so', 'ghi_chu',
    ];
    protected array $cot_giai_phong = ['so'];

    public const TRANG_THAI = [
        'nhap' => ['Nháp', 'xam'], 'dang_xu_ly' => ['Đang xử lý', 'vang'], 'da_san_xuat_xong' => ['Đã sản xuất xong', 'xanh_nhat'],
        'da_giao_hang' => ['Đã giao hàng', 'xanh_nhat'], 'hoan_tat' => ['Hoàn tất', 'xanh'], 'da_huy' => ['Đã hủy', 'do'],
    ];
    public const TINH_TRANG = ['chua' => 'Chưa', 'mot_phan' => 'Một phần', 'du' => 'Đủ'];

    private static function pham_vi(string $bd = 'd'): array
    {
        return PhamViDuLieu::dieu_kien($bd, 'chi_nhanh_id', ['nguoi_phu_trach_id', 'nguoi_tao_id']);
    }

    private function loc(array $f): array
    {
        [$pv, $pts] = self::pham_vi();
        $dk = ['d.cong_ty_id = ?', 'd.da_xoa = 0', $pv];
        $ts = array_merge([$this->cong_ty_id()], $pts);
        if (($f['q'] ?? '') !== '') {
            $k = '%' . addcslashes((string) $f['q'], '%_\\') . '%';
            $dk[] = '(d.so LIKE ? OR kh.ten LIKE ? OR kh.ma LIKE ? OR d.ghi_chu LIKE ?)';
            array_push($ts, $k, $k, $k, $k);
        }
        if (isset(self::TRANG_THAI[$f['tt'] ?? ''])) {
            $dk[] = 'd.trang_thai = ?';
            $ts[] = $f['tt'];
        }
        foreach (['giao' => 'tinh_trang_giao', 'thanh_toan' => 'tinh_trang_thanh_toan'] as $k => $cot) {
            if (isset(self::TINH_TRANG[$f[$k] ?? ''])) {
                $dk[] = "d.$cot = ?";
                $ts[] = $f[$k];
            }
        }
        foreach (['khach' => 'khach_hang_id', 'chi_nhanh' => 'chi_nhanh_id', 'phu_trach' => 'nguoi_phu_trach_id'] as $k => $cot) {
            if ((int) ($f[$k] ?? 0) > 0) {
                $dk[] = "d.$cot = ?";
                $ts[] = (int) $f[$k];
            }
        }
        if (KiemTra::ngay((string) ($f['tu'] ?? ''))) {
            $dk[] = 'd.ngay >= ?';
            $ts[] = $f['tu'];
        }
        if (KiemTra::ngay((string) ($f['den'] ?? ''))) {
            $dk[] = 'd.ngay <= ?';
            $ts[] = $f['den'];
        }
        return [implode(' AND ', $dk), $ts];
    }

    public function tim_kiem(array $f, int $gioi_han, int $lech): array
    {
        [$dk, $ts] = $this->loc($f);
        return CoSoDuLieu::lay_tat_ca(
            "SELECT d.*, kh.ten AS ten_khach, kh.ma AS ma_khach, cn.ten AS ten_chi_nhanh, nd.ho_ten AS ten_phu_trach
               FROM don_hang_khach d
               JOIN doi_tac kh ON kh.id = d.khach_hang_id AND kh.cong_ty_id = d.cong_ty_id
               LEFT JOIN chi_nhanh cn ON cn.id = d.chi_nhanh_id AND cn.cong_ty_id = d.cong_ty_id
               LEFT JOIN nguoi_dung nd ON nd.id = d.nguoi_phu_trach_id AND nd.cong_ty_id = d.cong_ty_id
              WHERE $dk ORDER BY d.ngay DESC, d.id DESC LIMIT " . max(1, $gioi_han) . ' OFFSET ' . max(0, $lech),
            $ts
        );
    }

    public function dem_tim_kiem(array $f): int
    {
        [$dk, $ts] = $this->loc($f);
        return (int) CoSoDuLieu::lay_gia_tri(
            "SELECT COUNT(*) FROM don_hang_khach d JOIN doi_tac kh ON kh.id = d.khach_hang_id AND kh.cong_ty_id = d.cong_ty_id WHERE $dk", $ts
        );
    }

    /** Tổng thanh toán của các đơn khớp bộ lọc (hiện cuối danh sách). */
    public function tong_loc(array $f): float
    {
        [$dk, $ts] = $this->loc($f);
        return (float) CoSoDuLieu::lay_gia_tri(
            "SELECT COALESCE(SUM(d.tong_thanh_toan),0) FROM don_hang_khach d JOIN doi_tac kh ON kh.id = d.khach_hang_id AND kh.cong_ty_id = d.cong_ty_id WHERE $dk", $ts
        );
    }

    /** Tìm một đơn có xét phạm vi dữ liệu (ngoài phạm vi thì coi như không có). */
    public function tim_cho_man_hinh(int $id): ?array
    {
        [$pv, $pts] = self::pham_vi();
        return CoSoDuLieu::lay_mot(
            "SELECT d.*, kh.ten AS ten_khach, kh.ma AS ma_khach, cn.ten AS ten_chi_nhanh, nd.ho_ten AS ten_phu_trach, (SELECT tt.ma FROM tien_te tt WHERE tt.id = d.tien_te_id) AS ma_tien_te
               FROM don_hang_khach d JOIN doi_tac kh ON kh.id = d.khach_hang_id AND kh.cong_ty_id = d.cong_ty_id
               LEFT JOIN chi_nhanh cn ON cn.id = d.chi_nhanh_id AND cn.cong_ty_id = d.cong_ty_id
               LEFT JOIN nguoi_dung nd ON nd.id = d.nguoi_phu_trach_id AND nd.cong_ty_id = d.cong_ty_id
              WHERE d.id = ? AND d.cong_ty_id = ? AND d.da_xoa = 0 AND $pv",
            array_merge([$id, $this->cong_ty_id()], $pts)
        );
    }

    public function dong_cua(int $id): array
    {
        return CoSoDuLieu::lay_tat_ca(
            'SELECT l.*, m.ma AS ma_mat_hang, m.ten AS ten_mat_hang, v.ten AS ten_don_vi
               FROM don_hang_khach_dong l JOIN mat_hang m ON m.id = l.mat_hang_id AND m.cong_ty_id = l.cong_ty_id
               LEFT JOIN don_vi_tinh v ON v.id = l.don_vi_id AND v.cong_ty_id = l.cong_ty_id
              WHERE l.don_hang_id = ? AND l.cong_ty_id = ? ORDER BY l.so_dong',
            [$id, $this->cong_ty_id()]
        );
    }

    /**
     * Tính tiền. Mỗi dòng làm tròn 2 số lẻ rồi mới cộng.
     * @param array<int,array{so_luong:float,don_gia:float,ck:float,thue:float}> $dong
     * @return array{dong:array,tien_hang:float,chiet_khau:float,thue:float,thanh_toan:float}
     */
    public static function tinh(array $dong): array
    {
        $kq = ['dong' => [], 'tien_hang' => 0.0, 'chiet_khau' => 0.0, 'thue' => 0.0, 'thanh_toan' => 0.0];
        foreach ($dong as $i => $d) {
            $goc = round($d['so_luong'] * $d['don_gia'], 2);
            $ck = round($goc * $d['ck'] / 100, 2);
            $sau = round($goc - $ck, 2);
            $thue = round($sau * $d['thue'] / 100, 2);
            $kq['dong'][$i] = ['thanh_tien' => $sau, 'thue_gtgt_tien' => $thue];
            $kq['tien_hang'] += $goc;
            $kq['chiet_khau'] += $ck;
            $kq['thue'] += $thue;
        }
        $kq['tien_hang'] = round($kq['tien_hang'], 2);
        $kq['chiet_khau'] = round($kq['chiet_khau'], 2);
        $kq['thue'] = round($kq['thue'], 2);
        $kq['thanh_toan'] = round($kq['tien_hang'] - $kq['chiet_khau'] + $kq['thue'], 2);
        return $kq;
    }

    public function dat_dong(int $id, array $dong): void
    {
        $ct = $this->cong_ty_id();
        CoSoDuLieu::giao_dich(static function () use ($id, $ct, $dong): void {
            CoSoDuLieu::thuc_thi('DELETE FROM don_hang_khach_dong WHERE don_hang_id = ? AND cong_ty_id = ?', [$id, $ct]);
            foreach (array_values($dong) as $i => $d) {
                CoSoDuLieu::thuc_thi(
                    'INSERT INTO don_hang_khach_dong (cong_ty_id, don_hang_id, so_dong, mat_hang_id, mo_ta, so_luong, don_vi_id, don_gia, don_gia_ngoai_te, chiet_khau_phan_tram, thue_suat_id, thue_gtgt, thanh_tien)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    [$ct, $id, $i + 1, $d['mat_hang_id'], $d['mo_ta'], $d['so_luong'], $d['don_vi_id'], $d['don_gia'], $d['don_gia_ngoai_te'] ?? null, $d['ck'], $d['thue_suat_id'], $d['thue'], $d['thanh_tien']]
                );
            }
        });
    }

    /** Có phiếu xuất kho / phiếu thu gắn với đơn này không (các bảng này có thể chưa tồn tại ở giai đoạn hiện tại). */
    public function phieu_lien_quan(int $id): array
    {
        $kq = [];
        foreach ([['phieu_xuat_kho', 'don_hang_id', 'phiếu xuất kho'], ['phieu_thu_chi', 'don_hang_id', 'phiếu thu'], ['tra_lai_hang_khach', 'don_id', 'phiếu trả lại hàng']] as [$b, $c, $nhan]) {
            if (!CoSoDuLieu::co_bang($b) || !CoSoDuLieu::co_cot($b, $c)) {
                continue;
            }
            $n = (int) CoSoDuLieu::lay_gia_tri(
                "SELECT COUNT(*) FROM `$b` WHERE `$c` = ? AND cong_ty_id = ?" . (CoSoDuLieu::co_cot($b, 'da_xoa') ? ' AND da_xoa = 0' : ''), [$id, $this->cong_ty_id()]
            );
            if ($n > 0) {
                $kq[$nhan] = $n;
            }
        }
        return $kq;
    }

    public static function cho_sua(array $d): bool
    {
        return !(int) $d['da_ghi_so'] && in_array($d['trang_thai'], ['nhap', 'dang_xu_ly'], true)
            && $d['tinh_trang_giao'] === 'chua' && $d['tinh_trang_thanh_toan'] === 'chua';
    }

    /** Đổi trạng thái có điều kiện (chỉ chạy nếu đang đúng trạng thái cũ). */
    public function doi_trang_thai(int $id, array $tu, string $den): bool
    {
        return CoSoDuLieu::thuc_thi(
            'UPDATE don_hang_khach SET trang_thai = ?, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0 AND da_ghi_so = 0 AND trang_thai IN ('
            . implode(',', array_fill(0, count($tu), '?')) . ')',
            array_merge([$den, $id, $this->cong_ty_id()], $tu)
        ) === 1;
    }

    /** Số tiền đã thu của đơn (phiếu thu đã ghi sổ trừ phiếu chi hoàn tiền đã ghi sổ). */
    public function da_thu(int $id): float
    {
        return (float) CoSoDuLieu::lay_gia_tri(
            'SELECT COALESCE(SUM(IF(loai = \'thu\', so_tien_cong_no, -so_tien_cong_no)), 0) FROM phieu_thu_chi WHERE don_hang_id = ? AND cong_ty_id = ? AND da_ghi_so = 1 AND da_xoa = 0',
            [$id, $this->cong_ty_id()]
        );
    }

    /** Tính lại tình trạng thu tiền rồi đồng bộ trạng thái đơn. Gọi trong giao dịch, sau khi đã khóa đơn. */
    public function tinh_lai_thanh_toan(int $id): void
    {
        $ct = $this->cong_ty_id();
        $tong = (float) CoSoDuLieu::lay_gia_tri('SELECT tong_thanh_toan - tong_tra_lai FROM don_hang_khach WHERE id = ? AND cong_ty_id = ?', [$id, $ct]);
        $goc = (float) CoSoDuLieu::lay_gia_tri('SELECT tong_thanh_toan FROM don_hang_khach WHERE id = ? AND cong_ty_id = ?', [$id, $ct]);
        $da = $this->da_thu($id);
        $tt = ($goc > 0 && $da >= $tong - 0.005) ? 'du' : ($da > 0.004 ? 'mot_phan' : 'chua');
        CoSoDuLieu::thuc_thi('UPDATE don_hang_khach SET tinh_trang_thanh_toan = ?, phien_ban = phien_ban + 1 WHERE id = ? AND cong_ty_id = ?', [$tt, $id, $ct]);
        $this->dong_bo_trang_thai($id);
    }

    /** Giao đủ và thu đủ thì "Hoàn tất"; giao đủ thì "Đã giao hàng"; ngược lại lùi về trạng thái trước. */
    public function dong_bo_trang_thai(int $id): void
    {
        $ct = $this->cong_ty_id();
        $d = CoSoDuLieu::lay_mot('SELECT trang_thai, dang_don_hang, tinh_trang_giao, tinh_trang_thanh_toan FROM don_hang_khach WHERE id = ? AND cong_ty_id = ?', [$id, $ct]);
        if (!$d || !in_array($d['trang_thai'], ['dang_xu_ly', 'da_san_xuat_xong', 'da_giao_hang', 'hoan_tat'], true)) {
            return;
        }
        if ($d['tinh_trang_giao'] === 'du') {
            $dich = $d['tinh_trang_thanh_toan'] === 'du' ? 'hoan_tat' : 'da_giao_hang';
        } elseif (in_array($d['trang_thai'], ['da_giao_hang', 'hoan_tat'], true)) {
            $dich = $d['dang_don_hang'] === 'san_xuat_rieng' ? 'da_san_xuat_xong' : 'dang_xu_ly';
        } else {
            return;
        }
        if ($dich !== $d['trang_thai']) {
            CoSoDuLieu::thuc_thi('UPDATE don_hang_khach SET trang_thai = ? WHERE id = ? AND cong_ty_id = ?', [$dich, $id, $ct]);
        }
    }
}

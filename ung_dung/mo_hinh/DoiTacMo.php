<?php
declare(strict_types=1);

final class DoiTacMo extends Model
{
    protected string $bang = 'doi_tac';
    protected array $cot_ghi = [
        'ma', 'ten', 'ten_day_du', 'la_khach_hang', 'la_nha_cung_cap', 'la_doi_tac_khac', 'ma_so_thue', 'nhom_id', 'phan_khuc_id', 'nguon_id',
        'nguoi_phu_trach_id', 'nguoi_lien_he_chinh_id', 'dia_chi', 'dien_thoai', 'email', 'website', 'dieu_khoan_id', 'han_thanh_toan_ngay',
        'han_muc_cong_no', 'ghi_chu', 'dang_hoat_dong',
    ];
    protected array $cot_giai_phong = ['ma'];

    /** Cột cờ theo loại màn hình: khach_hang hoặc nha_cung_cap. */
    public static function cot_co(string $loai): string
    {
        return $loai === 'nha_cung_cap' ? 'la_nha_cung_cap' : 'la_khach_hang';
    }

    private static function dk_loai(string $loai): string
    {
        return $loai === 'tat_ca' ? '1 = 1' : 'dt.' . self::cot_co($loai) . ' = 1';
    }

    /** @param array<string,mixed> $f bộ lọc: loai (bắt buộc), q, nhom, phan_khuc, nguon, phu_trach, nhan[], tt, da_xoa, tu, den */
    private function loc(array $f): array
    {
        $ct = $this->cong_ty_id();
        $dk = ['dt.cong_ty_id = ?', 'dt.da_xoa = ?', self::dk_loai($f['loai'])];
        $ts = [$ct, !empty($f['da_xoa']) ? 1 : 0];
        [$pv, $pts] = PhamViDuLieu::dieu_kien('dt', null, ['nguoi_phu_trach_id', 'nguoi_tao_id']);
        $dk[] = $pv;
        $ts = array_merge($ts, $pts);
        if (($f['q'] ?? '') !== '') {
            $m = '%' . addcslashes((string) $f['q'], '%_\\') . '%';
            $dk[] = '(dt.ten LIKE ? OR dt.ma LIKE ? OR dt.ma_so_thue LIKE ? OR dt.dien_thoai LIKE ? OR dt.email LIKE ? OR dt.ten_day_du LIKE ?)';
            array_push($ts, $m, $m, $m, $m, $m, $m);
        }
        if ((int) ($f['nhom'] ?? 0) > 0) {
            $ds = $this->nhom_va_con((int) $f['nhom']);
            $dk[] = 'dt.nhom_id IN (' . implode(',', array_fill(0, count($ds), '?')) . ')';
            $ts = array_merge($ts, $ds);
        }
        foreach (['phan_khuc' => 'phan_khuc_id', 'nguon' => 'nguon_id', 'phu_trach' => 'nguoi_phu_trach_id'] as $k => $cot) {
            if ((int) ($f[$k] ?? 0) > 0) {
                $dk[] = "dt.$cot = ?";
                $ts[] = (int) $f[$k];
            }
        }
        $nhan = array_values(array_filter(array_map('intval', (array) ($f['nhan'] ?? []))));
        if ($nhan) {
            $dk[] = 'EXISTS (SELECT 1 FROM doi_tac_nhan x WHERE x.doi_tac_id = dt.id AND x.cong_ty_id = dt.cong_ty_id AND x.nhan_id IN (' . implode(',', array_fill(0, count($nhan), '?')) . '))';
            $ts = array_merge($ts, $nhan);
        }
        if (($f['tt'] ?? '') === 'hoat_dong') {
            $dk[] = 'dt.dang_hoat_dong = 1';
        } elseif (($f['tt'] ?? '') === 'ngung') {
            $dk[] = 'dt.dang_hoat_dong = 0';
        }
        if (KiemTra::ngay((string) ($f['tu'] ?? ''))) {
            $dk[] = 'DATE(dt.ngay_tao) >= ?';
            $ts[] = $f['tu'];
        }
        if (KiemTra::ngay((string) ($f['den'] ?? ''))) {
            $dk[] = 'DATE(dt.ngay_tao) <= ?';
            $ts[] = $f['den'];
        }
        return [implode(' AND ', $dk), $ts];
    }

    /** @return int[] id nhóm và mọi nhóm con (nhóm đối tác dạng cây) của công ty hiện tại */
    public function nhom_va_con(int $goc): array
    {
        $tat_ca = CoSoDuLieu::lay_tat_ca('SELECT id, nhom_cha_id FROM nhom_doi_tac WHERE cong_ty_id = ? AND da_xoa = 0', [$this->cong_ty_id()]);
        $ket_qua = [$goc];
        $them = true;
        while ($them) {
            $them = false;
            foreach ($tat_ca as $n) {
                if ($n['nhom_cha_id'] !== null && in_array((int) $n['nhom_cha_id'], $ket_qua, true) && !in_array((int) $n['id'], $ket_qua, true)) {
                    $ket_qua[] = (int) $n['id'];
                    $them = true;
                }
            }
        }
        return $ket_qua;
    }

    public function tim_kiem(array $f, int $gioi_han, int $lech): array
    {
        [$dk, $ts] = $this->loc($f);
        return CoSoDuLieu::lay_tat_ca(
            "SELECT dt.*, nh.ten AS ten_nhom, nd.ho_ten AS ten_phu_trach, lh.ho_ten AS ten_lien_he
               FROM doi_tac dt
               LEFT JOIN nhom_doi_tac nh ON nh.id = dt.nhom_id AND nh.cong_ty_id = dt.cong_ty_id
               LEFT JOIN nguoi_dung nd ON nd.id = dt.nguoi_phu_trach_id AND nd.cong_ty_id = dt.cong_ty_id
               LEFT JOIN nguoi_lien_he lh ON lh.id = dt.nguoi_lien_he_chinh_id AND lh.cong_ty_id = dt.cong_ty_id
              WHERE $dk ORDER BY dt.ten ASC, dt.id ASC LIMIT " . max(1, $gioi_han) . ' OFFSET ' . max(0, $lech),
            $ts
        );
    }

    public function dem_tim_kiem(array $f): int
    {
        [$dk, $ts] = $this->loc($f);
        return (int) CoSoDuLieu::lay_gia_tri("SELECT COUNT(*) FROM doi_tac dt WHERE $dk", $ts);
    }

    /** Tìm theo id, có xét phạm vi dữ liệu và loại màn hình. Cho phép xem cả bản đã xóa (để khôi phục) khi $ca_da_xoa. */
    public function tim_cho_man_hinh(int $id, string $loai, bool $ca_da_xoa = false): ?array
    {
        [$pv, $pts] = PhamViDuLieu::dieu_kien('dt', null, ['nguoi_phu_trach_id', 'nguoi_tao_id']);
        return CoSoDuLieu::lay_mot(
            'SELECT dt.* FROM doi_tac dt WHERE dt.id = ? AND dt.cong_ty_id = ? AND ' . self::dk_loai($loai)
            . ($ca_da_xoa ? '' : ' AND dt.da_xoa = 0') . " AND $pv",
            array_merge([$id, $this->cong_ty_id()], $pts)
        );
    }

    public function ma_da_ton_tai(string $ma, ?int $tru_id = null): bool
    {
        return (int) CoSoDuLieu::lay_gia_tri(
            'SELECT COUNT(*) FROM doi_tac WHERE cong_ty_id = ? AND da_xoa = 0 AND ma = ?' . ($tru_id ? ' AND id <> ' . (int) $tru_id : ''),
            [$this->cong_ty_id(), $ma]
        ) > 0;
    }

    /** Đối tác trùng tên hoặc mã số thuế (để cảnh báo, không chặn). */
    public function tim_trung(string $ten, string $mst, ?int $tru_id): array
    {
        $dk = ['cong_ty_id = ?', 'da_xoa = 0'];
        $ts = [$this->cong_ty_id()];
        if ($tru_id) {
            $dk[] = 'id <> ?';
            $ts[] = $tru_id;
        }
        $or = ['ten = ?'];
        $ts[] = $ten;
        if ($mst !== '') {
            $or[] = 'ma_so_thue = ?';
            $ts[] = $mst;
        }
        return CoSoDuLieu::lay_tat_ca('SELECT id, ma, ten, ma_so_thue FROM doi_tac WHERE ' . implode(' AND ', $dk) . ' AND (' . implode(' OR ', $or) . ') LIMIT 5', $ts);
    }

    /** @return array<int,array<string,mixed>> */
    public function lien_he_cua(int $id): array
    {
        return CoSoDuLieu::lay_tat_ca(
            'SELECT * FROM nguoi_lien_he WHERE doi_tac_id = ? AND cong_ty_id = ? ORDER BY la_chinh DESC, id ASC', [$id, $this->cong_ty_id()]
        );
    }

    /** Thay toàn bộ danh sách liên hệ; trả về id liên hệ chính (hoặc null). */
    public function dat_lien_he(int $id, array $dong): ?int
    {
        $ct = $this->cong_ty_id();
        return CoSoDuLieu::giao_dich(static function () use ($id, $ct, $dong): ?int {
            CoSoDuLieu::thuc_thi('DELETE FROM nguoi_lien_he WHERE doi_tac_id = ? AND cong_ty_id = ?', [$id, $ct]);
            $chinh = null;
            foreach ($dong as $d) {
                $lh = CoSoDuLieu::chen(
                    'INSERT INTO nguoi_lien_he (cong_ty_id, doi_tac_id, ho_ten, chuc_vu, dien_thoai, email, la_chinh) VALUES (?, ?, ?, ?, ?, ?, ?)',
                    [$ct, $id, $d['ho_ten'], $d['chuc_vu'] ?: null, $d['dien_thoai'] ?: null, $d['email'] ?: null, (int) $d['la_chinh']]
                );
                if ((int) $d['la_chinh'] === 1) {
                    $chinh = $lh;
                }
            }
            CoSoDuLieu::thuc_thi('UPDATE doi_tac SET nguoi_lien_he_chinh_id = ? WHERE id = ? AND cong_ty_id = ?', [$chinh, $id, $ct]);
            return $chinh;
        });
    }

    /** @return int[] */
    public function nhan_cua(int $id): array
    {
        return array_map('intval', array_column(CoSoDuLieu::lay_tat_ca(
            'SELECT nhan_id FROM doi_tac_nhan WHERE doi_tac_id = ? AND cong_ty_id = ?', [$id, $this->cong_ty_id()]
        ), 'nhan_id'));
    }

    public function dat_nhan(int $id, array $nhan_ids): void
    {
        $ct = $this->cong_ty_id();
        $hop_le = array_map('intval', array_column(CoSoDuLieu::lay_tat_ca('SELECT id FROM nhan_danh_dau WHERE cong_ty_id = ? AND da_xoa = 0', [$ct]), 'id'));
        $ds = array_values(array_unique(array_intersect(array_map('intval', $nhan_ids), $hop_le)));
        CoSoDuLieu::giao_dich(static function () use ($id, $ct, $ds): void {
            CoSoDuLieu::thuc_thi('DELETE FROM doi_tac_nhan WHERE doi_tac_id = ? AND cong_ty_id = ?', [$id, $ct]);
            foreach ($ds as $n) {
                CoSoDuLieu::thuc_thi('INSERT INTO doi_tac_nhan (doi_tac_id, nhan_id, cong_ty_id) VALUES (?, ?, ?)', [$id, $n, $ct]);
            }
        });
    }

    /** Nơi đối tác đang được dùng, để quyết định xóa hay chỉ ngừng. @return array<string,int> nhãn => số lượng */
    public function dang_dung(int $id): array
    {
        $ct = $this->cong_ty_id();
        $ket_qua = [];
        foreach ([
            ['don_hang_khach', 'khach_hang_id', 'đơn hàng của khách'], ['don_dat_ncc', 'nha_cung_cap_id', 'đơn đặt nhà cung cấp'],
            ['phieu_xuat_kho', 'khach_hang_id', 'phiếu xuất kho'], ['hoa_don_nhan_hang', 'nha_cung_cap_id', 'hóa đơn nhận hàng'],
            ['phieu_thu_chi', 'doi_tac_id', 'phiếu thu chi'],
        ] as [$bang, $cot, $nhan]) {
            if (!CoSoDuLieu::co_bang($bang)) {
                continue;
            }
            $so = (int) CoSoDuLieu::lay_gia_tri(
                "SELECT COUNT(*) FROM `$bang` WHERE `$cot` = ? AND cong_ty_id = ?" . (CoSoDuLieu::co_cot($bang, 'da_xoa') ? ' AND da_xoa = 0' : ''),
                [$id, $ct]
            );
            if ($so > 0) {
                $ket_qua[$nhan] = $so;
            }
        }
        return $ket_qua;
    }

    /** Công thức mã: lấy số kế tiếp, bỏ qua mã đã bị dùng (do người dùng tự gõ trùng kiểu). */
    public function ma_ke_tiep(string $loai): string
    {
        for ($i = 0; $i < 50; $i++) {
            $ma = DaySo::tiep_theo($loai === 'nha_cung_cap' ? 'nha_cung_cap' : 'khach_hang');
            if (!$this->ma_da_ton_tai($ma)) {
                return $ma;
            }
        }
        throw new \RuntimeException('Không sinh được mã đối tác không trùng.');
    }
}

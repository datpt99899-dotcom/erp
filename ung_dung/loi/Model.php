<?php
declare(strict_types=1);

/**
 * Lớp Model gốc, TỰ ĐỘNG tách dữ liệu theo công ty:
 *  - mọi SELECT/UPDATE/DELETE đều kèm "cong_ty_id = công ty hiện tại"
 *  - mọi INSERT tự gán cong_ty_id
 *  - tìm theo id cũng kèm công ty, đoán id của công ty khác sẽ trả về "không tìm thấy".
 * Model con muốn viết truy vấn riêng phải dùng $this->dieu_kien_goc() để không bỏ sót điều kiện này.
 */
abstract class Model
{
    protected string $bang = '';
    protected bool $theo_cong_ty = true;
    protected bool $xoa_mem = true;
    /** Cột được phép ghi (chống ghi đè cột nhạy cảm như cong_ty_id). */
    protected array $cot_ghi = [];
    /** Cột có ràng buộc duy nhất, được đổi tên khi xóa mềm để giải phóng giá trị cho bản ghi mới. */
    protected array $cot_giai_phong = [];

    public function ten_bang(): string
    {
        return $this->bang;
    }

    protected function cong_ty_id(): int
    {
        return CongTyHienTai::bat_buoc();
    }

    /** Điều kiện nền: công ty hiện tại và chưa xóa. Trả về [sql, tham số]. */
    protected function dieu_kien_goc(string $bi_danh = ''): array
    {
        $t = $bi_danh !== '' ? $bi_danh . '.' : '';
        $sql = [];
        $ts = [];
        if ($this->theo_cong_ty) {
            $sql[] = $t . 'cong_ty_id = ?';
            $ts[] = $this->cong_ty_id();
        }
        if ($this->xoa_mem) {
            $sql[] = $t . 'da_xoa = 0';
        }
        return [$sql ? implode(' AND ', $sql) : '1 = 1', $ts];
    }

    /** @param array<string,mixed> $loc cột => giá trị (so sánh bằng; null nghĩa là IS NULL) */
    protected function ghep_loc(array $loc): array
    {
        [$sql, $ts] = $this->dieu_kien_goc();
        foreach ($loc as $cot => $gia_tri) {
            if (!CoSoDuLieu::ten_hop_le((string) $cot)) {
                throw new \InvalidArgumentException('Tên cột không hợp lệ: ' . $cot);
            }
            if ($gia_tri === null) {
                $sql .= " AND `$cot` IS NULL";
            } else {
                $sql .= " AND `$cot` = ?";
                $ts[] = $gia_tri;
            }
        }
        return [$sql, $ts];
    }

    public function tim(int $id): ?array
    {
        [$sql, $ts] = $this->dieu_kien_goc();
        return CoSoDuLieu::lay_mot("SELECT * FROM `{$this->bang}` WHERE id = ? AND $sql", array_merge([$id], $ts));
    }

    /** @return array<int,array<string,mixed>> */
    public function danh_sach(array $loc = [], string $sap_xep = 'id DESC', ?int $gioi_han = null, int $lech = 0): array
    {
        [$sql, $ts] = $this->ghep_loc($loc);
        $cau = "SELECT * FROM `{$this->bang}` WHERE $sql ORDER BY " . $this->sap_xep_an_toan($sap_xep);
        if ($gioi_han !== null) {
            $cau .= ' LIMIT ' . max(0, (int) $gioi_han) . ' OFFSET ' . max(0, $lech);
        }
        return CoSoDuLieu::lay_tat_ca($cau, $ts);
    }

    public function dem(array $loc = []): int
    {
        [$sql, $ts] = $this->ghep_loc($loc);
        return (int) CoSoDuLieu::lay_gia_tri("SELECT COUNT(*) FROM `{$this->bang}` WHERE $sql", $ts);
    }

    public function tao(array $du_lieu): int
    {
        $du_lieu = $this->loc_cot_ghi($du_lieu);
        if ($this->theo_cong_ty) {
            $du_lieu['cong_ty_id'] = $this->cong_ty_id();
        }
        $nd = XacThuc::nguoi_dung();
        if ($nd && CoSoDuLieu::co_cot($this->bang, 'nguoi_tao_id')) {
            $du_lieu['nguoi_tao_id'] = (int) $nd['id'];
        }
        $cot = array_keys($du_lieu);
        foreach ($cot as $c) {
            if (!CoSoDuLieu::ten_hop_le((string) $c)) {
                throw new \InvalidArgumentException('Tên cột không hợp lệ: ' . $c);
            }
        }
        $sql = 'INSERT INTO `' . $this->bang . '` (`' . implode('`,`', $cot) . '`) VALUES ('
            . implode(',', array_fill(0, count($cot), '?')) . ')';
        return CoSoDuLieu::chen($sql, array_values($du_lieu));
    }

    public function cap_nhat(int $id, array $du_lieu): bool
    {
        $du_lieu = $this->loc_cot_ghi($du_lieu);
        if (!$du_lieu) {
            return false;
        }
        [$dk, $ts] = $this->dieu_kien_goc();
        $gan = [];
        foreach (array_keys($du_lieu) as $c) {
            if (!CoSoDuLieu::ten_hop_le((string) $c)) {
                throw new \InvalidArgumentException('Tên cột không hợp lệ: ' . $c);
            }
            $gan[] = "`$c` = ?";
        }
        CoSoDuLieu::thuc_thi(
            "UPDATE `{$this->bang}` SET " . implode(', ', $gan) . " WHERE id = ? AND $dk",
            array_merge(array_values($du_lieu), [$id], $ts)
        );
        return true;
    }

    public function xoa(int $id): bool
    {
        [$dk, $ts] = $this->dieu_kien_goc();
        if ($this->xoa_mem) {
            $gan = ['da_xoa = 1'];
            foreach ($this->cot_giai_phong as $cot) {
                $gan[] = "`$cot` = CONCAT(`$cot`, '~', id)";
            }
            return CoSoDuLieu::thuc_thi(
                "UPDATE `{$this->bang}` SET " . implode(', ', $gan) . " WHERE id = ? AND $dk",
                array_merge([$id], $ts)
            ) > 0;
        }
        return CoSoDuLieu::thuc_thi("DELETE FROM `{$this->bang}` WHERE id = ? AND $dk", array_merge([$id], $ts)) > 0;
    }

    private function loc_cot_ghi(array $du_lieu): array
    {
        if (!$this->cot_ghi) {
            throw new \LogicException('Model ' . static::class . ' chưa khai báo cot_ghi.');
        }
        return array_intersect_key($du_lieu, array_flip($this->cot_ghi));
    }

    private function sap_xep_an_toan(string $sap_xep): string
    {
        $phan = [];
        foreach (explode(',', $sap_xep) as $p) {
            if (!preg_match('/^\s*([a-z_][a-z0-9_.]*)(\s+(ASC|DESC))?\s*$/i', $p, $m)) {
                throw new \InvalidArgumentException('Thứ tự sắp xếp không hợp lệ.');
            }
            $phan[] = $m[1] . (isset($m[3]) ? ' ' . strtoupper($m[3]) : '');
        }
        return implode(', ', $phan);
    }
}

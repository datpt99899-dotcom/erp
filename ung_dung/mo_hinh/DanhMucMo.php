<?php
declare(strict_types=1);

/** Model dùng chung cho mọi danh mục khai báo trong cau_hinh/danh_muc_chung.php. */
final class DanhMucMo extends Model
{
    public function __construct(private array $dm)
    {
        $this->bang = $dm['bang'];
        $this->theo_cong_ty = ($dm['pham_vi'] ?? 'cong_ty') === 'cong_ty';
        $tn = $dm['tinh_nang'] ?? [];
        $this->xoa_mem = in_array('xoa_mem', $tn, true);
        $cot = [];
        foreach ($dm['cot'] as $c) {
            $cot[] = $c['cot_that'] ?? $c['khoa'];
        }
        foreach (['thu_tu' => 'thu_tu', 'mac_dinh' => 'la_mac_dinh', 'ngung' => 'dang_hoat_dong'] as $tinh_nang => $c) {
            if (in_array($tinh_nang, $tn, true)) {
                $cot[] = $c;
            }
        }
        $this->cot_ghi = $cot;
        $this->cot_giai_phong = $dm['cot_giai_phong'] ?? (in_array('ma', array_column($dm['cot'], 'khoa'), true) ? ['ma'] : []);
    }

    public function dinh_nghia(): array
    {
        return $this->dm;
    }

    /** @return array{0:string,1:array} điều kiện nền (công ty hiện tại, chưa xóa) */
    public function dk_goc(): array
    {
        return $this->dieu_kien_goc();
    }

    public function co_tinh_nang(string $t): bool
    {
        return in_array($t, $this->dm['tinh_nang'] ?? [], true);
    }

    /** Khóa duy nhất theo công ty: (cong_ty_id, ma) cho danh mục khu vực công ty, ma cho khu vực hệ thống. */
    public function ma_da_ton_tai(string $ma, ?int $tru_id = null): bool
    {
        [$dk, $ts] = $this->dieu_kien_goc();
        $sql = "SELECT COUNT(*) FROM `{$this->bang}` WHERE $dk AND ma = ?";
        $ts[] = $ma;
        if ($tru_id) {
            $sql .= ' AND id <> ?';
            $ts[] = $tru_id;
        }
        return (int) CoSoDuLieu::lay_gia_tri($sql, $ts) > 0;
    }

    /** Số nơi đang dùng bản ghi này: [nhãn => số lượng]. Bảng chưa tồn tại (giai đoạn sau) thì bỏ qua. */
    public function dang_dung(int $id): array
    {
        $kq = [];
        foreach ($this->dm['dang_dung'] ?? [] as [$bang, $cot, $nhan]) {
            if (!CoSoDuLieu::ten_hop_le($bang) || !CoSoDuLieu::ten_hop_le($cot) || !CoSoDuLieu::co_bang($bang) || !CoSoDuLieu::co_cot($bang, $cot)) {
                continue;
            }
            $sql = "SELECT COUNT(*) FROM `$bang` WHERE `$cot` = ?";
            $ts = [$id];
            if ($this->theo_cong_ty && CoSoDuLieu::co_cot($bang, 'cong_ty_id')) {
                $sql .= ' AND cong_ty_id = ?';
                $ts[] = $this->cong_ty_id();
            }
            if (CoSoDuLieu::co_cot($bang, 'da_xoa')) {
                $sql .= ' AND da_xoa = 0';
            }
            $n = (int) CoSoDuLieu::lay_gia_tri($sql, $ts);
            if ($n > 0) {
                $kq[$nhan] = $n;
            }
        }
        return $kq;
    }

    /** Gộp bản ghi $nguon vào $dich: chuyển mọi tham chiếu sang $dich rồi xóa $nguon. */
    public function gop(int $nguon, int $dich): void
    {
        if ($nguon === $dich || !$this->tim($nguon) || !$this->tim($dich)) {
            throw new \RuntimeException('Không thể gộp: bản ghi không hợp lệ.');
        }
        CoSoDuLieu::giao_dich(function () use ($nguon, $dich): void {
            foreach ($this->dm['dang_dung'] ?? [] as [$bang, $cot]) {
                if (!CoSoDuLieu::ten_hop_le($bang) || !CoSoDuLieu::ten_hop_le($cot) || !CoSoDuLieu::co_bang($bang) || !CoSoDuLieu::co_cot($bang, $cot)) {
                    continue;
                }
                $sql = "UPDATE `$bang` SET `$cot` = ? WHERE `$cot` = ?";
                $ts = [$dich, $nguon];
                if ($this->theo_cong_ty && CoSoDuLieu::co_cot($bang, 'cong_ty_id')) {
                    $sql .= ' AND cong_ty_id = ?';
                    $ts[] = $this->cong_ty_id();
                }
                CoSoDuLieu::thuc_thi($sql, $ts);
            }
            $this->xoa($nguon);
        });
    }

    public function so_thu_tu_ke_tiep(): int
    {
        if (!$this->co_tinh_nang('thu_tu')) {
            return 0;
        }
        [$dk, $ts] = $this->dieu_kien_goc();
        return (int) CoSoDuLieu::lay_gia_tri("SELECT COALESCE(MAX(thu_tu), 0) + 1 FROM `{$this->bang}` WHERE $dk", $ts);
    }

    /** Đổi chỗ thứ tự với bản ghi liền kề: huong = -1 (lên) hoặc 1 (xuống). */
    public function doi_thu_tu(int $id, int $huong): void
    {
        $dong = $this->danh_sach([], 'thu_tu ASC, id ASC');
        foreach ($dong as $i => $d) {
            if ((int) $d['id'] === $id) {
                $j = $i + $huong;
                if (!isset($dong[$j])) {
                    return;
                }
                // Đánh lại thứ tự theo vị trí để tránh trùng giá trị
                [$dong[$i], $dong[$j]] = [$dong[$j], $dong[$i]];
                break;
            }
        }
        foreach ($dong as $vt => $d) {
            if ((int) $d['thu_tu'] !== $vt + 1) {
                $this->cap_nhat((int) $d['id'], ['thu_tu' => $vt + 1]);
            }
        }
    }
}

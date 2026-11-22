<?php
declare(strict_types=1);

final class VaiTroMo extends Model
{
    protected string $bang = 'vai_tro';
    protected array $cot_ghi = ['ma', 'ten', 'mo_ta', 'pham_vi_du_lieu'];
    protected array $cot_giai_phong = ['ma'];

    /** @return array<int,array<string,mixed>> kèm số người dùng */
    public function danh_sach_kem_so_nguoi(): array
    {
        [$dk, $ts] = $this->dieu_kien_goc('vt');
        return CoSoDuLieu::lay_tat_ca(
            "SELECT vt.*, (SELECT COUNT(*) FROM nguoi_dung nd WHERE nd.vai_tro_id = vt.id AND nd.da_xoa = 0) AS so_nguoi
               FROM vai_tro vt WHERE $dk ORDER BY vt.la_quan_tri DESC, vt.ten",
            $ts
        );
    }

    /** @return array<string,bool> mã quyền đang có của vai trò */
    public function ma_quyen(int $id): array
    {
        $kq = [];
        foreach (CoSoDuLieu::lay_tat_ca(
            'SELECT q.ma FROM vai_tro_quyen vq JOIN quyen q ON q.id = vq.quyen_id JOIN vai_tro vt ON vt.id = vq.vai_tro_id
              WHERE vq.vai_tro_id = ? AND vt.cong_ty_id = ?',
            [$id, $this->cong_ty_id()]
        ) as $d) {
            $kq[$d['ma']] = true;
        }
        return $kq;
    }

    public function dat_quyen(int $id, array $ma_quyen): void
    {
        if (!$this->tim($id)) {
            throw new \RuntimeException('Vai trò không thuộc công ty hiện tại.');
        }
        $ma_quyen = array_values(array_unique(array_filter($ma_quyen, 'is_string')));
        CoSoDuLieu::giao_dich(static function () use ($id, $ma_quyen): void {
            CoSoDuLieu::thuc_thi('DELETE FROM vai_tro_quyen WHERE vai_tro_id = ?', [$id]);
            if ($ma_quyen) {
                $in = implode(',', array_fill(0, count($ma_quyen), '?'));
                CoSoDuLieu::thuc_thi("INSERT INTO vai_tro_quyen (vai_tro_id, quyen_id) SELECT ?, id FROM quyen WHERE ma IN ($in)", array_merge([$id], $ma_quyen));
            }
        });
    }
}

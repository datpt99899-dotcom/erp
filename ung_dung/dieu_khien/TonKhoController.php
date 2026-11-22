<?php
declare(strict_types=1);

/** Tồn kho hiện tại và thẻ kho (lịch sử xuất nhập của một mặt hàng). Quyền xem: phieu_kho.xem. */
final class TonKhoController extends Controller
{
    /** Tồn sổ sách của một mặt hàng trong một kho (dùng khi nhập phiếu kiểm kê). */
    public function nhanh(array $t): void
    {
        $ct = CongTyHienTai::bat_buoc();
        $kho = $this->nhap_so('kho');
        $mh = $this->nhap_so('mh');
        if ((int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM kho WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0', [$kho, $ct]) === 0
            || (int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM mat_hang WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0', [$mh, $ct]) === 0) {
            $this->json(['ok' => false]);
        }
        $this->json(['ok' => true, 'ton' => TonKho::ton($kho, $mh)]);
    }

    public function ds(array $t): void
    {
        $f = ['q' => $this->nhap('q'), 'kho' => $this->nhap_so('kho'), 'con_hang' => $this->nhap('con_hang') === '1' ? 1 : 0];
        $dk = ['m.cong_ty_id = ?', 'm.da_xoa = 0', 'm.loai = \'hang_hoa\''];
        $ts = [CongTyHienTai::bat_buoc()];
        if ($f['q'] !== '') {
            $k = '%' . addcslashes($f['q'], '%_\\') . '%';
            $dk[] = '(m.ten LIKE ? OR m.ma LIKE ? OR m.ma_vach LIKE ?)';
            array_push($ts, $k, $k, $k);
        }
        $loc_kho = '';
        $ts_kho = [];
        if ($f['kho'] > 0) {
            $loc_kho = ' AND tk.kho_id = ?';
            $ts_kho[] = $f['kho'];
        }
        $dong = CoSoDuLieu::lay_tat_ca(
            "SELECT m.id, m.ma, m.ten, m.ton_toi_thieu, v.ten AS ten_don_vi, COALESCE(SUM(tk.so_luong), 0) AS ton
               FROM mat_hang m LEFT JOIN don_vi_tinh v ON v.id = m.don_vi_id AND v.cong_ty_id = m.cong_ty_id
               LEFT JOIN ton_kho tk ON tk.mat_hang_id = m.id AND tk.cong_ty_id = m.cong_ty_id$loc_kho
              WHERE " . implode(' AND ', $dk) . ' GROUP BY m.id, m.ma, m.ten, m.ton_toi_thieu, v.ten'
            . ($f['con_hang'] ? ' HAVING ton > 0' : '') . ' ORDER BY m.ten LIMIT 500',
            array_merge($ts_kho, $ts)
        );
        if ($this->nhap('xuat') === '1') {
            $this->xuat_excel('phieu_kho.xuat', 'ton_kho', 'Tồn kho', ['Mã', 'Mặt hàng', 'ĐVT', 'Tồn tối thiểu', 'Tồn hiện tại'],
                array_map(static fn(array $d): array => [$d['ma'], $d['ten'], $d['ten_don_vi'], (float) $d['ton_toi_thieu'], (float) $d['ton']], $dong));
        }
        $theo_kho = [];
        foreach (CoSoDuLieu::lay_tat_ca('SELECT tk.mat_hang_id, k.ten AS ten_kho, tk.so_luong FROM ton_kho tk JOIN kho k ON k.id = tk.kho_id AND k.cong_ty_id = tk.cong_ty_id WHERE tk.cong_ty_id = ? AND tk.so_luong <> 0 ORDER BY k.ten', [CongTyHienTai::bat_buoc()]) as $r) {
            $theo_kho[(int) $r['mat_hang_id']][] = $r;
        }
        $this->hien('ton_kho/ds', ['tieu_de' => 'Tồn kho', 'dong' => $dong, 'f' => $f, 'kho' => PhamViDuLieu::kho_hoat_dong(), 'theo_kho' => $theo_kho]);
    }

    public function the_kho(array $t): void
    {
        $mh = CoSoDuLieu::lay_mot('SELECT id, ma, ten FROM mat_hang WHERE id = ? AND cong_ty_id = ? AND da_xoa = 0', [(int) $t['id'], CongTyHienTai::bat_buoc()]) ?? $this->khong_tim_thay();
        $dong = CoSoDuLieu::lay_tat_ca(
            'SELECT s.*, k.ten AS ten_kho FROM so_kho s JOIN kho k ON k.id = s.kho_id AND k.cong_ty_id = s.cong_ty_id
              WHERE s.cong_ty_id = ? AND s.mat_hang_id = ? ORDER BY s.ngay DESC, s.id DESC LIMIT 300', [CongTyHienTai::bat_buoc(), (int) $mh['id']]
        );
        $so = [];
        foreach ($dong as $d) {
            $so[$d['loai_chung_tu']][] = (int) $d['chung_tu_id'];
        }
        $nhan = [];
        $bang_cua = ['phieu_kho' => 'phieu_kho', 'phieu_xuat_kho' => 'phieu_xuat_kho', 'hoa_don_nhan_hang' => 'hoa_don_nhan_hang', 'tra_lai_hang_khach' => 'tra_lai_hang_khach', 'tra_lai_hang_ncc' => 'tra_lai_hang_ncc',
            'chi_phi_bo_sung' => 'chi_phi_bo_sung', 'san_xuat_nvl' => 'lenh_san_xuat', 'san_xuat_tp' => 'lenh_san_xuat', 'kiem_ke' => 'phieu_kiem_ke', 'chuyen_kho_nhap' => 'phieu_chuyen_kho', 'chuyen_kho_xuat' => 'phieu_chuyen_kho'];
        foreach ($bang_cua as $loai => $bang) {
            if (!CoSoDuLieu::lay_gia_tri("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = ? AND column_name = 'so'", [$bang])) {
                continue;
            }
            if (empty($so[$loai])) {
                continue;
            }
            $ids = array_values(array_unique($so[$loai]));
            foreach (CoSoDuLieu::lay_tat_ca("SELECT id, so FROM $bang WHERE cong_ty_id = ? AND id IN (" . implode(',', array_fill(0, count($ids), '?')) . ')', array_merge([CongTyHienTai::bat_buoc()], $ids)) as $r) {
                $nhan[$loai][(int) $r['id']] = $r['so'];
            }
        }
        $this->hien('ton_kho/the_kho', ['tieu_de' => 'Thẻ kho: ' . $mh['ten'], 'mh' => $mh, 'dong' => $dong, 'nhan' => $nhan]);
    }
}

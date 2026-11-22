<?php
declare(strict_types=1);

/** Các thao tác của thanh biểu tượng bên phải: lịch sử, yêu thích, thông báo. Trả về JSON. */
final class ThanhPhaiController extends Controller
{
    /** Tìm nhanh toàn hệ thống: đối tác, mặt hàng, chứng từ. Chỉ trả những gì người dùng có quyền xem. */
    public function tim(array $t): void
    {
        $q = trim($this->nhap('q'));
        if (mb_strlen($q) < 2 || mb_strlen($q) > 60) {
            $this->json(['muc' => []]);
        }
        $ct = CongTyHienTai::bat_buoc();
        $lk = '%' . addcslashes($q, '%_\\') . '%';
        $kq = [];
        foreach (['khach_hang' => ['khach-hang', 'la_khach_hang', 'Khách hàng'], 'nha_cung_cap' => ['nha-cung-cap', 'la_nha_cung_cap', 'Nhà cung cấp']] as $q_ma => [$duong, $cot, $nhan]) {
            if (!XacThuc::co_quyen($q_ma . '.xem')) {
                continue;
            }
            foreach (CoSoDuLieu::lay_tat_ca("SELECT ma, ten FROM doi_tac WHERE cong_ty_id = ? AND da_xoa = 0 AND $cot = 1 AND (ten LIKE ? OR ma LIKE ? OR ma_so_thue LIKE ? OR dien_thoai LIKE ?) ORDER BY ten LIMIT 5", [$ct, $lk, $lk, $lk, $lk]) as $x) {
                $kq[] = ['ten' => $x['ten'], 'phu' => $nhan . ' · ' . $x['ma'], 'url' => url('/' . $duong . '?q=' . rawurlencode($x['ma']))];
            }
        }
        if (XacThuc::co_quyen('mat_hang.xem')) {
            foreach (CoSoDuLieu::lay_tat_ca('SELECT ma, ten FROM mat_hang WHERE cong_ty_id = ? AND da_xoa = 0 AND (ten LIKE ? OR ma LIKE ? OR ma_vach LIKE ?) ORDER BY ten LIMIT 5', [$ct, $lk, $lk, $lk]) as $x) {
                $kq[] = ['ten' => $x['ten'], 'phu' => 'Mặt hàng · ' . $x['ma'], 'url' => url('/mat-hang?q=' . rawurlencode($x['ma']))];
            }
        }
        $chung_tu = [
            ['don_hang_khach.xem', 'don_hang_khach', 'Đơn hàng khách', '/don-hang-khach/', ['nguoi_phu_trach_id', 'nguoi_tao_id']],
            ['don_dat_ncc.xem', 'don_dat_ncc', 'Đơn đặt nhà cung cấp', '/don-dat-ncc/', ['nguoi_phu_trach_id', 'nguoi_tao_id']],
            ['phieu_thu_chi.xem', 'phieu_thu_chi', 'Phiếu thu, chi', '/phieu-thu-chi/', ['nguoi_tao_id']],
        ];
        foreach ($chung_tu as [$quyen, $bang, $nhan, $duong, $cot_nguoi]) {
            if (!XacThuc::co_quyen($quyen)) {
                continue;
            }
            [$pv, $pts] = PhamViDuLieu::dieu_kien('c', 'chi_nhanh_id', $cot_nguoi);
            foreach (CoSoDuLieu::lay_tat_ca("SELECT c.id, c.so, c.ngay FROM $bang c WHERE c.cong_ty_id = ? AND c.da_xoa = 0 AND c.so LIKE ? AND $pv ORDER BY c.ngay DESC, c.id DESC LIMIT 5", array_merge([$ct, $lk], $pts)) as $x) {
                $kq[] = ['ten' => $x['so'], 'phu' => $nhan . ' · ' . ngay($x['ngay']), 'url' => url($duong . (int) $x['id'])];
            }
        }
        $this->json(['muc' => $kq]);
    }

    public function lich_su(array $t): void
    {
        $this->json(['muc' => array_map(static fn(array $d): array => [
            'tieu_de' => $d['tieu_de'], 'url' => url($d['duong_dan']), 'luc' => ngay_gio($d['ngay_tao']),
        ], LichSu::gan_day(20))]);
    }

    public function yeu_thich(array $t): void
    {
        $this->json(['khoa' => $this->khoa_yeu_thich()]);
    }

    public function chuyen_yeu_thich(array $t): void
    {
        $nd = XacThuc::nguoi_dung();
        $khoa = $this->nhap('khoa');
        if (!preg_match('/^[a-z0-9_]{2,80}$/', $khoa)) {
            $this->json(['ok' => false], 422);
        }
        $da_co = (int) CoSoDuLieu::lay_gia_tri('SELECT COUNT(*) FROM muc_yeu_thich WHERE nguoi_dung_id = ? AND khoa_menu = ?', [$nd['id'], $khoa]);
        if ($da_co) {
            CoSoDuLieu::thuc_thi('DELETE FROM muc_yeu_thich WHERE nguoi_dung_id = ? AND khoa_menu = ?', [$nd['id'], $khoa]);
        } else {
            CoSoDuLieu::thuc_thi('INSERT INTO muc_yeu_thich (cong_ty_id, nguoi_dung_id, khoa_menu) VALUES (?, ?, ?)', [$nd['cong_ty_id'], $nd['id'], $khoa]);
        }
        $this->json(['ok' => true, 'khoa' => $this->khoa_yeu_thich()]);
    }

    public function thong_bao(array $t): void
    {
        $nd = XacThuc::nguoi_dung();
        $ds = CoSoDuLieu::lay_tat_ca(
            'SELECT id, tieu_de, noi_dung, duong_dan, da_doc, ngay_tao FROM thong_bao WHERE nguoi_dung_id = ? AND cong_ty_id = ? ORDER BY id DESC LIMIT 30',
            [$nd['id'], $nd['cong_ty_id']]
        );
        $he_thong = CoSoDuLieu::lay_tat_ca(
            'SELECT tieu_de, noi_dung FROM thong_bao_he_thong WHERE dang_hoat_dong = 1 AND da_xoa = 0 AND CURDATE() BETWEEN tu_ngay AND den_ngay
               AND (cong_ty_id IS NULL OR cong_ty_id = ?) ORDER BY id DESC LIMIT 5',
            [$nd['cong_ty_id']]
        );
        $this->json(['muc' => $ds, 'he_thong' => $he_thong, 'chua_doc' => count(array_filter($ds, static fn(array $d): bool => !(int) $d['da_doc']))]);
    }

    public function doc_het(array $t): void
    {
        $nd = XacThuc::nguoi_dung();
        CoSoDuLieu::thuc_thi('UPDATE thong_bao SET da_doc = 1 WHERE nguoi_dung_id = ? AND cong_ty_id = ?', [$nd['id'], $nd['cong_ty_id']]);
        $this->json(['ok' => true]);
    }

    /** @return array<int,string> */
    private function khoa_yeu_thich(): array
    {
        $nd = XacThuc::nguoi_dung();
        return array_column(CoSoDuLieu::lay_tat_ca('SELECT khoa_menu FROM muc_yeu_thich WHERE nguoi_dung_id = ? ORDER BY id', [$nd['id']]), 'khoa_menu');
    }
}

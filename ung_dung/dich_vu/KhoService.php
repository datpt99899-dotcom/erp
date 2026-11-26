<?php
declare(strict_types=1);

/** Ghi sổ kho: cộng/trừ tồn và lưu dòng sổ. Chỉ hàng hóa (không phải dịch vụ) mới có tồn. */
final class KhoService
{
    /** Giữ lại những mặt hàng là hàng hóa. @param array<int,float> $dong mat_hang_id => số lượng đổi */
    public static function chi_hang_hoa(array $dong): array
    {
        if (!$dong) {
            return [];
        }
        $ids = array_keys($dong);
        $hop = array_column(CoSoDuLieu::lay_tat_ca(
            'SELECT id FROM mat_hang WHERE cong_ty_id = ? AND loai = \'hang_hoa\' AND id IN (' . implode(',', array_fill(0, count($ids), '?')) . ')',
            array_merge([CongTyHienTai::bat_buoc()], array_map('intval', $ids))
        ), 'id');
        return array_intersect_key($dong, array_flip(array_map('intval', $hop)));
    }

    /**
     * Áp dụng thay đổi tồn cho một chứng từ và cập nhật giá vốn bình quân gia quyền di động. Phải gọi trong giao dịch.
     * Nhập: giá vốn mới = (giá trị tồn cũ + giá trị nhập) / (tồn cũ + nhập); xuất lấy giá vốn hiện tại.
     * @param array<int,float> $dong mat_hang_id => số lượng đổi (dương: nhập, âm: xuất)
     * @param array<int,float> $gia mat_hang_id => giá vốn đơn vị của hàng nhập (bỏ trống: lấy giá vốn hiện tại, hoặc giá mua nếu chưa có)
     * @return array<int,float> mat_hang_id => giá vốn đơn vị đã dùng cho dòng sổ
     * @throws KhoLoi nếu tồn không đủ
     */
    /**
     * Giá vốn bình quân gia quyền di động sau một lần nhập: (tồn × giá vốn cũ + nhập × đơn giá nhập) / (tồn + nhập).
     * Tồn không dương (hết hàng hoặc âm) thì giá vốn mới là đơn giá nhập. Hàm thuần, không đọc CSDL.
     */
    public static function gia_von_binh_quan(float $ton, float $gia_von_cu, float $nhap, float $don_gia_nhap): float
    {
        $moi = round($ton + $nhap, 3);
        return ($ton > 0 && $moi > 0) ? (($ton * $gia_von_cu) + ($nhap * $don_gia_nhap)) / $moi : $don_gia_nhap;
    }

    public static function ap_dung(string $loai_ct, int $chung_tu_id, string $ngay, int $kho_id, array $dong, array $gia = []): array
    {
        $ct = CongTyHienTai::bat_buoc();
        $dong = self::chi_hang_hoa($dong);
        ksort($dong); // thứ tự khóa cố định để tránh khóa chết khi hai phiếu chạy cùng lúc
        $da_dung = [];
        foreach ($dong as $mh => $delta) {
            $mh = (int) $mh;
            CoSoDuLieu::thuc_thi('INSERT IGNORE INTO ton_kho (cong_ty_id, kho_id, mat_hang_id, so_luong) VALUES (?, ?, ?, 0)', [$ct, $kho_id, $mh]);
            $r = CoSoDuLieu::lay_mot('SELECT so_luong, gia_von FROM ton_kho WHERE cong_ty_id = ? AND kho_id = ? AND mat_hang_id = ? FOR UPDATE', [$ct, $kho_id, $mh]);
            $ton = (float) $r['so_luong'];
            $gv = (float) $r['gia_von'];
            $moi = round($ton + $delta, 3);
            if ($moi < 0) {
                $ten = (string) CoSoDuLieu::lay_gia_tri('SELECT CONCAT(ma, \' - \', ten) FROM mat_hang WHERE id = ? AND cong_ty_id = ?', [$mh, $ct]);
                throw new KhoLoi("Không đủ tồn kho cho $ten: còn " . so_luong($ton, 3) . ', cần ' . so_luong(-$delta, 3) . '.');
            }
            if ($gv <= 0) {
                $gv = (float) CoSoDuLieu::lay_gia_tri('SELECT gia_mua FROM mat_hang WHERE id = ? AND cong_ty_id = ?', [$mh, $ct]);
            }
            if ($delta > 0) {
                $don_gia = isset($gia[$mh]) ? max(0.0, (float) $gia[$mh]) : $gv;
                $gv_moi = self::gia_von_binh_quan($ton, $gv, $delta, $don_gia);
                $dung = $don_gia;
            } else {
                $gv_moi = $gv;
                $dung = $gv;
            }
            $da_dung[$mh] = round($dung, 4);
            CoSoDuLieu::thuc_thi('UPDATE ton_kho SET so_luong = ?, gia_von = ? WHERE cong_ty_id = ? AND kho_id = ? AND mat_hang_id = ?', [$moi, round($gv_moi, 4), $ct, $kho_id, $mh]);
            CoSoDuLieu::thuc_thi(
                'INSERT INTO so_kho (cong_ty_id, kho_id, mat_hang_id, ngay, loai_chung_tu, chung_tu_id, so_luong, gia_von, nguoi_tao_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [$ct, $kho_id, $mh, $ngay, $loai_ct, $chung_tu_id, $delta, round($dung, 4), XacThuc::nguoi_dung()['id'] ?? null]
            );
        }
        return $da_dung;
    }

    /**
     * Hoàn lại toàn bộ ảnh hưởng của một chứng từ (khi bỏ ghi sổ), kể cả giá vốn: rút giá trị nhập ra khỏi giá vốn bình quân,
     * hoặc cộng lại hàng đã xuất theo giá vốn lúc xuất. Phải gọi trong giao dịch. @throws KhoLoi
     */
    public static function hoan(string $loai_ct, int $chung_tu_id): void
    {
        $ct = CongTyHienTai::bat_buoc();
        $dong = CoSoDuLieu::lay_tat_ca(
            'SELECT kho_id, mat_hang_id, so_luong, gia_von FROM so_kho WHERE cong_ty_id = ? AND loai_chung_tu = ? AND chung_tu_id = ? ORDER BY kho_id, mat_hang_id, id DESC',
            [$ct, $loai_ct, $chung_tu_id]
        );
        foreach ($dong as $d) {
            $mh = (int) $d['mat_hang_id'];
            $kho = (int) $d['kho_id'];
            $r = CoSoDuLieu::lay_mot('SELECT so_luong, gia_von FROM ton_kho WHERE cong_ty_id = ? AND kho_id = ? AND mat_hang_id = ? FOR UPDATE', [$ct, $kho, $mh]);
            $ton = (float) $r['so_luong'];
            $gv = (float) $r['gia_von'];
            $sl = (float) $d['so_luong'];
            $moi = round($ton - $sl, 3);
            if ($moi < 0) {
                $ten = (string) CoSoDuLieu::lay_gia_tri('SELECT CONCAT(ma, \' - \', ten) FROM mat_hang WHERE id = ? AND cong_ty_id = ?', [$mh, $ct]);
                throw new KhoLoi("Không bỏ ghi sổ được vì hàng $ten đã được xuất đi sau đó (tồn hiện chỉ còn " . so_luong($ton, 3) . ').');
            }
            if ($d['gia_von'] !== null) {
                $cu = (float) $d['gia_von'];
                if ($sl > 0) {
                    $gv = $moi > 0 ? max(0.0, (($ton * $gv) - ($sl * $cu)) / $moi) : $gv;
                } else {
                    $gv = $moi > 0 ? (($ton * $gv) + (-$sl * $cu)) / $moi : $cu;
                }
            }
            CoSoDuLieu::thuc_thi('UPDATE ton_kho SET so_luong = ?, gia_von = ? WHERE cong_ty_id = ? AND kho_id = ? AND mat_hang_id = ?', [$moi, round($gv, 4), $ct, $kho, $mh]);
        }
        CoSoDuLieu::thuc_thi('DELETE FROM so_kho WHERE cong_ty_id = ? AND loai_chung_tu = ? AND chung_tu_id = ?', [$ct, $loai_ct, $chung_tu_id]);
    }

    /** Cộng một khoản chi phí vào giá trị tồn hiện có của mặt hàng; trả về giá vốn đơn vị tăng thêm. Phải gọi trong giao dịch. @throws KhoLoi */
    public static function cong_gia_tri(int $kho_id, int $mat_hang_id, float $so_tien): float
    {
        $ct = CongTyHienTai::bat_buoc();
        $r = CoSoDuLieu::lay_mot('SELECT so_luong, gia_von FROM ton_kho WHERE cong_ty_id = ? AND kho_id = ? AND mat_hang_id = ? FOR UPDATE', [$ct, $kho_id, $mat_hang_id]);
        if (!$r || (float) $r['so_luong'] <= 0) {
            $ten = (string) CoSoDuLieu::lay_gia_tri('SELECT CONCAT(ma, \' - \', ten) FROM mat_hang WHERE id = ? AND cong_ty_id = ?', [$mat_hang_id, $ct]);
            throw new KhoLoi("Không phân bổ được chi phí vì $ten không còn tồn trong kho.");
        }
        $tang = round($so_tien / (float) $r['so_luong'], 4);
        CoSoDuLieu::thuc_thi('UPDATE ton_kho SET gia_von = ? WHERE cong_ty_id = ? AND kho_id = ? AND mat_hang_id = ?', [round((float) $r['gia_von'] + $tang, 4), $ct, $kho_id, $mat_hang_id]);
        return $tang;
    }

    /** Rút lại phần giá vốn đã cộng bởi cong_gia_tri. */
    public static function tru_gia_tri(int $kho_id, int $mat_hang_id, float $tang_gia_von): void
    {
        $ct = CongTyHienTai::bat_buoc();
        CoSoDuLieu::thuc_thi('UPDATE ton_kho SET gia_von = GREATEST(0, gia_von - ?) WHERE cong_ty_id = ? AND kho_id = ? AND mat_hang_id = ?', [$tang_gia_von, $ct, $kho_id, $mat_hang_id]);
    }

    /**
     * Tồn kho và giá vốn bình quân tại cuối một ngày, dựng lại từ sổ kho theo cùng công thức với ap_dung.
     * Dòng sổ có số lượng 0 là điều chỉnh giá vốn (chi phí bổ sung): giá vốn đơn vị cộng thêm theo cột gia_von.
     * @return array<string,array{kho_id:int,mat_hang_id:int,so_luong:float,gia_von:float}> khóa "kho:mat_hang"
     */
    public static function ton_den_ngay(string $den): array
    {
        $ct = CongTyHienTai::bat_buoc();
        $kq = [];
        $stmt = CoSoDuLieu::lay_tat_ca('SELECT kho_id, mat_hang_id, so_luong, gia_von FROM so_kho WHERE cong_ty_id = ? AND ngay <= ? ORDER BY kho_id, mat_hang_id, ngay, id', [$ct, $den]);
        foreach ($stmt as $r) {
            $k = $r['kho_id'] . ':' . $r['mat_hang_id'];
            $x = $kq[$k] ?? ['kho_id' => (int) $r['kho_id'], 'mat_hang_id' => (int) $r['mat_hang_id'], 'so_luong' => 0.0, 'gia_von' => 0.0];
            $sl = (float) $r['so_luong'];
            $gv = (float) $r['gia_von'];
            if ($sl > 0) {
                $x['gia_von'] = self::gia_von_binh_quan($x['so_luong'], $x['gia_von'], $sl, $gv);
            } elseif ($sl == 0.0) {
                $x['gia_von'] += $gv;
            }
            $x['so_luong'] = round($x['so_luong'] + $sl, 3);
            $x['gia_von'] = round($x['gia_von'], 4);
            $kq[$k] = $x;
        }
        return $kq;
    }
}

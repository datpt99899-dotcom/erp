<?php
declare(strict_types=1);

final class ThongSoLuongController extends Controller
{
    public function sua(array $t): void
    {
        $ts = BangLuongMo::thong_so();
        $loi = [];
        $v = $ts;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = array_merge($ts, array_map(static fn($x) => is_string($x) ? $x : "", $_POST));
            $gt = [];
            foreach (['ngay_cong_chuan' => ['Số ngày công chuẩn', 1, 31], 'giam_tru_ban_than' => ['Giảm trừ bản thân', 0, 999999999999], 'giam_tru_phu_thuoc' => ['Giảm trừ mỗi người phụ thuộc', 0, 999999999999],
                'ty_le_bh' => ['Tỷ lệ bảo hiểm', 0, 40], 'tran_bh' => ['Mức tối đa tính bảo hiểm', 0, 999999999999]] as $k => [$nhan, $min, $max]) {
                $s = str_replace([',', ' '], '', $this->nhap($k));
                if (!is_numeric($s) || (float) $s < $min || (float) $s > $max) {
                    $loi[] = "$nhan không hợp lệ.";
                    $s = $ts[$k];
                }
                $gt[$k] = (float) $s;
            }
            if (!$loi) {
                CoSoDuLieu::thuc_thi('UPDATE cau_hinh_luong SET ngay_cong_chuan = ?, giam_tru_ban_than = ?, giam_tru_phu_thuoc = ?, ty_le_bh = ?, tran_bh = ? WHERE cong_ty_id = ?',
                    [$gt['ngay_cong_chuan'], $gt['giam_tru_ban_than'], $gt['giam_tru_phu_thuoc'], $gt['ty_le_bh'], $gt['tran_bh'], CongTyHienTai::bat_buoc()]);
                NhatKy::ghi('sua', 'cau_hinh_luong', CongTyHienTai::bat_buoc(), $ts, $gt);
                Flash::thanh_cong('Đã lưu thông số lương. Chỉ áp dụng cho bảng lương tạo sau này.');
                $this->chuyen_huong('/thong-so-luong');
            }
        }
        $this->hien('tien_luong/thong_so', ['tieu_de' => 'Thông số lương', 'v' => $v, 'loi' => $loi]);
    }
}
